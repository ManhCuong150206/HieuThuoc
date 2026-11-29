<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'promises' => [
                ['shield', 'Thông tin minh bạch', 'Nguồn gốc rõ ràng'],
                ['chat', 'Dược sĩ đồng hành', 'Giải đáp khi bạn cần'],
                ['truck', 'Giao hàng thuận tiện', 'Theo dõi từng đơn hàng'],
                ['heart', 'Chăm sóc tận tâm', 'Hỗ trợ trước và sau mua'],
            ],
            'categories' => Category::orderBy('id')->get(),
            'saleProducts' => Product::forCatalog()->onSale()
                ->orderByDesc('product_discount_percent')->orderByDesc('products.id')->limit(6)->get(),
            'bestSellers' => Product::forCatalog()->orderByUnitsSold()
                ->whereNotNull('sales.units_sold')->orderBy('products.id')->limit(12)->get(),
            'cancerGuide' => Post::latestPublished()->where('cover_url', Post::CANCER_GUIDE_COVER)->first(['id']),
            'articles' => Post::latestPublished()->limit(3)->get(),
        ]);
    }
}
