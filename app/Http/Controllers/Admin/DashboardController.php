<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Contact;

class DashboardController extends Controller
{
    /**
     * Display the dashboard page.
     */
    public function index()
    {
        // Stats
        $productsCount = Product::where('status', 'published')->count();
        $ordersCount = Order::count();
        $messagesCount = Contact::count();

        // Recent products
        $recentProducts = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'productsCount',
            'ordersCount',
            'messagesCount',
            'recentProducts'
        ));
    }
}
