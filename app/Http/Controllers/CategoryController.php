<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    /**
     * Display a listing of all categories
     */
    public function index()
    {
        $categories = Category::active()
            ->ordered()
            ->withCount('products')
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Display products for a specific category with filtering and search
     */
    public function show($slug, Request $request)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $query = Product::with('category')
            ->where('category_id', $category->id)
            ->where('is_active', true);
        
        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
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

        // Get all categories for filter dropdown (excluding current category)
        $categories = Category::where('is_active', true)
                             ->where('id', '!=', $category->id)
                             ->orderBy('name')
                             ->get();

        // Get price range for filters (within this category)
        $priceRange = Product::where('is_active', true)
                            ->where('category_id', $category->id)
                            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
                            ->first();

        // Get related categories for navigation
        $relatedCategories = Category::active()
            ->ordered()
            ->where('id', '!=', $category->id)
            ->limit(6)
            ->get();

        return view('products.all', compact('category', 'products', 'categories', 'priceRange', 'relatedCategories'));
    }
}
