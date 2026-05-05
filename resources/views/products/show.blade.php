<x-main-layout 
    title="{{ $product->title }} — ESHOP" 
    description="{{ Str::limit($product->description, 150) }}"
    keywords="{{ $product->title }}, {{ $product->category->title }}, заказать, цена"
>
    
    <div class="container mx-auto">
        <div class="mb-6">
            <a href="{{ route('categories.show', $product->category) }}" class="text-emerald-600 hover:underline">Назад</a>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2 p-6">
                    @if($product->path_img)
                        <div class="relative">
                            <img class="w-28 h-full aspect-1 mr-4" src="{{ Vite::asset($product->path_img) }}" alt="{{ $product->title }}">
                        </div>
                        <div class="flex gap-2 mt-4">

                        </div>
                    @else
                        <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg">Нет фото</div>
                    @endif
                </div>
                
                <div class="md:w-1/2 p-6">
                    <h2 class="text-3xl font-bold mb-4">{{ $product->title }}</h2>
                    <p class="text-gray-600 mb-4">{{ $product->description }}</p>
                    <p class="text-gray-600 mb-2">Категория: <a href="{{ route('categories.show', $product->category) }}" class="text-emerald-600 hover:underline">{{ $product->category->title }}</a></p>
                    <p class="text-4xl font-bold text-emerald-600 mb-6">{{ number_format($product->price, 2) }} ₽</p>
                    
                    <form action="#" method="POST" class="flex items-center gap-4">
                        @csrf
                        <div class="flex items-center border rounded-lg">
                            <button type="button" class="px-3 py-2 border-r hover:bg-gray-100" onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                            <input type="number" name="quantity" value="1" min="1" class="w-16 text-center border-0 focus:outline-none">
                            <button type="button" class="px-3 py-2 border-l hover:bg-gray-100" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                        </div>
                        <button type="submit" class="flex-1 bg-emerald-500 text-white px-6 py-3 rounded-lg font-semibold border-2 border-emerald-500 hover:bg-white hover:text-emerald-500 transition">
                            Купить
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>