<x-main-layout 
    title="eshop" 
>
    
    <div class="relative overflow-hidden bg-slate-900  mb-16 shadow-xl">
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-96 h-96 bg-emerald-500/10 rounded-full "></div>

        <div class="relative px-8 py-20 md:py-28 flex flex-col items-center text-center">
            <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">
                <span class="text-emerald-400">Грандиозная распродажа</span>
            </h1>
            <p class="text-slate-400 text-lg max-w-2xl mb-10 leading-relaxed">
                Обновите свой гардероб и технику с выгодой до 70%
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('products.index') }}" 
                   class="inline-flex items-center justify-center px-8 py-4 font-bold text-white bg-emerald-500 rounded-xl hover:bg-emerald-600 transition-colors shadow-lg shadow-emerald-900/20">
                    Перейти к покупкам
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="#about" class="px-8 py-4 font-bold text-slate-300 border border-slate-700 hover:bg-slate-800 hover:text-white rounded-xl transition-colors">
                    О компании
                </a>
            </div>
        </div>
    </div>
    
    <div id="about" class="mb-12 scroll-mt-24">
        <div class="flex flex-col items-center mb-12">
            <h2 class="text-3xl font-extrabold text-slate-800 mb-4">преимущества</h2>
            <div class="h-1 w-16 bg-emerald-500 rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3 text-slate-800">Качество</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Тщательно отбираем каждого поставщика. Только оригинальная продукция с гарантией.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3 text-slate-800">Быстрая доставка</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Доставляем заказы по всей стране в кратчайшие сроки через проверенные службы.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z" />
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3 text-slate-800">Гарантия возврата</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Возврат товара без лишних вопросов в течение 14 дней согласно законодательству.
                </p>
            </div>
        </div>
    </div>
</x-main-layout>