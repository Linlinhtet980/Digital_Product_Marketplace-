<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        // You can add more stats here later like Total Sales, etc.

        $recentProducts = Product::with('category') -> latest() -> get();
        
        return view('adminview.dashboard', compact('totalProducts', 'totalCategories' ,'recentProducts'));
    }
}
