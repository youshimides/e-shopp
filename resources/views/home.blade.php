<x-main-layout 
    title="ESHOP - Лучший интернет-магазин" 
    description="Широкий ассортимент товаров по лучшим ценам. Быстрая доставка по всей стране." 
    keywords="интернет-магазин, товары, покупки, скидки">
    
    {{-- Баннер с акциями --}}
    <div class="bg-gradient-to-r from-[#0ab4b4] to-[#089999] text-white rounded-xl p-8 mb-12">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4">Весенняя распродажа!</h1>
            <p class="text-xl mb-6">Скидки до 50% на все товары</p>
            <a href="{{ route('products.index') }}" class="bg-white text-[#0ab4b4] px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                Перейти к покупкам
            </a>
        </div>
    </div>
    
    {{-- О компании --}}
    <div class="mb-12">
        <h2 class="text-3xl font-bold text-center mb-8">О компании</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="text-[#0ab4b4] text-4xl mb-3">✓</div>
                <h3 class="font-semibold text-lg mb-2">Качество</h3>
                <p class="text-gray-600">Только проверенные товары от лучших производителей</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="text-[#0ab4b4] text-4xl mb-3">🚚</div>
                <h3 class="font-semibold text-lg mb-2">Быстрая доставка</h3>
                <p class="text-gray-600">Доставляем по всей стране в кратчайшие сроки</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="text-[#0ab4b4] text-4xl mb-3">↻</div>
                <h3 class="font-semibold text-lg mb-2">Гарантия возврата</h3>
                <p class="text-gray-600">Легкий возврат товара в течение 14 дней</p>
            </div>
        </div>
    </div>
</x-main-layout>