<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Categories', 'value' => Category::count()],
                ['label' => 'Products', 'value' => Product::count()],
                ['label' => 'Orders', 'value' => Order::count()],
                ['label' => 'Users', 'value' => User::count()],
            ],
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}
