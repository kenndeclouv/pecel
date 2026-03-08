<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [];

        // Only pass order stats if user has manage permission
        if (Auth::user()->can('orders:manage')) {
            // Last 12 months revenue (paid orders)
            $months = [];
            $revenue = [];
            $orderCounts = [];

            for ($i = 11; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $months[] = $month->format('M Y');
                $revenue[] = (float) Order::where('payment_status', 'paid')
                    ->whereYear('paid_at', $month->year)
                    ->whereMonth('paid_at', $month->month)
                    ->sum('total_amount');
                $orderCounts[] = Order::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();
            }

            $data['chartMonths'] = $months;
            $data['chartRevenue'] = $revenue;
            $data['chartOrderCounts'] = $orderCounts;

            // KPI cards
            $data['kpi'] = [
                'today_revenue' => Order::where('payment_status', 'paid')
                    ->whereDate('paid_at', today())->sum('total_amount'),
                'month_revenue' => Order::where('payment_status', 'paid')
                    ->whereYear('paid_at', now()->year)
                    ->whereMonth('paid_at', now()->month)->sum('total_amount'),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'delivered_today' => Order::where('status', 'delivered')
                    ->whereDate('updated_at', today())->count(),
                'total_orders' => Order::count(),
            ];

            // Donut chart: order count by status
            $statusList = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
            $data['donutLabels'] = array_map(
                fn($s) => Order::statusList()[$s]['label'],
                $statusList
            );
            $data['donutData'] = array_map(
                fn($s) => Order::where('status', $s)->count(),
                $statusList
            );
        }

        return view('dashboard', $data);
    }
}
