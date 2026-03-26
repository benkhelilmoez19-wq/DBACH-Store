@extends('layouts.admin')

@section('content')
<div class="space-y-12">
    {{-- EN-TÊTE : Design Minimaliste & Impactant --}}
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 border-b border-white/5 pb-10">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                <span class="h-1 w-12 bg-primary rounded-full"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.5em] text-primary/60">Gestion de Stock</span>
            </div>
            <h2 class="text-6xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white leading-none">
                stock <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-purple-400">Inventory</span>
            </h2>
        </div>
        
        <div class="flex items-center space-x-4">
            <div class="text-right hidden sm:block mr-4 border-r border-white/10 pr-6">
                <p class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Total Articles</p>
                <p class="text-2xl font-black text-white italic">{{ $products->count() }}</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="group relative px-8 py-4 bg-primary text-black font-black rounded-2xl uppercase tracking-widest text-[11px] transition-all hover:scale-105 active:scale-95 shadow-xl shadow-primary/20 overflow-hidden">
                <span class="relative z-10 flex items-center">
                    <i class="fa-solid fa-plus-circle mr-2 text-lg"></i> Ajouter un article
                </span>
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity"></div>
            </a>
        </div>
    </div>

    {{-- BARRE DE FILTRES RAPIDES --}}
    @if(request('search'))
    <div class="flex items-center space-x-4 bg-primary/5 p-4 rounded-2xl border border-primary/10">
        <i class="fa-solid fa-search text-primary"></i>
        <p class="text-xs font-bold uppercase tracking-widest text-primary/80">
            Résultats pour : <span class="italic text-white">"{{ request('search') }}"</span>
        </p>
        <a href="{{ route('admin.products.index') }}" class="text-[10px] font-black text-gray-500 hover:text-white uppercase underline decoration-primary underline-offset-4">Annuler</a>
    </div>
    @endif

    {{-- GRILLE DE PRODUITS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-10">
        @forelse($products as $product)
        <div class="product-card group relative bg-gray-900/40 border border-white/5 rounded-[45px] overflow-hidden transition-all duration-500 hover:border-primary/30">
            
            {{-- ZONE IMAGE : Effet de profondeur --}}
            <div class="relative h-72 overflow-hidden m-3 rounded-[35px] bg-darkBg">
                
                {{-- BADGE REMISE FLASHY --}}
                @if($product->discount > 0)
                <div class="absolute top-4 right-4 z-30 animate-bounce">
                    <span class="bg-gradient-to-r from-fuchsia-600 to-purple-600 text-white text-[10px] font-black px-4 py-2 rounded-full shadow-[0_0_20px_rgba(217,70,239,0.4)] uppercase tracking-tighter">
                        -{{ $product->discount }}%
                    </span>
                </div>
                @endif

                {{-- Status Stock --}}
                <div class="absolute top-4 left-4 z-20">
                    <span class="flex items-center space-x-2 px-3 py-1.5 bg-black/80 backdrop-blur-xl border border-white/10 rounded-full">
                        <span class="h-1.5 w-1.5 rounded-full {{ $product->stock > 5 ? 'bg-green-500 shadow-[0_0_8px_#22c55e]' : 'bg-red-500 shadow-[0_0_8px_#ef4444]' }}"></span>
                        <span class="text-[9px] font-black text-white uppercase tracking-tighter">{{ $product->stock }} en stock</span>
                    </span>
                </div>

                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 group-hover:rotate-2" alt="{{ $product->name }}">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-white/5">
                        <i class="fa-solid fa-shirt text-6xl text-white/5"></i>
                    </div>
                @endif
                
                {{-- OVERLAY D'ACTIONS --}}
                <div class="absolute inset-0 bg-primary/10 opacity-0 group-hover:opacity-100 transition-all duration-500 backdrop-blur-[2px] flex items-center justify-center gap-4">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="action-btn bg-white text-black hover:bg-primary hover:text-white">
                        <i class="fa-solid fa-pen-nib"></i>
                    </a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Supprimer ce chef-d\'œuvre m3alem ?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="action-btn bg-red-500/20 text-red-500 hover:bg-red-500 hover:text-white border border-red-500/20">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- DÉTAILS --}}
            <div class="p-8 pt-4">
                <div class="flex justify-between items-center mb-3">
                    <span class="px-2 py-0.5 bg-white/5 border border-white/10 rounded text-[8px] font-black text-gray-500 uppercase tracking-widest">
                        {{ $product->category->name ?? 'Default' }}
                    </span>
                    <span class="text-[10px] font-mono text-primary/40 font-bold tracking-tighter italic">ID:{{ $product->id }}</span>
                </div>
                
                <h3 class="text-xl font-black uppercase italic tracking-tighter text-white mb-4 group-hover:translate-x-2 transition-transform duration-500 truncate">
                    {{ $product->name }}
                </h3>

                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-[9px] font-black text-gray-600 uppercase tracking-[0.2em] mb-1">Prix Catalogue</p>
                        
                        @if($product->discount > 0)
                            <div class="flex flex-col">
                                {{-- Ancien Prix Barré --}}
                                <span class="text-xs font-bold text-gray-500 line-through opacity-50">
                                    {{ number_format($product->price, 3, ',', ' ') }}
                                </span>
                                {{-- Nouveau Prix --}}
                                <p class="text-2xl font-black text-white tracking-tighter">
                                    {{ number_format($product->final_price, 3, ',', ' ') }} <span class="text-primary text-xs ml-1">TND</span>
                                </p>
                            </div>
                        @else
                            <p class="text-2xl font-black text-white tracking-tighter">
                                {{ number_format($product->price, 3, ',', ' ') }} <span class="text-primary text-xs ml-1">TND</span>
                            </p>
                        @endif
                    </div>
                    
                    {{-- Tailles --}}
                    <div class="flex -space-x-2">
                        @php $variantCount = $product->variants->count(); @endphp
                        @if($variantCount > 0)
                            @foreach($product->variants->take(3) as $v)
                                <div class="w-8 h-8 rounded-full border-2 border-darkCard bg-gray-800 flex items-center justify-center text-[8px] font-black uppercase text-primary">
                                    {{ $v->size }}
                                </div>
                            @endforeach
                            @if($variantCount > 3)
                                <div class="w-8 h-8 rounded-full border-2 border-darkCard bg-primary text-black flex items-center justify-center text-[8px] font-black">
                                    +{{ $variantCount - 3 }}
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-40 flex flex-col items-center justify-center bg-gray-900/20 border-2 border-dashed border-white/5 rounded-[60px]">
             <div class="relative mb-8">
                <div class="absolute inset-0 bg-primary blur-3xl opacity-10 animate-pulse"></div>
                <i class="fa-solid fa-ghost text-8xl text-white/10 relative z-10"></i>
             </div>
             <p class="text-gray-500 font-black uppercase tracking-[0.6em] text-sm italic">Inventaire Vide m3alem</p>
             <a href="{{ route('admin.products.create') }}" class="mt-8 text-primary font-black uppercase tracking-widest text-[10px] border-b-2 border-primary pb-1 hover:text-white hover:border-white transition-all">Commencer la collection</a>
        </div>
        @endforelse
    </div>
</div>

<style>
    .action-btn {
        width: 55px; height: 55px;
        border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .action-btn:hover { transform: scale(1.1) rotate(5deg); }

    .product-card { box-shadow: 0 20px 40px -15px rgba(0,0,0,0.5); }
    .product-card:hover { box-shadow: 0 30px 60px -20px rgba(168, 85, 247, 0.15); }
</style>
@endsection