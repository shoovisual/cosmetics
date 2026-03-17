@extends('layouts.admin')

@section('title', 'Edit Banner')
@section('page-title', 'Edit Banner')
@section('page-description', 'Update banner details and visually customize colors')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Title -->
                        <div class="col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Banner Title *</label>
                            <div class="flex space-x-2">
                                <input type="text" name="title" id="title" required value="{{ old('title', $banner->title) }}"
                                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <div class="flex flex-col items-center">
                                    <label class="text-[10px] text-gray-400 uppercase font-bold">Color</label>
                                    <input type="color" name="title_color" value="{{ old('title_color', $banner->title_color ?? '#1F2937') }}"
                                           class="h-10 w-12 p-1 rounded border border-gray-300 cursor-pointer">
                                </div>
                            </div>
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Subtitle -->
                        <div class="col-span-2">
                            <label for="subtitle" class="block text-sm font-medium text-gray-700 mb-1">Subtitle / Tagline</label>
                            <div class="flex space-x-2">
                                <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle', $banner->subtitle) }}"
                                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <div class="flex flex-col items-center">
                                    <label class="text-[10px] text-gray-400 uppercase font-bold">Color</label>
                                    <input type="color" name="subtitle_color" value="{{ old('subtitle_color', $banner->subtitle_color ?? '#4B5563') }}"
                                           class="h-10 w-12 p-1 rounded border border-gray-300 cursor-pointer">
                                </div>
                            </div>
                            @error('subtitle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Background Type -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Background Type</label>
                            <div class="flex space-x-6">
                                <label class="flex items-center">
                                    <input type="radio" name="bg_type" value="gradient" {{ old('bg_type', $banner->bg_type) == 'gradient' ? 'checked' : '' }} class="mr-2 text-purple-600 focus:ring-purple-500">
                                    <span class="text-sm text-gray-700">Gradient (Tailwind)</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="bg_type" value="solid" {{ old('bg_type', $banner->bg_type) == 'solid' ? 'checked' : '' }} class="mr-2 text-purple-600 focus:ring-purple-500">
                                    <span class="text-sm text-gray-700">Solid Color</span>
                                </label>
                            </div>
                        </div>

                        <!-- Background Options -->
                        <div id="gradient_options" class="{{ old('bg_type', $banner->bg_type) == 'gradient' ? '' : 'hidden' }}">
                            <label for="bg_color" class="block text-sm font-medium text-gray-700 mb-1">Gradient Classes</label>
                            <input type="text" name="bg_color" id="bg_color" placeholder="from-pink-200 to-pink-300" value="{{ old('bg_color', $banner->bg_color) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <p class="text-[11px] text-gray-500 mt-1">Example: from-purple-100 to-purple-200</p>
                        </div>

                        <div id="solid_options" class="{{ old('bg_type', $banner->bg_type) == 'solid' ? '' : 'hidden' }}">
                            <label for="bg_color_solid" class="block text-sm font-medium text-gray-700 mb-1">Solid Color</label>
                            <input type="color" name="bg_color_solid" id="bg_color_solid" value="{{ old('bg_color_solid', $banner->bg_color_solid ?? '#F3F4F6') }}"
                                   class="h-10 w-full p-1 rounded border border-gray-300 cursor-pointer">
                        </div>

                        <!-- Button Customization -->
                        <div class="col-span-2 border-t border-gray-100 pt-4">
                            <h4 class="text-sm font-semibold text-gray-800 mb-4">Button Customization</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="button_text" class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                                    <input type="text" name="button_text" id="button_text" value="{{ old('button_text', $banner->button_text) }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                </div>
                                <div class="flex space-x-4">
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Button BG</label>
                                        <input type="color" name="button_bg_color" value="{{ old('button_bg_color', $banner->button_bg_color ?? '#9333EA') }}"
                                               class="h-10 w-full p-1 rounded border border-gray-300 cursor-pointer">
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                                        <input type="color" name="button_text_color" value="{{ old('button_text_color', $banner->button_text_color ?? '#FFFFFF') }}"
                                               class="h-10 w-full p-1 rounded border border-gray-300 cursor-pointer">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Image -->
                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                            <input type="file" name="image" id="image"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm">
                        </div>

                        <!-- Position -->
                        <div>
                            <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Position *</label>
                            <select name="position" id="position" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="main" {{ old('position', $banner->position) == 'main' ? 'selected' : '' }}>Main</option>
                                <option value="side_1" {{ old('position', $banner->position) == 'side_1' ? 'selected' : '' }}>Side 1</option>
                                <option value="side_2" {{ old('position', $banner->position) == 'side_2' ? 'selected' : '' }}>Side 2</option>
                            </select>
                        </div>

                        <!-- Is Active -->
                        <div class="col-span-2">
                            <label class="flex items-center space-x-3">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                <span class="text-sm font-medium text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('admin.banners.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">Save Changes</button>
                </div>
            </form>
        </div>

        <!-- Preview Section -->
        <div class="lg:col-span-1">
            <div class="sticky top-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Live Preview</h3>
                <div id="banner_preview" class="rounded-2xl p-6 shadow-lg relative overflow-hidden transition-all duration-300 min-h-[300px] flex flex-col justify-center">
                    <div class="relative z-10">
                        <span id="preview_subtitle" class="text-sm font-semibold mb-2 block">Subtitle Text</span>
                        <h2 id="preview_title" class="text-2xl font-bold mb-4">Banner Title Goes Here</h2>
                        <a id="preview_button" href="javascript:void(0)" class="inline-block px-6 py-2 rounded-lg font-medium transition-all">
                            Button Text
                        </a>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-1/2 opacity-30">
                        <img id="preview_image" src="{{ $banner->image_path }}" class="h-full w-full object-cover">
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-4 italic text-center">Note: Layout adjusts based on position (Main vs Side)</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bgTypeInputs = document.querySelectorAll('input[name="bg_type"]');
        const gradOptions = document.getElementById('gradient_options');
        const solidOptions = document.getElementById('solid_options');
        
        const preview = document.getElementById('banner_preview');
        const previewTitle = document.getElementById('preview_title');
        const previewSubtitle = document.getElementById('preview_subtitle');
        const previewButton = document.getElementById('preview_button');
        const previewImage = document.getElementById('preview_image');

        const inputs = {
            title: document.querySelector('input[name="title"]'),
            titleColor: document.querySelector('input[name="title_color"]'),
            subtitle: document.querySelector('input[name="subtitle"]'),
            subtitleColor: document.querySelector('input[name="subtitle_color"]'),
            bgType: () => document.querySelector('input[name="bg_type"]:checked').value,
            bgColorSolid: document.querySelector('input[name="bg_color_solid"]'),
            bgColorGrad: document.querySelector('input[name="bg_color"]'),
            buttonText: document.querySelector('input[name="button_text"]'),
            buttonBg: document.querySelector('input[name="button_bg_color"]'),
            buttonTextCol: document.querySelector('input[name="button_text_color"]'),
            image: document.querySelector('input[name="image"]')
        };

        function updatePreview() {
            previewTitle.textContent = inputs.title.value || 'Banner Title';
            previewTitle.style.color = inputs.titleColor.value;
            
            previewSubtitle.textContent = inputs.subtitle.value || 'Subtitle Text';
            previewSubtitle.style.color = inputs.subtitleColor.value;
            
            previewButton.textContent = inputs.buttonText.value || 'Shop Now';
            previewButton.style.backgroundColor = inputs.buttonBg.value;
            previewButton.style.color = inputs.buttonTextCol.value;

            if (inputs.bgType() === 'solid') {
                preview.style.background = inputs.bgColorSolid.value;
                preview.className = preview.className.replace(/bg-linear-to-r\s+[^\s]+/, '');
            } else {
                preview.style.background = '';
                // Simple representation of gradient
                preview.className = `rounded-2xl p-6 shadow-lg relative overflow-hidden transition-all duration-300 min-h-[300px] flex flex-col justify-center bg-linear-to-r ${inputs.bgColorGrad.value}`;
            }
        }

        // Event Listeners
        Object.values(inputs).forEach(input => {
            if (input && input.addEventListener) {
                input.addEventListener('input', updatePreview);
            }
        });

        bgTypeInputs.forEach(radio => {
            radio.addEventListener('change', () => {
                if (radio.value === 'gradient') {
                    gradOptions.classList.remove('hidden');
                    solidOptions.classList.add('hidden');
                } else {
                    gradOptions.classList.add('hidden');
                    solidOptions.classList.remove('hidden');
                }
                updatePreview();
            });
        });

        // Image Preview
        inputs.image.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Initial update
        updatePreview();
    });
</script>
@endsection
