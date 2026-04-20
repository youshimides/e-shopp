<x-main-layout 
    title="{{ $category->title }} - ESHOP" 
    description="Купить {{ $category->title }} в интернет-магазине ESHOP" 
    keywords="{{ $category->title }}, купить, товары">
    
    <div class="container mx-auto">
        <div class="mb-6">
            <a href="{{ route('categories.index') }}" class="text-[#0ab4b4] hover:underline">← Все категории</a>
        </div>
        
        <h2 class="text-3xl font-bold mb-8">{{ $category->title }}</h2>
        
        <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($product->path_img)
                    <img class="w-full h-48 object-cover" src="{{ Vite::asset($product->path_img) }}" alt="{{ $product->title }}">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">Нет фото</div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">{{ $product->title }}</h3>
                    <p class="text-gray-600 text-sm mb-2">{{ Str::limit($product->description, 80) }}</p>
                    <p class="text-[#0ab4b4] font-bold text-xl mb-3">{{ number_format($product->price, 2) }} ₽</p>
                    <a href="{{ route('products.show', $product) }}" class="block text-center bg-[#0ab4b4] text-white px-4 py-2 rounded-lg hover:bg-[#089999] transition">
                        Просмотреть
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">В этой категории пока нет товаров</p>
            </div>
            @endforelse
        </div>
    </div>
</x-main-layout>