<x-main-layout title="ESHOP - Каталог товаров" 
    description="Каталог всех товаров нашего магазина по категориям"
    keywords="каталог, товары, купить, мебель, дача"
>
    <div class="container mx-auto">
        <h2 class="text-2xl font-bold mb-6">Каталог товаров</h2>
        
        @foreach ($categories as $category)
            <h3 class="text-xl font-semibold mt-8 mb-4">{{ $category->title }}</h3>
            
            <div class="grid grid-cols-1 gap-4">
                @foreach ($category->products as $product)
                <div class="border p-4 flex items-center shadow-sm">
                    <img class="w-28 h-full aspect-1 mr-4" src="{{ Vite::asset($product->path_img) }}" alt="{{ $product->title }}">
                    
                    <div class="flex-grow">
                        <h4 class="font-bold">{{ $product->title }}</h4>
                        <p class="text-gray-600 text-sm">{{ $product->description }}</p>
                        <p class="text-[#0ab4b4] font-bold">{{ $product->price }} ₽</p>
                    </div>

                    <div class="flex flex-col gap-2 ml-auto text-right">
                        
                        <div class="text-xs text-gray-400">
                            
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endforeach
    </div>
</x-main-layout>