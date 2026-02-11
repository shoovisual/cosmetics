<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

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
        
        // Sample product slides data for the banner slider
        $productSlides = [
            [
                'title' => 'New Arrivals',
                'subtitle' => 'Discover Our Latest Collection',
                'description' => 'Premium skincare products for radiant skin',
                'button_text' => 'Shop Now',
                'button_link' => '#',
                'image' => 'https://via.placeholder.com/800x400/FFB6C1/FFFFFF?text=New+Arrivals',
                'bg_class' => 'bg-gradient-to-r from-pink-100 to-purple-100'
            ],
            [
                'title' => 'Summer Sale',
                'subtitle' => 'Up to 50% Off',
                'description' => 'Limited time offer on selected items',
                'button_text' => 'Shop Sale',
                'button_link' => '#',
                'image' => 'https://via.placeholder.com/800x400/87CEEB/FFFFFF?text=Summer+Sale',
                'bg_class' => 'bg-gradient-to-r from-blue-100 to-cyan-100'
            ],
            [
                'title' => 'Luxury Makeup',
                'subtitle' => 'Professional Quality',
                'description' => 'High-end makeup for every occasion',
                'button_text' => 'Explore',
                'button_link' => '#',
                'image' => 'https://via.placeholder.com/800x400/DDA0DD/FFFFFF?text=Luxury+Makeup',
                'bg_class' => 'bg-gradient-to-r from-purple-100 to-pink-100'
            ],
            [
                'title' => 'Natural Beauty',
                'subtitle' => 'Organic & Cruelty-Free',
                'description' => 'Sustainable beauty products you can trust',
                'button_text' => 'Learn More',
                'button_link' => '#',
                'image' => 'https://via.placeholder.com/800x400/98FB98/FFFFFF?text=Natural+Beauty',
                'bg_class' => 'bg-gradient-to-r from-green-100 to-emerald-100'
            ],
            [
                'title' => 'Gift Sets',
                'subtitle' => 'Perfect for Any Occasion',
                'description' => 'Curated beauty sets for your loved ones',
                'button_text' => 'View Gifts',
                'button_link' => '#',
                'image' => 'https://via.placeholder.com/800x400/F0E68C/FFFFFF?text=Gift+Sets',
                'bg_class' => 'bg-gradient-to-r from-yellow-100 to-orange-100'
            ]
        ];
        
        return view('welcome', compact('featuredProducts', 'topSellingProducts', 'productSlides'));
    }
}
