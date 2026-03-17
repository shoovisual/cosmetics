<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Cosmetics Admin</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        .content-shift {
            transition: margin-left 0.3s ease-in-out;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-inter">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar sidebar-transition fixed left-0 top-0 z-50 h-full w-64 bg-white shadow-lg border-r border-gray-200">
        <!-- Logo Section -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="flex items-center">
                <a href="{{ url('/') }}" class="text-2xl font-bold text-purple-600">
                <img src="{{ asset('img/logo-vertical.svg') }}" width="120px" alt="mosco cosmetics logo"></a>
            </div>
            </div>
            <button id="sidebar-close" class="md:hidden text-gray-500 hover:text-gray-700">
                <i class="bi bi-x-lg text-xl"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="p-4 space-y-2">
            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Main</p>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-purple-50 text-purple-700 border-r-2 border-purple-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-speedometer2 text-lg"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </div>

            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Management</p>
                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-purple-50 text-purple-700 border-r-2 border-purple-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-box-seam text-lg"></i>
                    <span class="font-medium">Products</span>
                    <span class="ml-auto bg-purple-100 text-purple-600 text-xs px-2 py-1 rounded-full">{{ \App\Models\Product::count() }}</span>
                </a>

                <a href="{{ route('admin.banners.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.banners.*') ? 'bg-purple-50 text-purple-700 border-r-2 border-purple-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-layout-three-columns text-lg"></i>
                    <span class="font-medium">Banners</span>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors text-gray-400 cursor-not-allowed">
                    <i class="bi bi-people text-lg"></i>
                    <span class="font-medium">Customers</span>
                    <span class="ml-auto text-xs">Soon</span>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors text-gray-400 cursor-not-allowed">
                    <i class="bi bi-cart-check text-lg"></i>
                    <span class="font-medium">Orders</span>
                    <span class="ml-auto text-xs">Soon</span>
                </a>
            </div>

            <div class="mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Configuration</p>
                <a href="{{ route('admin.settings.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-purple-50 text-purple-700 border-r-2 border-purple-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-gear text-lg"></i>
                    <span class="font-medium">Settings</span>
                </a>
            </div>
        </nav>

        <!-- User Profile Section -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center">
                    <i class="bi bi-person-fill text-white"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">Admin User</p>
                    <p class="text-xs text-gray-500 truncate">admin@cosmetics.com</p>
                </div>
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-600" title="View Site">
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div id="main-content" class="content-shift ml-0 md:ml-64">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center space-x-4">
                    <button id="sidebar-toggle" class="md:hidden text-gray-500 hover:text-gray-700">
                        <i class="bi bi-list text-xl"></i>
                    </button>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-sm text-gray-500">@yield('page-description', 'Manage your cosmetics store')</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <div class="hidden sm:block relative">
                        <input type="text" placeholder="Search..."
                               class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <i class="bi bi-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>

                    <!-- Notifications -->
                    <button class="relative p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg">
                        <i class="bi bi-bell text-lg"></i>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                    </button>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button class="flex items-center space-x-2 p-2 hover:bg-gray-100 rounded-lg">
                            <div class="w-8 h-8 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center">
                                <i class="bi bi-person-fill text-white text-sm"></i>
                            </div>
                            <i class="bi bi-chevron-down text-gray-400 text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            @yield('content')
        </main>
    </div>

    <script>
        // Sidebar toggle functionality
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarClose = document.getElementById('sidebar-close');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const mainContent = document.getElementById('main-content');

        function openSidebar() {
            sidebar.classList.add('open');
            sidebarOverlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        sidebarToggle?.addEventListener('click', openSidebar);
        sidebarClose?.addEventListener('click', closeSidebar);
        sidebarOverlay?.addEventListener('click', closeSidebar);

        // Close sidebar on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSidebar();
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                closeSidebar();
            }
        });
    </script>
</body>
</html>
