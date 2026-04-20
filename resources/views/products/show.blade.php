<x-main-layout 
    title="{{ $product->title }} - ESHOP" 
    description="{{ $product->description }}" 
    keywords="{{ $product->title }}, купить, цена">
    
    <div class="container mx-auto">
        <div class="mb-6">
            <a href="{{ route('categories.show', $product->category) }}" class="text-[#0ab4b4] hover:underline">← Назад к {{ $product->category->title }}</a>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="md:flex">
                {{-- Слайдер изображений (простая версия) --}}
                <div class="md:w-1/2 p-6">
                    @if($product->path_img)
                        <div class="relative">
                            <img id="mainImage" class="w-full h-96 object-cover rounded-lg" src="{{ Vite::asset($product->path_img) }}" alt="{{ $product->title }}">
                        </div>
                        <div class="flex gap-2 mt-4">
                            <img class="w-20 h-20 object-cover rounded cursor-pointer border-2 border-transparent hover:border-[#0ab4b4]" src="{{ Vite::asset($product->path_img) }}" alt="Фото 1">
                            @if(file_exists(public_path(substr($product->path_img, 0, -4).'2'.substr($product->path_img, -4))))
                            <img class="w-20 h-20 object-cover rounded cursor-pointer border-2 border-transparent hover:border-[#0ab4b4]" src="{{ Vite::asset(substr($product->path_img, 0, -4).'2'.substr($product->path_img, -4)) }}" alt="Фото 2">
                            @endif
                        </div>
                    @else
                        <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg">Нет фото</div>
                    @endif
                </div>
                
                {{-- Информация о товаре --}}
                <div class="md:w-1/2 p-6">
                    <h2 class="text-3xl font-bold mb-4">{{ $product->title }}</h2>
                    <p class="text-gray-600 mb-4">{{ $product->description }}</p>
                    <p class="text-gray-600 mb-2">Категория: <a href="{{ route('categories.show', $product->category) }}" class="text-[#0ab4b4] hover:underline">{{ $product->category->title }}</a></p>
                    <p class="text-4xl font-bold text-[#0ab4b4] mb-6">{{ number_format($product->price, 2) }} ₽</p>
                    
                    <form action="#" method="POST" class="flex items-center gap-4">
                        <div class="flex items-center border rounded-lg">
                            <button type="button" class="px-3 py-2 border-r hover:bg-gray-100">-</button>
                            <input type="number" name="quantity" value="1" min="1" class="w-16 text-center border-0 focus:outline-none">
                            <button type="button" class="px-3 py-2 border-l hover:bg-gray-100">+</button>
                        </div>
                        <button type="submit" class="flex-1 bg-[#0ab4b4] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#089999] transition">
                            Купить
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        // Простой слайдер для смены главного изображения
        const thumbnails = document.querySelectorAll('.cursor-pointer');
        const mainImage = document.getElementById('mainImage');
        
        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function() {
                mainImage.src = this.src;
                thumbnallets.forEach(t => t.classList.remove('border-[#0ab4b4]'));
                this.classList.add('border-[#0ab4b4]');
            });
        });
    </script>
    @endpush
</x-main-layout>