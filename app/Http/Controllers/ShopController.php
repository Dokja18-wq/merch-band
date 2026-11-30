<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        $query = Product::with('category')->where('is_available', true);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sq) use ($q) {
                $sq->where('name', 'ilike', "%{$q}%")
                   ->orWhere('band_name', 'ilike', "%{$q}%")
                   ->orWhere('description', 'ilike', "%{$q}%");
            });
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'  => $query->orderBy('price'),
                'price_desc' => $query->orderByDesc('price'),
                'newest'     => $query->latest(),
                default      => $query->orderByDesc('is_featured'),
            };
        } else {
            $query->orderByDesc('is_featured')->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $featured = Product::where('is_featured', true)->where('is_available', true)->latest()->take(6)->get();
        $latestProducts = Product::where('is_available', true)->latest()->take(4)->get();

        return view('shop.index', compact('products', 'categories', 'featured', 'latestProducts'));
    }

    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->take(4)->get();

        return view('shop.show', compact('product', 'related'));
    }
}
