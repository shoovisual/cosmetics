@extends('layouts.app')

@section('title', isset($category) ? $category->name . ' - Products' : 'All Products')

@section('content')
<!-- Hero Section -->
<div class="bg-linear-to-r from-violet-600 to-fuchsia-600">
    <div class="container mx-auto px-4 py-16">
        <div class="text-center">
            @if(isset($category))
                <h1 class="text-4xl md:text-5xl font-bold text-white">{{ $category->name }}</h1>
                <p class="mt-3 text-white/90">
                    {{ $category->description ?? 'Discover our premium ' . strtolower($category->name) . ' collection' }}
                </p>
                <div class="mt-4 text-white/80 text-sm">
                    {{ $products->total() }} {{ Str::plural('product', $products->total()) }} available
                </div>
            @else
                <h1 class="text-4xl md:text-5xl font-bold text-white">Discover Beauty</h1>
                <p class="mt-3 text-white/90">Explore our curated collection of premium cosmetics and skincare products</p>
            @endif
        </div>
    </div>
</div>

<!-- Breadcrumb (for category views) -->
@if(isset($category))
<div class="bg-white">
    <div class="container mx-auto px-4 py-2">
        <nav class="text-sm flex text-gray-600">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-violet-600">Home</a></li>
                <li><span class="mx-2"><i class="bi bi-chevron-right"></i></span></li>
                <li><a href="{{ route('categories.index') }}" class="hover:text-violet-600">Categories</a></li>
                <li><span class="mx-2"><i class="bi bi-chevron-right"></i></span></li>
                <li class="text-gray-900 font-medium">{{ $category->name }}</li>
            </ol>
        </nav>
    </div>
</div>
@endif

