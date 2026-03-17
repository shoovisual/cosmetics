<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::create([
            'title' => 'Shop Best Skin Kit Collection',
            'subtitle' => 'Discover our premium skincare products for radiant, healthy skin',
            'description' => null,
            'button_text' => 'Shop Now',
            'button_link' => '#',
            'image_path' => 'https://via.placeholder.com/400x300/FFB6C1/FFFFFF?text=Skincare+Model',
            'position' => 'main',
            'bg_color' => 'from-pink-200 to-pink-300',
            'price' => 'TZS 39,000',
            'original_price' => 'TZS 59,000',
            'discount_tag' => null,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Anti-Aging Serum',
            'subtitle' => '25% OFF',
            'description' => null,
            'button_text' => 'Shop Now',
            'button_link' => '#',
            'image_path' => 'https://via.placeholder.com/120x120/87CEEB/FFFFFF?text=Serum',
            'position' => 'side_1',
            'bg_color' => 'from-blue-100 to-blue-200',
            'price' => null,
            'original_price' => null,
            'discount_tag' => '25% OFF',
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Foundation Collection',
            'subtitle' => 'New Arrivals',
            'description' => null,
            'button_text' => 'Explore',
            'button_link' => '#',
            'image_path' => 'https://via.placeholder.com/120x120/DDA0DD/FFFFFF?text=Foundation',
            'position' => 'side_2',
            'bg_color' => 'from-purple-100 to-purple-200',
            'price' => null,
            'original_price' => null,
            'discount_tag' => null,
            'is_active' => true,
        ]);
    }
}
