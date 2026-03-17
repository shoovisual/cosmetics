@extends('layouts.admin')

@section('title', 'Banners')
@section('page-title', 'Banner Management')
@section('page-description', 'Manage hero section banners and their layout')

@section('content')
<div class="space-y-8">
    <!-- Layout Preview Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
            <i class="bi bi-layout-three-columns mr-2 text-purple-600"></i>
            Hero Section Layout Preview
        </h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- Main Banner Preview -->
            <div class="lg:col-span-2 relative group">
                @php $main = $banners->get('main')?->first(); @endphp
                <div class="aspect-[2/1] rounded-xl border-2 {{ $main ? 'border-purple-200 bg-purple-50' : 'border-dashed border-gray-300 bg-gray-50' }} flex flex-col items-center justify-center p-6 text-center transition-all">
                    @if($main)
                        <div class="absolute inset-0 rounded-xl overflow-hidden opacity-20">
                            <img src="{{ $main->image_path }}" class="w-full h-full object-cover" alt="">
                        </div>
                        <div class="relative z-10">
                            <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-bold rounded-full mb-3 inline-block uppercase tracking-wider">Main Banner</span>
                            <h4 class="text-xl font-bold text-gray-800">{{ $main->title }}</h4>
                            <p class="text-gray-600 text-sm mt-1">{{ $main->subtitle }}</p>
                            <div class="mt-4 flex space-x-2 justify-center">
                                <a href="{{ route('admin.banners.edit', $main->id) }}" class="p-2 bg-white rounded-lg shadow-sm border border-gray-200 text-blue-600 hover:bg-blue-50">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.banners.destroy', $main->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 bg-white rounded-lg shadow-sm border border-gray-200 text-red-600 hover:bg-red-50">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <span class="text-gray-400 font-medium">Main Banner Slot (Empty)</span>
                        <a href="{{ route('admin.banners.create', ['position' => 'main']) }}" class="mt-3 text-purple-600 hover:underline text-sm font-semibold">+ Add Main Banner</a>
                    @endif
                </div>
            </div>

            <!-- Side Banners Preview -->
            <div class="space-y-4">
                <!-- Side 1 Preview -->
                <div class="relative group">
                    @php $side1 = $banners->get('side_1')?->first(); @endphp
                    <div class="aspect-[2/1] lg:aspect-square rounded-xl border-2 {{ $side1 ? 'border-blue-200 bg-blue-50' : 'border-dashed border-gray-300 bg-gray-50' }} flex flex-col items-center justify-center p-4 text-center transition-all">
                        @if($side1)
                            <div class="absolute inset-0 rounded-xl overflow-hidden opacity-20">
                                <img src="{{ $side1->image_path }}" class="w-full h-full object-cover" alt="">
                            </div>
                            <div class="relative z-10">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full mb-2 inline-block uppercase tracking-wider">Side Banner 1</span>
                                <h4 class="text-lg font-bold text-gray-800">{{ $side1->title }}</h4>
                                <div class="mt-3 flex space-x-2 justify-center">
                                    <a href="{{ route('admin.banners.edit', $side1->id) }}" class="p-1.5 bg-white rounded-lg shadow-sm border border-gray-200 text-blue-600 hover:bg-blue-50">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.banners.destroy', $side1->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-white rounded-lg shadow-sm border border-gray-200 text-red-600 hover:bg-red-50">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <span class="text-gray-400 font-medium">Side 1 (Empty)</span>
                            <a href="{{ route('admin.banners.create', ['position' => 'side_1']) }}" class="mt-2 text-blue-600 hover:underline text-sm font-semibold">+ Add Side Banner 1</a>
                        @endif
                    </div>
                </div>

                <!-- Side 2 Preview -->
                <div class="relative group">
                    @php $side2 = $banners->get('side_2')?->first(); @endphp
                    <div class="aspect-[2/1] lg:aspect-square rounded-xl border-2 {{ $side2 ? 'border-emerald-200 bg-emerald-50' : 'border-dashed border-gray-300 bg-gray-50' }} flex flex-col items-center justify-center p-4 text-center transition-all">
                        @if($side2)
                            <div class="absolute inset-0 rounded-xl overflow-hidden opacity-20">
                                <img src="{{ $side2->image_path }}" class="w-full h-full object-cover" alt="">
                            </div>
                            <div class="relative z-10">
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full mb-2 inline-block uppercase tracking-wider">Side Banner 2</span>
                                <h4 class="text-lg font-bold text-gray-800">{{ $side2->title }}</h4>
                                <div class="mt-3 flex space-x-2 justify-center">
                                    <a href="{{ route('admin.banners.edit', $side2->id) }}" class="p-1.5 bg-white rounded-lg shadow-sm border border-gray-200 text-blue-600 hover:bg-blue-50">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.banners.destroy', $side2->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-white rounded-lg shadow-sm border border-gray-200 text-red-600 hover:bg-red-50">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <span class="text-gray-400 font-medium">Side 2 (Empty)</span>
                            <a href="{{ route('admin.banners.create', ['position' => 'side_2']) }}" class="mt-2 text-emerald-600 hover:underline text-sm font-semibold">+ Add Side Banner 2</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- All Banners List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">All Banners</h3>
            <a href="{{ route('admin.banners.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm font-medium">
                <i class="bi bi-plus-lg mr-2"></i> Add New Banner
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <tr>
                        <th class="px-6 py-4">Banner</th>
                        <th class="px-6 py-4">Position</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse(App\Models\Banner::all() as $banner)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="h-12 w-20 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100 border border-gray-200">
                                    <img src="{{ $banner->image_path }}" class="h-full w-full object-cover" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-bold text-gray-900">{{ $banner->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $banner->subtitle }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full 
                                {{ $banner->position === 'main' ? 'bg-purple-100 text-purple-700' : '' }}
                                {{ $banner->position === 'side_1' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $banner->position === 'side_2' ? 'bg-emerald-100 text-emerald-700' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $banner->position)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($banner->is_active)
                                <span class="flex items-center text-xs font-medium text-green-600">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> Active
                                </span>
                            @else
                                <span class="flex items-center text-xs font-medium text-gray-400">
                                    <span class="w-2 h-2 bg-gray-300 rounded-full mr-2"></span> Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.banners.edit', $banner->id) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Edit</a>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">No banners found. Click "Add New Banner" to get started.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
