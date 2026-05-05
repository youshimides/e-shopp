<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'ESHOP' }}</title>
    <meta name="description" content="Премиальный интернет-магазин с широким ассортиментом">
    <meta name="keyword" content="eshop">
    
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#10b981', // emerald-500
                        primaryDark: '#059669', // emerald-600
                        accent: '#ecfdf5', // emerald-50
                    }
                }
            }
        }
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .search-gradient {
            background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
        }
    </style>
    
    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">

    <header class="bg-white/80 border-b border-emerald-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-8">
                
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2 group">
                    <div class="w-30 h-10 bg-primary rounded-l flex items-center justify-center text-white shadow-lg ">
                        <span class="text-xl font-bold italic">eshop</span>
                    </div>
                    
                </a>

                <!-- Search Bar -->
                <div class="hidden md:block flex-1 max-w-xl">
                    <form action="#" method="GET" class="relative group">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Поиск" 
                            class="w-full bg-slate-100 px-5 py-2.5 pl-12 rounded-2xl border-none focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none text-sm"
                        >
                        <button type="submit" class="absolute right-1.5 top-2/2 -translate-y-1/2 search-gradient text-white px-5 py-1.5 rounded-xl text-sm font-semibold shadow-md hover:opacity-90 transition">
                            Найти
                        </button>
                    </form>
                </div>

                <div class="flex items-center gap-4">
                    <nav class="hidden lg:block">
                        <ul class="flex items-center gap-8 text-sm font-semibold text-slate-600">
                            <li><a href="{{ route('products.index') }}" class="hover:text-primary transition {{ request()->routeIs('products.index') ? 'text-primary' : '' }}">Каталог</a></li>
                            <li><a href="{{ route('products.create') }}" class="hover:text-primary transition">Добавить</a></li>
                            <li><a href="{{ route('categories.index') }}" class="hover:text-primary transition">Категории</a></li>
                        </ul>
                    </nav>
                    
                    <div class="h-8 w-[1px] bg-slate-200 mx-2 hidden sm:block"></div>

                    <a href="#" class="group relative p-2.5 bg-accent rounded-2xl text-primary hover:bg-primary hover:text-white transition-all duration-300 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 13H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 bg-primaryDark text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full border-2 border-white font-bold group-hover:scale-110 transition">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-xl mb-8 animate-fade-in shadow-sm">
                    <svg class="h-5 w-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-3xl p-6 md:p-10 shadow-xl shadow-slate-200/60 min-h-[400px]">
                {{ $slot }}
            </div>
        </div>
    </main>

    <footer class="bg-slate-900 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 lg:col-span-1">
                    <a href="#" class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-white">
                            <span class="font-bold">e</span>
                        </div>
                        <span class="text-xl font-bold text-white tracking-tight">SHOP</span>
                    </a>
                    <p class="text-sm leading-relaxed mb-6 italic text-slate-400">
                       e shop
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-widest text-xs">Категории</h4>
                    <ul class="space-y-3 text-sm">
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="hover:text-primary transition flex items-center gap-2 group">
                                    <span class="w-1 h-1 bg-slate-700 group-hover:bg-primary rounded-full transition-colors"></span>
                                    {{ $category->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-widest text-xs">Покупателям</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-primary transition tracking-wide">Доставка и оплата</a></li>
                        <li><a href="#" class="hover:text-primary transition tracking-wide">Возврат товара</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs">
                <p>&copy;del 2026</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>