<div class="py-8">
    <div class="w-full md:max-w-7xl mx-auto px-4">

        <!-- Filters -->
        <div class="card border border-gray-200 mb-6">
            <form method="GET" action="{{ isset($category) ? route('category.show', $category->slug) : route('products.all') }}" id="filterForm" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">Search Products</label>
                        <div class="relative">
                            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Search products..." class="placeholder-gray-200 w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                        </div>
                    </div>

                    @if(!isset($category))
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">Category</label>
                        <select id="category" name="category" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $categoryOption)
                                <option value="{{ $categoryOption->id }}" {{ request('category') == $categoryOption->id ? 'selected' : '' }}>{{ $categoryOption->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">Switch Category</label>
                        <select id="category" name="category" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-violet-500 focus:border-violet-500" onchange="switchCategory(this.value)">
                            <option value="{{ $category->id }}">{{ $category->name }} (Current)</option>
                            <option value="">All Categories</option>
                            @foreach($categories as $categoryOption)
                                <option value="{{ $categoryOption->id }}">{{ $categoryOption->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">Price Range (TZS)</label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min {{ number_format($priceRange->min_price ?? 0, 0) }}" min="0" step="0.01" class="w-full border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                            <span class="text-gray-400">-</span>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max {{ number_format($priceRange->max_price ?? 999, 0) }}" min="0" step="0.01" class="w-full border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">Sort By</label>
                        <select id="sort" name="sort" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-violet-500 focus:border-violet-500">
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                            <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Price Low-High</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-end gap-3">
                    <button type="submit" class="btn btn-primary flex items-center gap-2">
                        <i class="bi bi-filter"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('products.all') }}" class="btn btn-outline-secondary flex items-center gap-2">
                        <i class="bi bi-times"></i>
                        <span>Clear</span>
                    </a>
                </div>
            </form>
        </div>

        <div class="product-list ">
            <section class="lg:col-span-3">

                <div class="card border border-gray-200 mt-4 px-3">
                    @if($products->count() > 0)
                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6" id="products-grid">
                            @foreach($products as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>

                        <div class="mt-8">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="mt-6 bg-white rounded-xl shadow-sm p-12 text-center">
                            <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                <i class="fas fa-search text-gray-500"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-1">No products found</h4>
                            <p class="text-gray-600 mb-6">Try adjusting your filters or search terms to find what you're looking for</p>
                            <a href="{{ route('products.all') }}" class="inline-flex items-center gap-2 bg-violet-600 text-white px-4 py-2.5 rounded-lg hover:bg-violet-700">
                                <i class="fas fa-refresh"></i>
                                <span>View All Products</span>
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        </div>
    </div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced filter functionality
    const filterForm = document.getElementById('filterForm');
    const filterInputs = filterForm.querySelectorAll('select:not(#category), input[type="number"]');
    const productsGrid = document.getElementById('products-grid');

    // Auto-submit form when filters change with loading state
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            showLoadingState();
            filterForm.submit();
        });
    });

    // Enhanced search with debounce and loading state
    const searchInput = document.querySelector('input[name="search"]');
    let searchTimeout;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                showLoadingState();
                filterForm.submit();
            }, 500);
        });
    }

    // Loading state functionality
    function showLoadingState() {
        if (productsGrid) {
            productsGrid.classList.add('loading');
        }
    }

    // Enhanced view toggle functionality
    const gridView = document.getElementById('grid-view');
    const listView = document.getElementById('list-view');

    if (gridView && listView && productsGrid) {
        gridView.addEventListener('change', function() {
            if (this.checked) {
                productsGrid.className = 'products-grid fade-in-up';
                // Trigger animation
                setTimeout(() => {
                    productsGrid.classList.remove('fade-in-up');
                }, 600);
            }
        });

        listView.addEventListener('change', function() {
            if (this.checked) {
                productsGrid.className = 'products-list fade-in-up';
                // Trigger animation
                setTimeout(() => {
                    productsGrid.classList.remove('fade-in-up');
                }, 600);
            }
        });
    }

    // Mobile filter toggle
    function initMobileFilters() {
        const filterToggleBtn = document.createElement('button');
        filterToggleBtn.className = 'btn btn-primary d-lg-none mb-3';
        filterToggleBtn.innerHTML = '<i class="fas fa-filter me-2"></i>Filters';
        filterToggleBtn.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            border-radius: 50px;
            padding: 12px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;

        const filtersSection = document.querySelector('.filters-section');
        const overlay = document.createElement('div');
        overlay.className = 'filter-overlay';

        if (window.innerWidth <= 768 && filtersSection) {
            document.body.appendChild(filterToggleBtn);
            document.body.appendChild(overlay);

            filterToggleBtn.addEventListener('click', function() {
                filtersSection.classList.add('show');
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            });

            overlay.addEventListener('click', function() {
                filtersSection.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            });

            // Close button for mobile filters
            const closeBtn = document.createElement('button');
            closeBtn.className = 'btn-close position-absolute';
            closeBtn.style.cssText = 'top: 1rem; right: 1rem; z-index: 1051;';
            closeBtn.addEventListener('click', function() {
                filtersSection.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            });
            filtersSection.appendChild(closeBtn);
        }
    }

    // Product card animations
    function initProductAnimations() {
        const productCards = document.querySelectorAll('.product-card');

        // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        productCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    }

    // Quick filter functionality
    function initQuickFilters() {
        const quickFilterTags = document.querySelectorAll('.quick-filter-tag');

        quickFilterTags.forEach(tag => {
            tag.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active class from all tags
                quickFilterTags.forEach(t => t.classList.remove('active'));

                // Add active class to clicked tag
                this.classList.add('active');

                // Get filter value and apply it
                const filterType = this.dataset.filter;
                const filterValue = this.dataset.value;

                if (filterType && filterValue) {
                    const input = document.querySelector(`[name="${filterType}"]`);
                    if (input) {
                        input.value = filterValue;
                        showLoadingState();
                        filterForm.submit();
                    }
                }
            });
        });
    }

    // Wishlist functionality (placeholder)
    function initWishlistButtons() {
        const wishlistBtns = document.querySelectorAll('.wishlist-btn');

        wishlistBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const icon = this.querySelector('i');

                if (icon.classList.contains('far')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.style.background = 'var(--accent-color)';
                    this.style.color = 'white';
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    this.style.background = 'white';
                    this.style.color = 'var(--text-secondary)';
                }
            });
        });
    }

    // Quick view functionality (placeholder)
    function initQuickViewButtons() {
        const quickViewBtns = document.querySelectorAll('.quick-view-btn');

        quickViewBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Placeholder for quick view modal
                console.log('Quick view clicked');
                // You can implement a modal here
            });
        });
    }

    // Price range validation
    function initPriceValidation() {
        const minPriceInput = document.querySelector('input[name="min_price"]');
        const maxPriceInput = document.querySelector('input[name="max_price"]');

        if (minPriceInput && maxPriceInput) {
            function validatePriceRange() {
                const minPrice = parseFloat(minPriceInput.value) || 0;
                const maxPrice = parseFloat(maxPriceInput.value) || Infinity;

                if (minPrice > maxPrice) {
                    maxPriceInput.value = minPrice;
                }
            }

            minPriceInput.addEventListener('change', validatePriceRange);
            maxPriceInput.addEventListener('change', validatePriceRange);
        }
    }

    // Initialize all functionality
    initMobileFilters();
    initProductAnimations();
    initQuickFilters();
    initWishlistButtons();
    initQuickViewButtons();
    initPriceValidation();

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            const filtersSection = document.querySelector('.filters-section');
            const overlay = document.querySelector('.filter-overlay');

            if (filtersSection) {
                filtersSection.classList.remove('show');
            }
            if (overlay) {
                overlay.classList.remove('show');
            }
            document.body.style.overflow = '';
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Function to handle category switching
function switchCategory(categoryId) {
    if (categoryId === '') {
        // Redirect to all products
        window.location.href = '{{ route("products.all") }}';
    } else if (categoryId !== '{{ isset($category) ? $category->id : "" }}') {
        // Find the category slug and redirect
        @if(isset($categories))
        const categories = {
            @foreach($categories as $cat)
            '{{ $cat->id }}': '{{ $cat->slug }}',
            @endforeach
        };

        if (categories[categoryId]) {
            window.location.href = '/category/' + categories[categoryId];
        }
        @endif
    }
}
</script>
@endsection
