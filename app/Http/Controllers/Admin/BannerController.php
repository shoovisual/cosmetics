<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::all()->groupBy('position');
        return view('admin.banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'title_color' => 'nullable|string|max:7',
            'subtitle' => 'nullable|string|max:255',
            'subtitle_color' => 'nullable|string|max:7',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:50',
            'button_bg_color' => 'nullable|string|max:7',
            'button_text_color' => 'nullable|string|max:7',
            'button_link' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'position' => 'required|string|in:main,side_1,side_2',
            'bg_type' => 'required|string|in:gradient,solid',
            'bg_color' => 'nullable|string|max:255',
            'bg_color_solid' => 'nullable|string|max:7',
            'price' => 'nullable|string|max:50',
            'original_price' => 'nullable|string|max:50',
            'discount_tag' => 'nullable|string|max:50',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('banners', 'public');
            $data['image_path'] = Storage::url($path);
        }

        Banner::create($data);

        return redirect()->route('admin.banners.index')->with('success', 'Banner created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner)
    {
        return view('admin.banners.show', compact('banner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'title_color' => 'nullable|string|max:7',
            'subtitle' => 'nullable|string|max:255',
            'subtitle_color' => 'nullable|string|max:7',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:50',
            'button_bg_color' => 'nullable|string|max:7',
            'button_text_color' => 'nullable|string|max:7',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'position' => 'required|string|in:main,side_1,side_2',
            'bg_type' => 'required|string|in:gradient,solid',
            'bg_color' => 'nullable|string|max:255',
            'bg_color_solid' => 'nullable|string|max:7',
            'price' => 'nullable|string|max:50',
            'original_price' => 'nullable|string|max:50',
            'discount_tag' => 'nullable|string|max:50',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            // Delete old image if it exists and is local
            if ($banner->image_path && !str_starts_with($banner->image_path, 'http')) {
                $oldPath = str_replace('/storage/', '', $banner->image_path);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('banners', 'public');
            $data['image_path'] = Storage::url($path);
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        if ($banner->image_path && !str_starts_with($banner->image_path, 'http')) {
            $oldPath = str_replace('/storage/', '', $banner->image_path);
            Storage::disk('public')->delete($oldPath);
        }
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully.');
    }
}
