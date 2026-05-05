<x-main-layout 
    title="ESHOP - {{ $category->title }}" 
    description="Купить {{ $category->title }} в интернет-магазине ESHOP"
    keywords="{{ $category->title }}, купить {{ $category->title }}" >
    
    <div class="container mx-auto">
        <div class="mb-6">
            <a href="{{ route('categories.index') }}" class="text-emerald-600 hover:underline">← Все категории</a>
        </div>
        
        <h2 class="text-3xl font-bold mb-8">{{ $category->title }}</h2>
        
        <div class="grid md:grid-cols-3 lg:grid-cols-5 gap-6">
            @forelse($products as $product)
            <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col h-full border-white border-2 hover:border-emerald-200 transition-all">

                <div class="w-full h-48 bg-gray-100">
                    <img class="w-full h-full object-cover" 
                         src="{{ Vite::asset('resources/img/' . $product->path_img) }}" 
                         alt="{{ $product->title }}">
                </div>

                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="font-semibold text-lg mb-2">{{ $product->title }}</h3>
                    <p class="text-gray-600 text-sm mb-2 flex-grow">{{ Str::limit($product->description, 80) }}</p>
                    
                    <p class="text-emerald-600 font-bold text-xl mb-3">{{ number_format($product->price, 2) }} ₽</p>
                    
                    <a href="{{ route('products.show', $product->slug) }}" 
                       class="block text-center bg-emerald-500 text-white px-4 py-2 rounded-lg border-2 border-emerald-500 hover:border-emerald-500 hover:bg-white hover:text-emerald-500 transition-all mt-auto">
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