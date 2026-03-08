<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Show the payment page for an order
    public function show(Order $order)
    {
        // Only the order owner can pay
        if ($order->user_id !== Auth::id())
            abort(403);

        // Already paid — redirect back to order detail
        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('info', 'Pesanan ini sudah lunas.');
        }

        // Cancelled orders cannot be paid
        if ($order->status === 'cancelled') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Pesanan dibatalkan, tidak dapat dibayar.');
        }

        $order->load('items');

        // Generate payment-method-specific "virtual" data
        $paymentData = $this->generatePaymentData($order);

        // Payment expires 10 minutes from page load (realistic gateway window)
        $expiresAt = now()->addMinutes(10);

        return view('orders.user.payment', compact('order', 'paymentData', 'expiresAt'));
    }

    // Simulate confirming payment (mark as paid)
    public function confirm(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id())
            abort(403);
        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order)->with('info', 'Pesanan ini sudah lunas.');
        }

        // Update payment method if user chose at payment page (QRIS / Transfer / etc.)
        $request->validate([
            'payment_method' => ['nullable', 'string', 'max:100'],
        ]);

        $order->update([
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method ?? $order->payment_method,
            'paid_at' => now(),
            // Also auto-confirm the order if it's still pending
            'status' => $order->status === 'pending' ? 'confirmed' : $order->status,
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil! Pesananmu sedang diproses. 🎉');
    }

    // ─── Generate fake but realistic payment details ──────────────────────────
    private function generatePaymentData(Order $order): array
    {
        $method = $order->payment_method ?? 'Transfer Bank';

        // Deterministic but "unique" numbers from order ID
        $seed = $order->id * 13 + 100000;

        return match (true) {
            str_contains($method, 'Transfer') => [
                'type' => 'bank_transfer',
                'bank_name' => 'Bank Central Asia (BCA)',
                'bank_logo' => 'BCA',
                'account_no' => '1234' . str_pad($seed % 10000, 4, '0', STR_PAD_LEFT),
                'account_name' => 'PT ' . config('app.name'),
                'amount' => $order->total_amount,
                'note' => 'Harap transfer tepat sesuai nominal tertera untuk validasi otomatis.',
            ],
            str_contains($method, 'Virtual') => [
                'type' => 'virtual_account',
                'bank_name' => 'Bank Mandiri',
                'bank_logo' => 'MANDIRI',
                'va_number' => '8908' . str_pad($seed % 1000000, 6, '0', STR_PAD_LEFT),
                'amount' => $order->total_amount,
                'note' => 'Pembayaran otomatis terkonfirmasi setelah transfer.',
            ],
            str_contains($method, 'QRIS') => [
                'type' => 'qris',
                'qr_data' => 'ORD-' . $order->order_number . '-' . $seed,
                'amount' => $order->total_amount,
                'note' => 'Scan QR menggunakan aplikasi e-wallet atau mobile banking apapun.',
            ],
            str_contains($method, 'COD') => [
                'type' => 'cod',
                'amount' => $order->total_amount,
                'note' => 'Siapkan uang tunai saat kurir tiba. Pastikan ada di lokasi pengiriman.',
            ],
            str_contains($method, 'E-Wallet') => [
                'type' => 'ewallet',
                'wallet_name' => 'GoPay / OVO / Dana',
                'phone' => '0812-3456-7890',
                'amount' => $order->total_amount,
                'note' => 'Transfer ke nomor di bawah dan masukkan kode order sebagai berita.',
            ],
            default => [
                'type' => 'bank_transfer',
                'bank_name' => 'Bank BRI',
                'bank_logo' => 'BRI',
                'account_no' => '0230' . str_pad($seed % 100000, 6, '0', STR_PAD_LEFT),
                'account_name' => 'PT ' . config('app.name'),
                'amount' => $order->total_amount,
                'note' => 'Transfer tepat nominal untuk konfirmasi otomatis.',
            ],
        };
    }
}
