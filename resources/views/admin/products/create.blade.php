@extends('layouts.admin')

@section('content')
<style>
    /* Correction et Style du Select (Combo Box) */
    select option {
        background-color: #0f111a !important; 
        color: white !important;
        padding: 15px;
    }
    
    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .neon-border:focus {
        border-color: #A855F7 !important;
        box-shadow: 0 0 15px rgba(168, 85, 247, 0.2);
    }

    .neon-border-promo:focus {
        border-color: #D946EF !important;
        box-shadow: 0 0 15px rgba(217, 70, 239, 0.2);
    }
</style>

<div class="mb-12">
    <a href="{{ route('admin.products.index') }}" class="group text-primary hover:text-white transition-all text-xs font-black uppercase tracking-[0.2em] flex items-center mb-4">
        <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Retour au stock
    </a>
    <h2 class="text-6xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white leading-none">
        Nouvel <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-purple-400">Article</span>
    </h2>
    <p class="text-gray-500 mt-4 font-medium tracking-wide italic">Propulsez votre catalogue avec de nouvelles pièces exclusives.</p>
</div>

<div class="max-w-6xl">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf
        
        {{-- SECTION 1 : INFOS GÉNÉRALES --}}
        <div class="glass-card rounded-[45px] p-10 shadow-2xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                {{-- Désignation --}}
                <div class="space-y-3">
                    <label class="text-[10px] uppercase tracking-[0.4em] text-primary font-black px-2">Désignation</label>
                    <input type="text" name="name" placeholder="Ex: Veste Cuir Noir Vintage" required
                        class="w-full bg-white/5 border border-white/10 rounded-2xl p-5 text-white focus:ring-0 neon-border outline-none italic font-bold transition-all placeholder:text-white/10">
                </div>

                {{-- Catégorie --}}
                <div class="space-y-3">
                    <label class="text-[10px] uppercase tracking-[0.4em] text-primary font-black px-2">Catégorie</label>
                    <div class="relative">
                        <select name="category_id" required
                            class="w-full bg-white/5 border border-white/10 rounded-2xl p-5 text-white focus:ring-0 neon-border outline-none italic font-bold appearance-none cursor-pointer transition-all">
                            <option value="" disabled selected class="text-gray-500">Sélectionner le style</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-primary pointer-events-none"></i>
                    </div>
                </div>

                {{-- Prix de vente --}}
                <div class="space-y-3">
                    <label class="text-[10px] uppercase tracking-[0.4em] text-primary font-black px-2">Prix de base (TND)</label>
                    <div class="relative">
                        <input type="number" step="0.001" name="price" id="base_price" placeholder="0.000" required
                            class="w-full bg-white/5 border border-white/10 rounded-2xl p-5 text-white focus:ring-0 neon-border outline-none italic font-bold transition-all">
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-500 uppercase">TND</span>
                    </div>
                </div>

                {{-- Remise (Fuchsia) --}}
                <div class="space-y-3">
                    <label class="text-[10px] uppercase tracking-[0.4em] text-fuchsia-500 font-black px-2">Remise Spéciale (%)</label>
                    <div class="relative">
                        <input type="number" name="discount" id="discount_input" placeholder="0" min="0" max="100"
                            class="w-full bg-fuchsia-500/5 border border-fuchsia-500/20 rounded-2xl p-5 text-fuchsia-400 focus:ring-0 neon-border-promo outline-none italic font-bold transition-all placeholder:text-fuchsia-900">
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 text-fuchsia-500 font-black">%</span>
                    </div>
                </div>

                {{-- Stock Global --}}
                <div class="space-y-3">
                    <label class="text-[10px] uppercase tracking-[0.4em] text-primary font-black px-2">Stock Global</label>
                    <input type="number" name="stock" placeholder="Quantité totale" required
                        class="w-full bg-white/5 border border-white/10 rounded-2xl p-5 text-white focus:ring-0 neon-border outline-none italic font-bold transition-all">
                </div>

                {{-- Aperçu Prix Final (Vert) --}}
                <div class="space-y-3">
                    <label class="text-[10px] uppercase tracking-[0.4em] text-green-500 font-black px-2">Prix après remise (Aperçu)</label>
                    <div id="final_price_preview" class="w-full bg-green-500/5 border border-green-500/20 rounded-2xl p-5 text-green-400 font-black italic flex items-center h-[66px]">
                        0.000 TND
                    </div>
                </div>
            </div>

            <div class="mt-10 space-y-3">
                <label class="text-[10px] uppercase tracking-[0.4em] text-primary font-black px-2">Description Produit</label>
                <textarea name="description" rows="4" placeholder="Matière, coupe, détails techniques..."
                    class="w-full bg-white/5 border border-white/10 rounded-[30px] p-6 text-white focus:ring-0 neon-border outline-none italic font-medium transition-all placeholder:text-white/10"></textarea>
            </div>
        </div>

        {{-- SECTION 2 : VARIANTES --}}
        <div class="glass-card rounded-[45px] p-10 shadow-2xl">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h3 class="text-xl font-black uppercase italic text-white tracking-tight">Configuration des <span class="text-primary">Tailles</span></h3>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-1">Gérez la disponibilité par variante.</p>
                </div>
                <button type="button" onclick="addVariant()" class="bg-primary hover:bg-primaryHover text-white font-black py-3 px-8 rounded-xl uppercase tracking-widest text-[10px] transition-all shadow-lg shadow-primary/20">
                    <i class="fa-solid fa-plus mr-2"></i> Ajouter une taille
                </button>
            </div>

            <div id="variants-container" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 p-8 bg-white/5 rounded-[35px] items-end border border-white/5 hover:border-primary/30 transition-all group">
                    <div>
                        <label class="block text-[9px] uppercase tracking-widest text-gray-500 mb-3 font-black">Taille (S, M, 42...)</label>
                        <input type="text" name="variants[0][size]" placeholder="Ex: L" class="w-full bg-darkCard border border-white/10 rounded-xl p-4 text-white outline-none focus:border-primary italic font-bold">
                    </div>
                    <div>
                        <label class="block text-[9px] uppercase tracking-widest text-gray-500 mb-3 font-black">Longueur (Jeans)</label>
                        <input type="text" name="variants[0][length]" placeholder="L32" class="w-full bg-darkCard border border-white/10 rounded-xl p-4 text-white outline-none focus:border-primary italic font-bold">
                    </div>
                    <div>
                        <label class="block text-[9px] uppercase tracking-widest text-gray-500 mb-3 font-black">Stock local</label>
                        <input type="number" name="variants[0][stock]" value="0" class="w-full bg-darkCard border border-white/10 rounded-xl p-4 text-white outline-none focus:border-primary italic font-bold">
                    </div>
                    <div class="flex justify-end">
                        <button type="button" class="w-12 h-12 rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center" onclick="this.closest('.grid').remove()">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 3 : MEDIA --}}
        <div class="glass-card rounded-[45px] p-10 shadow-2xl">
            <label class="text-[10px] uppercase tracking-[0.4em] text-primary font-black px-2 block mb-6 text-center">Visuel du produit</label>
            <div class="relative group max-w-2xl mx-auto">
                <input type="file" name="image" id="image-input" required class="hidden" accept="image/*">
                <label for="image-input" class="flex flex-col items-center justify-center w-full h-80 border-2 border-dashed border-white/10 rounded-[40px] cursor-pointer hover:bg-primary/5 hover:border-primary/40 transition-all group overflow-hidden relative">
                    <div id="image-preview-container" class="flex flex-col items-center justify-center text-center p-6">
                        <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-cloud-arrow-up text-3xl text-primary"></i>
                        </div>
                        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-white mb-2">Glissez votre photo ici</p>
                        <p class="text-[9px] text-gray-500 font-bold italic">Format optimisé : WEBP ou PNG (max 2Mo)</p>
                    </div>
                    <img id="image-preview" class="hidden absolute inset-0 w-full h-full object-cover rounded-[38px]">
                </label>
            </div>
        </div>

        {{-- ACTION --}}
        <div class="flex justify-center md:justify-end pb-10">
            <button type="submit" class="group relative bg-primary hover:bg-primaryHover text-white font-black py-6 px-20 rounded-[25px] uppercase tracking-[0.3em] text-[11px] transition-all shadow-2xl shadow-primary/30 overflow-hidden">
                <span class="relative z-10 flex items-center">
                    Confirmer l'ajout m3alem <i class="fa-solid fa-check-double ml-3 text-lg group-hover:rotate-12 transition-transform"></i>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/10 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
            </button>
        </div>
    </form>
