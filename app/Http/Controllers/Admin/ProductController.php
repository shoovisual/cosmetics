<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(12);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product = new Product();
        $product->name = $data['name'];
        $product->description = $data['description'] ?? '';
        $product->category_id = $data['category_id'] ?? null;
        $product->price = $data['price'] ?? null; // optional
        // Handle uploaded images (if any)
        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ((array) $request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $uploadedImages[] = Storage::url($path);
            }
        }
        $product->images = $uploadedImages;
        $product->is_active = $data['is_active'] ?? true;
        // Keep legacy string category in sync
        if ($product->category_id === null) {
            $product->category = 'Uncategorized';
        } else {
            $cat = Category::find($product->category_id);
            $product->category = $cat ? $cat->name : 'Uncategorized';
        }
        $product->specs = [];
        $product->sizes = [];
        $product->save();

        return redirect()->route('admin.products.index')->with('status', 'Product created');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product->name = $data['name'];
        $product->description = $data['description'] ?? '';
        $product->category_id = $data['category_id'] ?? null;
        $product->price = $data['price'] ?? null; // optional
        // Preserve existing images and append new uploads if provided
        $currentImages = is_array($product->images) ? $product->images : [];

        // Remove selected images
        $removeImages = (array) ($data['remove_images'] ?? []);
        if (!empty($removeImages)) {
            // Compute remaining images
            $remaining = [];
            foreach ($currentImages as $img) {
                if (!in_array($img, $removeImages, true)) {
                    $remaining[] = $img;
                } else {
                    // Attempt to delete from public storage if path is under storage/
                    $rel = ltrim($img, '/');
                    if (str_starts_with($rel, 'storage/')) {
                        $relPath = substr($rel, strlen('storage/'));
                        if (!empty($relPath)) {
                            Storage::disk('public')->delete($relPath);
                        }
                    }
                }
            }
            $currentImages = $remaining;
        }
        $newUploads = [];
        if ($request->hasFile('images')) {
            foreach ((array) $request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $newUploads[] = Storage::url($path);
            }
        }
        $merged = ($newUploads && count($newUploads) > 0) ? array_merge($currentImages, $newUploads) : $currentImages;
        // Deduplicate while preserving order
        $product->images = array_values(array_unique($merged));
        $product->is_active = $data['is_active'] ?? $product->is_active;
        // Keep legacy string category in sync on update
        if ($product->category_id === null) {
            $product->category = 'Uncategorized';
        } else {
            $cat = Category::find($product->category_id);
            $product->category = $cat ? $cat->name : 'Uncategorized';
        }
        $product->save();

        return redirect()->route('admin.products.index')->with('status', 'Product updated');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        $name = $product->name;
        $product->delete();
        return redirect()->route('admin.products.index')->with('status', "Product '{$name}' deleted");
    }
}