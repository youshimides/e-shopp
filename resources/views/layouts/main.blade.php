<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ESHOP - Главная</title>
    <meta name="description" content="{{ 'Лучший интернет-магазин с широким ассортиментом товаров' }}">
    
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Heroicons --}}
    <script src="https://unpkg.com/@heroicons/react/24/outline/index.js" defer></script>
    
    {{-- Кастомные стили (только для базовых настроек) --}}
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
    </style>
    
    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="text-3xl font-bold tracking-tight">
                        <span class="text-[#0ab4b4]">E</span><span class="text-gray-800">SHOP</span>
                    </div>
                </a>

                <div class="flex-1 max-w-md mx-auto lg:mx-0 w-full">
                    <form action="#" method="GET" class="relative">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Поиск товаров..." 
                            class="w-full px-4 py-2 pl-10 pr-12 rounded-full border border-gray-300 focus:border-[#0ab4b4] focus:outline-none focus:ring-1 focus:ring-[#0ab4b4] transition"
                        >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 top-1/2 transform -translate-y-1/4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/4 bg-[#0ab4b4] hover:bg-[#089999] text-white px-3 py-1 rounded-full text-sm transition">Найти</button>
                    </form>
                </div>

                <nav>
                    <ul class="flex flex-wrap justify-center gap-6 md:gap-8">
                        <li>
                            <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-[#0ab4b4] transition font-medium {{ request()->routeIs('products.index') ? 'text-[#0ab4b4] border-b-2 border-[#0ab4b4] pb-1' : '' }}">
                                Главная
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('products.create') }}" class="text-gray-700 hover:text-[#0ab4b4] transition font-medium {{ request()->routeIs('products.create') ? 'text-[#0ab4b4] border-b-2 border-[#0ab4b4] pb-1' : '' }}">
                                Создать продукт
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-700 hover:text-[#0ab4b4] transition font-medium">
                                Контакты
                            </a>
                        </li>
                    </ul>
                </nav>

                <a href="#" class="relative flex items-center gap-2 bg-gray-100 hover:bg-[#0ab4b4] hover:text-white px-4 py-2 rounded-full transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 21v-6" />
                    </svg>
                    <span class="text-sm font-medium">Корзина</span>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif
            
            {{ $slot }}
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row justify-between gap-8 pb-8 border-b border-gray-800">
                <div class="flex-1">
                    <h4 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#0ab4b4]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Категории товаров
                    </h4>
                    <ul class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2 text-sm">
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="hover:text-[#0ab4b4] transition">
                                    {{ $category->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="md:text-right">
                    <h4 class="text-white font-semibold mb-4 flex items-center gap-2 md:justify-end">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#0ab4b4]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        О магазине
                    </h4>
                    <p class="text-sm">Лучшие товары по лучшим ценам</p>
                    <p class="text-sm mt-1">Быстрая доставка по всей стране</p>
                </div>
            </div>

            <div class="text-center text-sm text-gray-500 pt-6">
                © 2026 ESHOP. Все права защищены. <br>
                create by serliosss
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>