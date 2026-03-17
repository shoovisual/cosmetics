<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;

class HomeController extends Controller
{
    /**
     * Display the home page with products and banner slides.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get featured products (first 6 active products)
        $featuredProducts = Product::where('is_active', true)->take(6)->get();
        
        // Get top selling products (last 6 active products to simulate different selection)
        $topSellingProducts = Product::where('is_active', true)->skip(4)->take(6)->get();

        // Get popular categories in random order
        $popularCategories = Category::active()->inRandomOrder()->take(8)->get();

        // Get banners grouped by position
        $banners = Banner::where('is_active', true)->get()->groupBy('position');
        
        // Sample product slides data for the banner slider
        $productSlides = [
            [
                'gradient' => 'from-pink-100 to-pink-200',
                'badge' => 'Beauty Bonanza Sale',
                'badge_color' => 'text-pink-600',
                'title' => 'Starting from<br>TZS 39,000',
                'description' => 'Discover amazing deals on premium skincare products',
                'button_color' => 'blue',
                'button_text' => 'Shop Now',
                'image' => 'https://via.placeholder.com/400x300/FFB6C1/FFFFFF?text=Beauty+Products',
                'image_alt' => 'Beauty Products'
            ],
            [
                'gradient' => 'from-purple-100 to-purple-200',
                'badge' => 'Limited Beauty Offer',
                'badge_color' => 'text-purple-600',
                'title' => 'Best Offer<br>15% OFF',
                'description' => 'Premium makeup collection at unbeatable prices',
                'button_color' => 'purple',
                'button_text' => 'Shop Now',
                'image' => 'https://via.placeholder.com/400x300/DDA0DD/FFFFFF?text=Makeup+Collection',
                'image_alt' => 'Makeup Collection'
            ]
        ];
        
        return view('welcome', compact('featuredProducts', 'topSellingProducts', 'popularCategories', 'banners', 'productSlides'));
    }
}
