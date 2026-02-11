<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class AllProductsController extends Controller
{
    /**
     * Display a listing of all products with filtering and search
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);
        
        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }
        
        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Sorting
        $sortBy = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');
        
        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'name':
                $query->orderBy('name', $sortOrder);
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }
        
        // Pagination
        $products = $query->paginate(12)->withQueryString();
        
        // Get all categories for filter dropdown
        $categories = Category::where('is_active', true)
                             ->orderBy('name')
                             ->get();
        
        // Get price range for filters
        $priceRange = Product::where('is_active', true)
                            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
                            ->first();
        
        return view('products.all', compact('products', 'categories', 'priceRange'));
    }
}
