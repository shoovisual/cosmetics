<!-- Service Features Section -->
<section class="bg-white py-12 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @foreach ([
                ['icon' => 'bi bi-truck', 'title' => 'Free Shipping', 'description' => 'Free shipping on orders over TZS 50,000'],
                ['icon' => 'bi bi-arrow-repeat', 'title' => 'Returns Policy', 'description' => 'Within 30 days for no exchange'],
                ['icon' => 'bi bi-headset', 'title' => 'Online Support', 'description' => '24 hours a day, 7 days a week'],
                ['icon' => 'bi bi-credit-card', 'title' => 'Flexible Payment', 'description' => 'Pay with Multiple Credit Cards'],
            ] as $feature)
            <div class="text-center">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="{{ $feature['icon'] }} text-purple-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">{{ $feature['title'] }}</h3>
                <p class="text-gray-600 text-sm">{{ $feature['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Newsletter Signup -->
<section class="bg-purple-600 text-white py-8">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div>
                    <h3 class="text-xl font-bold text-white">Join our newsletter and get discount for your first order</h3>
                    <p class="text-white text-sm">Get E-mail updates about our latest shop and special offers.</p>
                </div>
            </div>
            <div class="flex">
                <input type="email" placeholder="Your email address" class="px-4 py-3 w-80 text-gray-800  bg-white focus:outline-none rounded-l-lg">
                <a href="#" class="bg-gray-800 text-white px-8 py-3 rounded-r-lg font-semibold hover:bg-gray-700 transition-colors">
                    Subscribe
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Main Footer -->
<footer class="bg-white text-gray-800 py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Cosmika</h3>
                <div class="space-y-3 text-gray-600">
                    <p class="text-sm">Kariakoo, Msimbazi B,</p>
                    <p class="text-sm">Dar es Salaam, Tanzania.</p>
                    <a href="#" class="text-purple-600 text-sm underline">Show on map</a>
                </div>

                <!-- Social Media -->
                <div class="flex space-x-3 mt-6">
                    <a href="#" class="text-gray-600 hover:text-purple-600 transition-colors">
                        <i class="bi bi-facebook text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-purple-600 transition-colors">
                        <i class="bi bi-twitter-x text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-purple-600 transition-colors">
                        <i class="bi bi-instagram text-lg"></i>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-purple-600 transition-colors">
                        <i class="bi bi-pinterest text-lg"></i>
                    </a>
                </div>
            </div>

            <!-- Need Help -->
            <div>
                <h4 class="font-semibold mb-4 text-gray-800">Need help?</h4>
                <div class="space-y-3 text-gray-600 text-sm">
                    <div class="flex items-center space-x-2">
                        <i class="bi bi-telephone text-gray-600"></i>
                        <span>+255 754 123 456</span>
                    </div>
                    <p>Monday - Friday: 9:00-20:00</p>
                    <p>Saturday: 11:00 - 15:00</p>
                    <div class="flex items-center space-x-2 mt-4">
                        <i class="bi bi-envelope text-gray-600"></i>
                        <span>demo@example.com</span>
                    </div>
                </div>
            </div>

            <!-- Get to Know Us -->
            <div>
                <h4 class="font-semibold mb-4 text-gray-800">Get to know Us</h4>
                <ul class="space-y-2 text-gray-600 text-sm">
                    <li><a href="#" class="hover:text-purple-600 transition-colors">About Us</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">Term & Policy</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">Careers</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">News & Blog</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">Contact Us</a></li>
                </ul>
            </div>

            <!-- Information -->
            <div>
                <h4 class="font-semibold mb-4 text-gray-800">Information</h4>
                <ul class="space-y-2 text-gray-600 text-sm">
                    <li><a href="#" class="hover:text-purple-600 transition-colors">Help Center</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">Feedback</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">FAQs</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">Size Guide</a></li>
                    <li><a href="#" class="hover:text-purple-600 transition-colors">Payments</a></li>
                </ul>
            </div>


        </div>

        <!-- Bottom Section -->
        <div class="border-t border-gray-200 mt-8 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-600 mb-4 md:mb-0">
                    <p class="text-sm">&copy;{{ date('Y') }} cosmetics - Official Website by <a href="#" class="text-purple-600 hover:underline">Shoovisual</a>. All rights reserved.</p>
                </div>

                <!-- Payment Methods -->
                <div class="flex items-center space-x-4">
                    <div class="flex space-x-2">
                        <a href="#" class="hover:text-purple-600 transition-colors">
                            <img src="https://via.placeholder.com/40x25/4169E1/FFFFFF?text=Privacy Policy" alt="Privacy Policy" class="h-6">
                        </a>
                        <a href="#" class="hover:text-purple-600 transition-colors">
                            <img src="https://via.placeholder.com/40x25/EB001B/FFFFFF?text=Terms & Agreement" alt="Terms & Agreement" class="h-6">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
