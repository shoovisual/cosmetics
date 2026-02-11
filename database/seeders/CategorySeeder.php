<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Skincare',
                'slug' => 'skincare',
                'description' => 'Complete skincare solutions for all skin types including cleansers, moisturizers, serums, and treatments.',
                'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=400',
                'icon' => '🧴',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Makeup',
                'slug' => 'makeup',
                'description' => 'High-quality makeup products including foundation, lipstick, eyeshadow, and more for every occasion.',
                'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400',
                'icon' => '💄',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Face Care',
                'slug' => 'face-care',
                'description' => 'Specialized face care products including masks, toners, and anti-aging treatments.',
                'image' => 'https://images.unsplash.com/photo-1570194065650-d99fb4bedf0a?w=400',
                'icon' => '✨',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Body Care',
                'slug' => 'body-care',
                'description' => 'Nourishing body care products including lotions, scrubs, and body washes.',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400',
                'icon' => '🧴',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Hair Care',
                'slug' => 'hair-care',
                'description' => 'Professional hair care products including shampoos, conditioners, and styling products.',
                'image' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=400',
                'icon' => '💇‍♀️',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Sun Protection',
                'slug' => 'sun-protection',
                'description' => 'Essential sun protection products including sunscreens and after-sun care.',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=400',
                'icon' => '☀️',
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'Anti-Aging',
                'slug' => 'anti-aging',
                'description' => 'Advanced anti-aging products with proven ingredients to reduce signs of aging.',
                'image' => 'https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=400',
                'icon' => '⏰',
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'name' => 'Natural & Organic',
                'slug' => 'natural-organic',
                'description' => 'Certified natural and organic beauty products free from harmful chemicals.',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400',
                'icon' => '🌿',
                'is_active' => true,
                'sort_order' => 8
            ],
            [
                'name' => 'Men\'s Grooming',
                'slug' => 'mens-grooming',
                'description' => 'Specialized grooming products designed specifically for men\'s skincare and grooming needs.',
                'image' => 'https://images.unsplash.com/photo-1503235930437-8c6293ba41f5?w=400',
                'icon' => '🧔',
                'is_active' => true,
                'sort_order' => 9
            ],
            [
                'name' => 'Tools & Accessories',
                'slug' => 'tools-accessories',
                'description' => 'Beauty tools and accessories including brushes, sponges, and application tools.',
                'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=400',
                'icon' => '🖌️',
                'is_active' => true,
                'sort_order' => 10
            ]
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
