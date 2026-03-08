<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    // ─── INDEX — dual view ────────────────────────────────────────────────────
    public function index(Request $request)
    {
        if (Auth::user()->can('orders:manage')) {
            return $this->adminIndex($request);
        }
        return $this->userIndex($request);
    }

    private function adminIndex(Request $request)
    {
        $query = Order::with(['user', 'items'])
            ->withCount('items');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();
        $summary = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
        ];

        return view('orders.admin.index', compact('orders', 'summary'));
    }

    private function userIndex(Request $request)
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->active()
            ->latest()
            ->get();

        return view('orders.user.index', compact('orders'));
    }

    // ─── SHOW ─────────────────────────────────────────────────────────────────
    public function show(Order $order)
    {
        // Users can only view their own orders
        if (!Auth::user()->can('orders:manage') && $order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['user', 'items.product']);

        if (Auth::user()->can('orders:manage')) {
            return view('orders.admin.show', compact('order'));
        }

        return view('orders.user.show', compact('order'));
    }

    // ─── CREATE ───────────────────────────────────────────────────────────────
    public function create()
    {
        // Both orders:create AND orders:manage can create — orders:create is the base
        if (Gate::denies('orders:create') && Gate::denies('orders:manage'))
            abort(403);

        $products = Product::where('status', 'active')->where('stock', '>', 0)->orderBy('name')->get();

        // Admin gets the full form with user select
        if (Auth::user()->can('orders:manage')) {
            $users = User::orderBy('name')->get();
            return view('orders.admin.create', compact('users', 'products'));
        }

        // Regular user gets a simpler, more attractive form (user_id = self)
        return view('orders.user.create', compact('products'));
    }

    // ─── STORE ────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        // Admin creating manually
        if (Auth::user()->can('orders:manage')) {
            $request->validate([
                'user_id' => ['required', 'exists:users,id'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => ['required', 'exists:products,id'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
                'shipping_address' => ['nullable', 'string', 'max:500'],
                'notes' => ['nullable', 'string', 'max:1000'],
                'payment_method' => ['nullable', 'string', 'max:100'],
                'payment_status' => ['required', 'in:unpaid,paid,refunded'],
                'status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled'],
            ]);
        } else {
            $request->validate([
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => ['required', 'exists:products,id'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
                'shipping_address' => ['nullable', 'string', 'max:500'],
                'notes' => ['nullable', 'string', 'max:1000'],
                'payment_method' => ['nullable', 'string', 'max:100'],
            ]);
        }

        DB::transaction(function () use ($request) {
            $userId = Auth::user()->can('orders:manage') ? $request->user_id : Auth::id();
            $totalAmount = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (int) $item['quantity'];
                $price = $product->price;
                $subtotal = $price * $qty;
                $totalAmount += $subtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'product_thumbnail' => $product->thumbnail,
                    'unit_price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => $userId,
                'status' => Auth::user()->can('orders:manage') ? ($request->status ?? 'pending') : 'pending',
                'total_amount' => $totalAmount,
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
                'payment_status' => Auth::user()->can('orders:manage') ? ($request->payment_status ?? 'unpaid') : 'unpaid',
                'payment_method' => $request->payment_method,
                'paid_at' => (Auth::user()->can('orders:manage') && $request->payment_status === 'paid') ? now() : null,
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    // ─── EDIT (admin) ─────────────────────────────────────────────────────────
    public function edit(Order $order)
    {
        if (Gate::denies('orders:manage'))
            abort(403);
        $order->load(['user', 'items.product']);
        return view('orders.admin.edit', compact('order'));
    }

    // ─── UPDATE (admin) ───────────────────────────────────────────────────────
    public function update(Request $request, Order $order)
    {
        if (Gate::denies('orders:manage'))
            abort(403);

        $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled'],
            'payment_status' => ['required', 'in:unpaid,paid,refunded'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $paidAt = $order->paid_at;
        if ($request->payment_status === 'paid' && !$paidAt) {
            $paidAt = now();
        } elseif ($request->payment_status !== 'paid') {
            $paidAt = null;
        }

        $order->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status,
            'payment_method' => $request->payment_method,
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes,
            'paid_at' => $paidAt,
        ]);

        return back()->with('success', 'Pesanan berhasil diperbarui.');
    }

    // ─── QUICK STATUS UPDATE ───────────────────────────────────────────────────
    public function updateStatus(Request $request, Order $order)
    {
        if (Gate::denies('orders:manage'))
            abort(403);

        $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled'],
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    // ─── DESTROY (admin soft delete) ─────────────────────────────────────────
    public function destroy(Order $order)
    {
        if (Gate::denies('orders:manage'))
            abort(403);
        $order->delete();
        return back()->with('success', 'Pesanan dihapus.');
    }

    // ─── HISTORY (user) ──────────────────────────────────────────────────────
    public function history(Request $request)
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->completed()
            ->latest()
            ->paginate(15);

        return view('orders.user.history', compact('orders'));
    }
}
