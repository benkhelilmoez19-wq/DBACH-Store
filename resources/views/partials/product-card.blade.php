@php
    // Logique pour les tags "Accessoires" (Automatique selon le nom ou la catégorie)
    $productName = strtolower($product->name);
    $categoryName = strtolower($product->category->name ?? '');
    $isAccessory = str_contains($productName, 'montre') || 
                    str_contains($productName, 'lunette') || 
                    str_contains($productName, 'ceinture') || 
                    str_contains($categoryName, 'accessoire');
@endphp

<div class="product-card group relative" 
     data-category="{{ $categoryName }} {{ $isAccessory ? 'accessoires' : '' }}" 
     data-gender="{{ strtolower($product->gender ?? 'homme') }}">
    
    <div class="glass p-4 rounded-[40px] hover:border-gold/40 transition-all duration-700 flex flex-col h-full shadow-2xl relative overflow-hidden group">
        
        <div class="absolute top-6 left-6 z-10">
            <span class="bg-black/40 backdrop-blur-md text-white text-[8px] font-black uppercase tracking-[0.2em] px-3 py-1.5 rounded-full border border-white/10 group-hover:bg-gold group-hover:text-black transition-colors duration-500">
                {{ $product->gender ?? 'Unisex' }}
            </span>
        </div>

        <div class="relative overflow-hidden rounded-[32px] aspect-[4/5] mb-6 bg-slate-900 border border-white/5">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover transition duration-1000 group-hover:scale-110 group-hover:rotate-1">
            @else
                <div class="w-full h-full flex items-center justify-center bg-slate-800">
                    <i class="fa-solid fa-shirt text-5xl text-slate-700"></i>
                </div>
            @endif
            
            <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col items-center justify-center gap-4">
                <button onclick='openProductModal(@json($product->load("category")))' 
                        class="bg-white text-black px-8 py-3 rounded-full font-black text-[10px] uppercase tracking-widest transform translate-y-8 group-hover:translate-y-0 transition duration-500 hover:bg-gold">
                    Aperçu Rapide
                </button>
                
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-full px-8 transform translate-y-8 group-hover:translate-y-0 transition duration-500 delay-75">
                    @csrf
                    <button type="submit" class="w-full bg-gold text-black px-8 py-3 rounded-full font-black text-[10px] uppercase tracking-widest hover:bg-white transition-colors">
                        <i class="fa-solid fa-bag-shopping mr-2"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
        
        <div class="px-4 pb-4 mt-auto text-center md:text-left">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-start mb-2">
                <span class="text-[9px] text-gold font-bold uppercase tracking-[0.3em]">
                    {{ $product->category->name ?? 'Collection Exclusive' }}
                </span>
            </div>
            
            <h3 class="text-xl font-black uppercase italic tracking-tighter mb-4 text-white group-hover:text-gold transition-colors duration-300">
                {{ $product->name }}
            </h3>
            
            <div class="flex justify-between items-center pt-5 border-t border-white/10">
                <div class="flex flex-col">
                    <span class="text-[10px] text-gray-500 uppercase font-bold tracking-widest leading-none mb-1">Prix</span>
                    <span class="text-2xl font-black italic text-white leading-none">
                        {{ number_format($product->price, 3, '.', ' ') }} 
                        <span class="text-[10px] text-gold non-italic font-bold">DT</span>
                    </span>
                </div>
                
                <button class="bg-white/5 border border-white/10 text-white w-12 h-12 rounded-2xl flex items-center justify-center hover:bg-gold hover:text-black hover:rotate-12 transition-all duration-300 shadow-lg">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
        </div>

        <div class="absolute inset-0 pointer-events-none overflow-hidden rounded-[40px]">
            <div class="absolute -inset-full h-full w-1/2 z-5 block transform -skew-x-12 bg-gradient-to-r from-transparent via-white/5 to-transparent opacity-40 group-hover:animate-[shine_1s_ease-in-out]"></div>
        </div>
    </div>
</div>