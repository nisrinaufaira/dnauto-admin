<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\PaymentProof;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_customers' => User::count(),
            'total_revenue' => Order::where('full_paid', true)->sum('total_amount'),
            'pending_payments' => PaymentProof::where('status', 'pending')->count(),
        ];

        // Recent orders
        $recentOrders = Order::with(['user', 'items'])
            ->latest('order_date')
            ->limit(10)
            ->get();

        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'ordersByStatus'));
    }
}