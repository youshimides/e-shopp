<x-main-layout 
    title="ESHOP - Категории товаров" 
    description="Все категории товаров в нашем интернет-магазине"
    keywords="Категории, Категории для Дачи, Категории для Кухни, Товары для Дачи, Товары для Кухни" >
    
    <div class="container mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold">Категории товаров</h2>
            <div class="w-120 h-0.5 bg-emerald-500 mx-auto mt-3"></div>
        </div>
        
        <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('categories.show', $category) }}" 
               class="group bg-white rounded-lg shadow p-6 transition text-center border-white border-2 hover:border-emerald-500 transition-all">
                
                <h3 class="font-semibold text-xl group-hover:text-emerald-600 transition-colors">
                    {{ $category->title }}
                </h3>
                <p class="text-gray-600 mt-2">{{ $category->products->count() }} товаров</p>
            </a>
            @endforeach
        </div>
    </div>
</x-main-layout>