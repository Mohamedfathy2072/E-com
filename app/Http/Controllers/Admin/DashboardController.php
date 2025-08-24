<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Product;
use App\Repositories\OrderRepository;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $generleSetting = generalSetting('setting');

        $totalCustomer = Customer::count();
        $totalRider = Driver::count();

        $totalOrder = Order::count();
        $totalProduct = Product::count();
        $totalCategories = Category::count();

        $orderStatuses = OrderStatus::cases();

        $topCustomers = Customer::withCount('orders')->orderBy('orders_count', 'desc')->limit(8)->get();

        $topSellingProducts = Product::withCount('orders')->orderBy('orders_count', 'desc')->limit(8)->get();

        $topReviewProducts = Product::withAvg('reviews as average_rating', 'rating')->orderBy('average_rating', 'desc')->limit(8)->get();

        $latestOrders = Order::latest('id')->limit(6)->get();

        $topFavorites = Product::whereHas('favorites')->withCount('favorites')->orderBy('favorites_count', 'desc')->limit(8)->get();

        $totalEarning = OrderRepository::query()
            ->where('order_status', '!=', OrderStatus::CANCELLED->value)
            ->where('payment_status', PaymentStatus::PAID->value)
            ->sum('total_amount');

        $totalPending = OrderRepository::query()
            ->where('order_status', '!=', OrderStatus::CANCELLED->value)
            ->where('payment_status', PaymentStatus::PENDING->value)
            ->sum('total_amount');

        return view('admin.dashboard', compact('totalOrder', 'totalCustomer', 'totalRider', 'totalProduct', 'orderStatuses', 'topCustomers', 'topSellingProducts', 'topReviewProducts', 'latestOrders', 'topFavorites', 'totalCategories', 'totalEarning', 'totalPending'));
    }
}
