<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a dashboard overview of products and categories.
     */
    public function index(): View
    {
        $totalProducts = Product::count();
        $enabledProducts = Product::where('enabled', true)->count();
        $disabledProducts = Product::where('enabled', false)->count();

        $totalCategories = Category::count();

        $productsPerCategory = Category::withCount('products')
            ->orderBy('name')
            ->get();

        $categoryLabels = $productsPerCategory->pluck('name');
        $categoryCounts = $productsPerCategory->pluck('products_count');

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'enabledProducts' => $enabledProducts,
            'disabledProducts' => $disabledProducts,
            'totalCategories' => $totalCategories,
            'categoryLabels' => $categoryLabels,
            'categoryCounts' => $categoryCounts,
        ]);
    }
}
