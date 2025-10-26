<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role_id', 3)->latest()->get();
        $categories = Category::with('products')->get();
        $products = Product::where('stock', '>', 0)->get();
        $orders = Order::with(['shippingAddress', 'user'])
                    ->whereIn('status', ['processing', 'completed'])
                    ->orderByDesc('total_price')
                    ->limit(3)
                    ->get();
                    
        $allOrders = Order::all();

        $newUsers = User::with('role')->where('role_id', 3)->orderByDesc('created_at')->take(3)->get();
        
        //lấy ra 5 sản phẩm bán chạy nhất
        $topSellingProducts = Product::withCount(['orderItems as total_sold' => function ($query) {
            $query->selectRaw('COALESCE(SUM(quantity), 0)'); //không có thì trả về total_sold = 0
        }])
            ->withSum(['orderItems as total_product_price' => function ($query) {
                $query->selectRaw('SUM(quantity * price)');
            }], 'price')

            ->orderByDesc('total_sold')
            ->take(5)
            ->get();
        // dd($topSellingProducts);

        // Tạo dữ liệu cho biểu đồ tròn
        $chartLabels = $categories->pluck('name');
        $chartData = $categories->map(function ($category) {
            return $category->products->count();
        });

        //Biểu đồ đường (doanh thu theo năm)
        $year = $request->input('year', date('Y'));

        $revenueData = Order::selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
            ->whereYear('created_at', $year)
            ->groupBy('month')->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $months = range(1, 12);
        $revenues = [];
        foreach ($months as $month) {
            $revenues[] = (float)($revenueData[$month] ?? 0);
        }
        // dd($revenues);

        return view(
            'admin.pages.dashboard',
            compact(
                'users',
                'newUsers'
,                'categories',
                'products',
                'topSellingProducts',
                'orders',
                'allOrders',
                'chartLabels',
                'chartData',
                'year',
                'revenues'
            )
        );
    }
}
