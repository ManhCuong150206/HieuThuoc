<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function __invoke(?Category $category = null): View
    {
        $products = Product::forCatalog()->onSale()
            ->when($category, fn (Builder $query) => $query->where('category_id', $category->id))
            ->orderByDesc('product_discount_percent')
            ->orderByDesc('products.id')
            ->paginate(24)
            ->fragment('san-pham-sale');

        return view('pages.sale', [
            'category' => $category,
            'products' => $products,
        ]);
    }
}
