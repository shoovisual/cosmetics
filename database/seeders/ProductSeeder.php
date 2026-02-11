<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Hydrating Face Moisturizer',
                'category' => 'Skincare',
                'specs' => [
                    'skin_type' => 'All skin types',
                    'spf' => 'SPF 15',
                    'ingredients' => ['Hyaluronic Acid', 'Vitamin E', 'Aloe Vera'],
                    'cruelty_free' => true,
                    'vegan' => true
                ],
                'sizes' => [
                    ['size' => '50ml', 'price' => 29.99],
                    ['size' => '100ml', 'price' => 49.99],
                    ['size' => '200ml', 'price' => 79.99]
                ],
                'description' => 'A lightweight, non-greasy moisturizer that provides 24-hour hydration. Enriched with hyaluronic acid and vitamin E to keep your skin soft, smooth, and radiant.',
                'images' => [
                    'img/products/product-7.png',
                    'img/products/product-2.png',
                    'img/products/product-3.png'
                ],
                'price' => 29.99,
                'is_active' => true
            ],
            [
                'name' => 'Matte Liquid Lipstick',
                'category' => 'Makeup',
                'specs' => [
                    'finish' => 'Matte',
                    'longevity' => '8 hours',
                    'transfer_proof' => true,
                    'cruelty_free' => true,
                    'paraben_free' => true
                ],
                'sizes' => [
                    ['size' => '3.5ml', 'price' => 18.99]
                ],
                'description' => 'Long-lasting matte liquid lipstick that delivers intense color payoff. Comfortable formula that doesn\'t dry out your lips.',
                'images' => [
                    'img/products/product-1.png',
                    'img/products/product-2.png',
                    'img/products/product-3.png'
                ],
                'price' => 18.99,
                'is_active' => true
            ],
            [
                'name' => 'Vitamin C Serum',
                'category' => 'Skincare',
                'specs' => [
                    'vitamin_c_concentration' => '20%',
                    'skin_type' => 'All skin types',
                    'ingredients' => ['L-Ascorbic Acid', 'Vitamin E', 'Ferulic Acid'],
                    'cruelty_free' => true,
                    'organic' => false
                ],
                'sizes' => [
                    ['size' => '30ml', 'price' => 39.99],
                    ['size' => '60ml', 'price' => 69.99]
                ],
                'description' => 'Powerful antioxidant serum that brightens skin and reduces signs of aging. Contains 20% pure vitamin C for maximum effectiveness.',
                'images' => [
                    'img/products/product-8.png',
                    'img/products/product-5.png',
                    'img/products/product-3.png'
                ],
                'price' => 39.99,
                'is_active' => true
            ],
            [
                'name' => 'Waterproof Mascara',
                'category' => 'Makeup',
                'specs' => [
                    'waterproof' => true,
                    'volume' => 'High volume',
                    'brush_type' => 'Curved wand',
                    'cruelty_free' => true,
                    'ophthalmologist_tested' => true
                ],
                'sizes' => [
                    ['size' => '8ml', 'price' => 24.99]
                ],
                'description' => 'Waterproof mascara that delivers dramatic volume and length. Perfect for all-day wear without smudging or flaking.',
                'images' => [
                    'img/products/product-6.png',
                    'img/products/product-7.png',
                    'img/products/product-8.png'
                ],
                'price' => 24.99,
                'is_active' => true
            ],
            [
                'name' => 'Gentle Cleansing Foam',
                'category' => 'Skincare',
                'specs' => [
                    'skin_type' => 'Sensitive skin',
                    'ph_level' => '5.5',
                    'ingredients' => ['Chamomile Extract', 'Glycerin', 'Panthenol'],
                    'sulfate_free' => true,
                    'fragrance_free' => true
                ],
                'sizes' => [
                    ['size' => '150ml', 'price' => 19.99],
                    ['size' => '300ml', 'price' => 34.99]
                ],
                'description' => 'Gentle foaming cleanser that removes makeup and impurities without stripping the skin. Perfect for sensitive skin types.',
                'images' => [
                    'img/products/product-3.png',
                    'img/products/product-7.png',
                    'img/products/product-2.png'
                ],
                'price' => 19.99,
                'is_active' => true
            ],
            [
                'name' => 'HD Foundation',
                'category' => 'Makeup',
                'specs' => [
                    'coverage' => 'Full coverage',
                    'finish' => 'Natural matte',
                    'spf' => 'SPF 20',
                    'shade_range' => '40 shades',
                    'cruelty_free' => true
                ],
                'sizes' => [
                    ['size' => '30ml', 'price' => 42.99]
                ],
                'description' => 'High-definition foundation that provides flawless full coverage. Available in 40 shades to match every skin tone.',
                'images' => [
                    'img/products/product-5.png',
                    'img/products/product-1.png',
                    'img/products/product-2.png'
                ],
                'price' => 42.99,
                'is_active' => true
            ],
            [
                'name' => 'Retinol Night Cream',
                'category' => 'Skincare',
                'specs' => [
                    'retinol_concentration' => '0.5%',
                    'skin_type' => 'Mature skin',
                    'ingredients' => ['Retinol', 'Peptides', 'Ceramides', 'Niacinamide'],
                    'cruelty_free' => true,
                    'dermatologist_tested' => true
                ],
                'sizes' => [
                    ['size' => '50ml', 'price' => 59.99]
                ],
                'description' => 'Anti-aging night cream with 0.5% retinol to reduce fine lines and improve skin texture. Use only at night and always wear SPF during the day.',
                'images' => [
                    'img/products/product-4.png',
                    'img/products/product-5.png',
                    'img/products/product-6.png'
                ],
                'price' => 59.99,
                'is_active' => true
            ],
            [
                'name' => 'Eyeshadow Palette',
                'category' => 'Makeup',
                'specs' => [
                    'number_of_shades' => 12,
                    'finish' => 'Matte and Shimmer',
                    'pigmentation' => 'Highly pigmented',
                    'cruelty_free' => true,
                    'vegan' => true
                ],
                'sizes' => [
                    ['size' => '12 x 1.5g', 'price' => 35.99]
                ],
                'description' => '12-shade eyeshadow palette featuring a mix of matte and shimmer finishes. Perfect for creating both everyday and dramatic looks.',
                'images' => [
                    'img/products/product-1.png',
                    'img/products/product-1.png',
                    'img/products/product-1.png'
                ],
                'price' => 35.99,
                'is_active' => true
            ],
            [
                'name' => 'Hyaluronic Acid Toner',
                'category' => 'Skincare',
                'specs' => [
                    'hyaluronic_acid_types' => ['Low molecular', 'High molecular'],
                    'skin_type' => 'All skin types',
                    'ingredients' => ['Hyaluronic Acid', 'Rose Water', 'Glycerin'],
                    'alcohol_free' => true,
                    'cruelty_free' => true
                ],
                'sizes' => [
                    ['size' => '200ml', 'price' => 26.99],
                    ['size' => '400ml', 'price' => 45.99]
                ],
                'description' => 'Hydrating toner with multiple types of hyaluronic acid to plump and moisturize skin. Prepares skin for better absorption of serums and moisturizers.',
                'images' => [
                    'img/products/product-7.png',
                    'img/products/product-1.png',
                    'img/products/product-3.png'
                ],
                'price' => 26.99,
                'is_active' => true
            ],
            [
                'name' => 'Lip Gloss Set',
                'category' => 'Makeup',
                'specs' => [
                    'number_of_shades' => 6,
                    'finish' => 'High shine',
                    'ingredients' => ['Vitamin E', 'Jojoba Oil', 'Coconut Oil'],
                    'cruelty_free' => true,
                    'vegan' => true
                ],
                'sizes' => [
                    ['size' => '6 x 4ml', 'price' => 28.99]
                ],
                'description' => 'Set of 6 nourishing lip glosses in versatile shades. Enriched with vitamin E and natural oils for soft, glossy lips.',
                'images' => [
                    'img/products/product-4.png',
                    'img/products/product-5.png',
                    'img/products/product-6.png'
                ],
                'price' => 28.99,
                'is_active' => true
            ]
        ];

        // Map existing categories by name to their IDs
        $categoryMap = Category::pluck('id', 'name')->toArray();

        foreach ($products as $productData) {
            $productData['slug'] = Str::slug($productData['name']);

            // Assign category_id if matching category exists
            if (!empty($productData['category']) && isset($categoryMap[$productData['category']])) {
                $productData['category_id'] = $categoryMap[$productData['category']];
            }

            Product::updateOrCreate(['slug' => $productData['slug']], $productData);
        }
    }
}
