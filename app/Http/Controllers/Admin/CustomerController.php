<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('addresses');

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhereHas('addresses', function($q) use ($search) {
                      $q->where('full_address', 'like', '%' . $search . '%')
                        ->orWhere('recipient_name', 'like', '%' . $search . '%');
                  });
            });
        }

        $customers = $query->withCount('orders')->latest()->paginate(20);
        
        return view('admin.customers.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = User::with(['orders' => function($query) {
            $query->latest();
        }, 'orders.orderItems.product'])->findOrFail($id);

        $totalOrders = $customer->orders->count();
        $completedOrders = $customer->orders->where('status', 'completed')->count();
        $totalSpent = $customer->orders->where('status', 'completed')->sum('total_amount');

        return view('admin.customers.show', compact('customer', 'totalOrders', 'completedOrders', 'totalSpent'));
    }
}
