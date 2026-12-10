<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $featuredProducts = Product::query()
            ->with('category')
            ->where('is_available', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::query()
                ->with('category')
                ->where('is_available', true)
                ->whereHas('category', fn ($query) => $query->where('is_active', true))
                ->latest()
                ->take(6)
                ->get();
        }

        $categories = Category::query()
            ->active()
            ->withCount(['products as available_products_count' => function ($query) {
                $query->where('is_available', true);
            }])
            ->orderBy('name')
            ->get();

        return view('public.home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function menu(): View
    {
        $categories = Category::query()
            ->active()
            ->whereHas('products', fn ($query) => $query->where('is_available', true))
            ->with(['products' => function ($query) {
                $query->where('is_available', true)->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        return view('public.menu', [
            'categories' => $categories,
        ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }
}
