<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    // Menampilkan katalog produk
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category');

        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('customer.products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId'
        ));
    }
}
