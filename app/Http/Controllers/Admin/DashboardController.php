<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

        // Current month revenue
        $currentMonthRevenue = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$startOfMonth, $now])
            ->sum('total');

        // Last month revenue
        $lastMonthRevenue = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('total');

        // Revenue growth percentage
        $revenueGrowth = $lastMonthRevenue > 0
            ? round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : ($currentMonthRevenue > 0 ? 100 : 0);

        // Current month orders
        $currentMonthOrders = Order::whereBetween('created_at', [$startOfMonth, $now])->count();
        $lastMonthOrders = Order::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $ordersGrowth = $lastMonthOrders > 0
            ? round((($currentMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100, 1)
            : ($currentMonthOrders > 0 ? 100 : 0);

        // New customers this month
        $currentMonthUsers = User::whereBetween('created_at', [$startOfMonth, $now])->count();
        $lastMonthUsers = User::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $usersGrowth = $lastMonthUsers > 0
            ? round((($currentMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100, 1)
            : ($currentMonthUsers > 0 ? 100 : 0);

        $stats = [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalRevenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'totalUsers' => User::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'lowStockProducts' => Product::where('stock', '<', 10)->where('is_digital', false)->count(),
            'currentMonthRevenue' => $currentMonthRevenue,
            'revenueGrowth' => $revenueGrowth,
            'currentMonthOrders' => $currentMonthOrders,
            'ordersGrowth' => $ordersGrowth,
            'currentMonthUsers' => $currentMonthUsers,
            'usersGrowth' => $usersGrowth,
        ];

        $startDate = $now->copy()->subMonths(11)->startOfMonth();
        $monthlyData = Order::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw("SUM(CASE WHEN status != 'cancelled' THEN total ELSE 0 END) as revenue"),
                DB::raw('COUNT(*) as orders')
            )
            ->where('created_at', '>=', $startDate)
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
            });

        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $key = $month->year . '-' . str_pad($month->month, 2, '0', STR_PAD_LEFT);
            $data = $monthlyData->get($key);
            $monthlyRevenue[] = [
                'month' => $month->translatedFormat('M Y'),
                'short' => $month->translatedFormat('M'),
                'revenue' => $data ? (int) $data->revenue : 0,
                'orders' => $data ? (int) $data->orders : 0,
            ];
        }

        // Recent orders (last 10)
        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->order_number,
                    'customer' => $order->user?->name ?? $order->guest_name ?? 'Tamu',
                    'total' => $order->total,
                    'status' => $order->status,
                    'payment_method' => $order->payment_method,
                    'date' => $order->created_at->toISOString(),
                ];
            });

        // Top selling products (by quantity sold)
        $topProducts = OrderItem::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(price * quantity) as total_revenue'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get()
            ->map(function ($item) {
                if (!$item->product) return null;
                return [
                    'id' => $item->product->id,
                    'name' => $item->product->name,
                    'image' => $item->product->image
                        ? (str_starts_with($item->product->image, 'http')
                            ? $item->product->image
                            : asset('storage/' . $item->product->image))
                        : null,
                    'total_sold' => (int) $item->total_sold,
                    'total_revenue' => (int) $item->total_revenue,
                    'price' => (int) $item->product->price,
                    'stock' => $item->product->stock,
                ];
            })
            ->filter()
            ->values();

        // Top loyal customers (by total orders & spending)
        $topCustomers = Order::with('user')
            ->select('user_id', DB::raw('COUNT(*) as total_orders'), DB::raw('SUM(total) as total_spent'))
            ->where('status', '!=', 'cancelled')
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->take(10)
            ->get()
            ->map(function ($order) {
                if (!$order->user) return null;
                return [
                    'id' => $order->user->id,
                    'name' => $order->user->name,
                    'email' => $order->user->email,
                    'total_orders' => (int) $order->total_orders,
                    'total_spent' => (int) $order->total_spent,
                    'joined' => $order->user->created_at->translatedFormat('d M Y'),
                ];
            })
            ->filter()
            ->values();

        // Order status distribution
        $orderStatusDistribution = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            });

        return Inertia::render('Admin/Dashboard/Index', [
            'stats' => $stats,
            'monthlyRevenue' => $monthlyRevenue,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts,
            'topCustomers' => $topCustomers,
            'orderStatusDistribution' => $orderStatusDistribution,
        ]);
    }
}