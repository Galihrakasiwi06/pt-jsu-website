<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PT Jaya Satwa Unggul') }} - @yield('title', 'Pakan Ternak Berkualitas')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50" x-data="{ mobileMenuOpen: false }" x-cloak>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <span class="text-2xl font-bold text-green-600">JSU</span>
                        <span class="ml-2 text-gray-700 hidden sm:block">PT Jaya Satwa Unggul</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'text-green-600 font-semibold' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('products.*') ? 'text-green-600 font-semibold' : '' }}">
                        Produk
                    </a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('about') ? 'text-green-600 font-semibold' : '' }}">
                        Tentang Kami
                    </a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('contact') ? 'text-green-600 font-semibold' : '' }}">
                        Kontak
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 hover:text-green-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t">
                <a href="{{ route('home') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'bg-green-50 text-green-600' : '' }}">
                    Home
                </a>
                <a href="{{ route('products.index') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('products.*') ? 'bg-green-50 text-green-600' : '' }}">
                    Produk
                </a>
                <a href="{{ route('about') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('about') ? 'bg-green-50 text-green-600' : '' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('contact') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'bg-green-50 text-green-600' : '' }}">
                    Kontak
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Floating Cart Button -->
    @include('components.cart-button')

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">PT Jaya Satwa Unggul</h3>
                    <p class="text-gray-300">Penyedia pakan ternak berkualitas tinggi untuk meningkatkan produktivitas ternak Anda.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Menu</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white">Produk</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li>Kec Cicurug Desa Tenjolaya</li>
                        <li>Sukabumi, Jawa Barat</li>
                        <li>Phone: 0813-1510-3677</li>
                        <li>Email: info@jayasatwaunggul.com</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} PT Jaya Satwa Unggul. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
