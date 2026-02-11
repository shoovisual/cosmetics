<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display the specified product.
     */
    public function show($slug)
    {
        // Find the product by slug
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        // Get related products (same category, excluding current product)
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(6)
            ->get();
        
        // If not enough related products from same category, get random products
        if ($relatedProducts->count() < 6) {
            $additionalProducts = Product::where('id', '!=', $product->id)
                ->where('is_active', true)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->take(6 - $relatedProducts->count())
                ->get();
            
            $relatedProducts = $relatedProducts->merge($additionalProducts);
        }
        
        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Live search products returning JSON for navbar suggestions
     */
    public function search(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $products = Product::where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%");
            })
            ->orderBy('name')
            ->limit(8)
            ->get();

        $results = $products->map(function ($p) {
            $img = null;
            if (is_array($p->images) && count($p->images) > 0) {
                $img = $p->images[0];
                if ($img) {
                    $img = ltrim($img, '/');
                    if (filter_var($img, FILTER_VALIDATE_URL)) {
                        // keep as is
                    } elseif (str_starts_with($img, 'storage/')) {
                        $img = asset($img);
                    } elseif (str_starts_with($img, 'img/')) {
                        $img = asset($img);
                    } else {
                        $img = asset('img/products/' . $img);
                    }
                }
            }

            return [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => number_format((float) $p->price, 2, '.', ''),
                'image' => $img,
                'url' => route('product.show', $p->slug),
            ];
        });

        return response()->json(['results' => $results]);
    }
}
