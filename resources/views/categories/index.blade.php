<x-main-layout 
    title="Категории товаров - ESHOP" 
    description="Все категории товаров в нашем интернет-магазине" 
    keywords="категории, товары, электроника, одежда, дом">
    
    <div class="container mx-auto">
        <h2 class="text-3xl font-bold text-center mb-8">Категории товаров</h2>
        <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('categories.show', $category) }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
                <div class="text-[#0ab4b4] text-5xl mb-3">📦</div>
                <h3 class="font-semibold text-xl">{{ $category->title }}</h3>
                <p class="text-gray-600 mt-2">{{ $category->products->count() }} товаров</p>
            </a>
            @endforeach
        </div>
    </div>
</x-main-layout>