</div>

<script>
    // Preview image
    document.getElementById('image-input').onchange = evt => {
        const [file] = document.getElementById('image-input').files;
        if (file) {
            document.getElementById('image-preview').src = URL.createObjectURL(file);
            document.getElementById('image-preview').classList.remove('hidden');
            document.getElementById('image-preview-container').style.opacity = '0';
        }
    }

    // Calculateur de remise en temps réel
    const basePriceInput = document.getElementById('base_price');
    const discountInput = document.getElementById('discount_input');
    const finalPricePreview = document.getElementById('final_price_preview');

    function calculatePreview() {
        const price = parseFloat(basePriceInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        const final = price - (price * (discount / 100));
        finalPricePreview.innerText = final.toFixed(3).replace(/\B(?=(\d{3})+(?!\d))/g, " ") + " TND";
    }

    basePriceInput.addEventListener('input', calculatePreview);
    discountInput.addEventListener('input', calculatePreview);

    // Gestion des Variantes
    let variantIndex = 1;
    function addVariant() {
        const container = document.getElementById('variants-container');
        const html = `
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 p-8 bg-white/5 rounded-[35px] items-end border border-white/5 hover:border-primary/30 transition-all animate-fadeIn">
                <input type="text" name="variants[${variantIndex}][size]" placeholder="Taille" class="w-full bg-darkCard border border-white/10 rounded-xl p-4 text-white outline-none focus:border-primary italic font-bold">
                <input type="text" name="variants[${variantIndex}][length]" placeholder="Longueur" class="w-full bg-darkCard border border-white/10 rounded-xl p-4 text-white outline-none focus:border-primary italic font-bold">
                <input type="number" name="variants[${variantIndex}][stock]" value="0" class="w-full bg-darkCard border border-white/10 rounded-xl p-4 text-white outline-none focus:border-primary italic font-bold">
                <div class="flex justify-end">
                    <button type="button" class="w-12 h-12 rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center" onclick="this.closest('.grid').remove()">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        variantIndex++;
    }
</script>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    .animate-fadeIn { animation: fadeIn 0.3s ease-out forwards; }
</style>
@endsection