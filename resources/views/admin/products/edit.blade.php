@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <a href="{{ route('admin.products.index') }}" class="text-gold hover:text-white transition-colors text-xs font-black uppercase tracking-[0.2em] flex items-center mb-4">
        <i class="fa-solid fa-arrow-left mr-2"></i> Retour à la collection
    </a>
    <h2 class="text-5xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white">
        Modifier <span class="text-gold">l'Article</span>
    </h2>
    <p class="text-gray-500 mt-2 font-medium tracking-wide italic">Mise à jour de : {{ $product->name }}</p>
</div>

<div class="max-w-5xl">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')
        
        <div class="bg-white dark:bg-darkCard rounded-[50px] p-10 border border-gray-200 dark:border-white/5 shadow-2xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Désignation --}}
                <div class="space-y-2">
                    <label class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-black px-2">Désignation</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full bg-gray-50 dark:bg-white/5 border-none rounded-2xl p-4 text-gray-900 dark:text-white focus:ring-2 focus:ring-gold outline-none italic font-bold transition-all">
                </div>

                {{-- Catégorie --}}
                <div class="space-y-2">
                    <label class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-black px-2">Catégorie</label>
                    <select name="category_id" required
                        class="w-full bg-gray-50 dark:bg-white/5 border-none rounded-2xl p-4 text-gray-900 dark:text-white focus:ring-2 focus:ring-gold outline-none italic font-bold appearance-none transition-all">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Prix de Base --}}
                <div class="space-y-2">
                    <label class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-black px-2">Prix de base (TND)</label>
                    <input type="number" step="0.001" name="price" id="base_price" value="{{ old('price', $product->price) }}" required
                        class="w-full bg-gray-50 dark:bg-white/5 border-none rounded-2xl p-4 text-gray-900 dark:text-white focus:ring-2 focus:ring-gold outline-none italic font-bold transition-all">
                </div>

                {{-- REMISE (MAUVE) --}}
                <div class="space-y-2">
                    <label class="text-[10px] uppercase tracking-[0.3em] text-fuchsia-500 font-black px-2">Remise (%)</label>
                    <div class="relative">
                        <input type="number" name="discount" id="discount_input" value="{{ old('discount', $product->discount) }}" min="0" max="100"
                            class="w-full bg-fuchsia-500/5 dark:bg-fuchsia-500/10 border border-fuchsia-500/20 rounded-2xl p-4 text-fuchsia-600 dark:text-fuchsia-400 focus:ring-2 focus:ring-fuchsia-500 outline-none italic font-bold transition-all"
                            placeholder="0">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-fuchsia-500 font-black">%</span>
                    </div>
                </div>

                {{-- Stock Global --}}
                <div class="space-y-2">
                    <label class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-black px-2">Stock Global</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                        class="w-full bg-gray-50 dark:bg-white/5 border-none rounded-2xl p-4 text-gray-900 dark:text-white focus:ring-2 focus:ring-gold outline-none italic font-bold transition-all">
                </div>

                {{-- APERÇU PRIX FINAL (VERT) --}}
                <div class="space-y-2">
                    <label class="text-[10px] uppercase tracking-[0.3em] text-green-500 font-black px-2">Prix après remise</label>
                    <div id="final_price_preview" class="w-full bg-green-500/5 rounded-2xl p-4 text-green-600 dark:text-green-400 font-black italic border border-green-500/20 flex items-center h-[56px]">
                        {{ number_format($product->final_price, 3, '.', ' ') }} TND
                    </div>
                </div>
            </div>

            <div class="mt-8 space-y-2">
                <label class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-black px-2">Description</label>
                <textarea name="description" rows="3"
                    class="w-full bg-gray-50 dark:bg-white/5 border-none rounded-3xl p-6 text-gray-900 dark:text-white focus:ring-2 focus:ring-gold outline-none italic font-medium transition-all">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        {{-- Section Variantes --}}
        <div class="bg-white dark:bg-darkCard rounded-[50px] p-10 border border-gray-200 dark:border-white/5 shadow-2xl">
            <div class="flex justify-between items-center mb-8">
                <label class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-black px-2">Variantes de Tailles</label>
                <button type="button" onclick="addVariant()" class="text-gold border border-gold/20 font-black py-2 px-6 rounded-xl uppercase tracking-widest text-[10px] hover:bg-gold hover:text-black transition-all">
                    + Ajouter
                </button>
            </div>

            <div id="variants-container" class="space-y-4">
                @foreach($product->variants as $index => $variant)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-6 bg-gray-50 dark:bg-white/5 rounded-[30px] items-end border border-gold/10">
                    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                    <div>
                        <label class="text-[8px] uppercase tracking-widest text-gray-500 mb-2 font-black block">Taille</label>
                        <input type="text" name="variants[{{ $index }}][size]" value="{{ $variant->size }}" class="w-full bg-white dark:bg-darkBg border-none rounded-xl p-3 text-sm dark:text-white outline-none focus:ring-1 focus:ring-gold italic">
                    </div>
                    <div>
                        <label class="text-[8px] uppercase tracking-widest text-gray-500 mb-2 font-black block">Longueur</label>
                        <input type="text" name="variants[{{ $index }}][length]" value="{{ $variant->length }}" class="w-full bg-white dark:bg-darkBg border-none rounded-xl p-3 text-sm dark:text-white outline-none focus:ring-1 focus:ring-gold italic">
                    </div>
                    <div>
                        <label class="text-[8px] uppercase tracking-widest text-gray-500 mb-2 font-black block">Stock</label>
                        <input type="number" name="variants[{{ $index }}][stock]" value="{{ $variant->stock }}" class="w-full bg-white dark:bg-darkBg border-none rounded-xl p-3 text-sm dark:text-white outline-none focus:ring-1 focus:ring-gold italic">
                    </div>
                    <div class="flex justify-end">
                        <button type="button" class="text-red-500 p-2" onclick="this.closest('.grid').remove()">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Image --}}
        <div class="bg-white dark:bg-darkCard rounded-[50px] p-10 border border-gray-200 dark:border-white/5 shadow-2xl">
            <label class="text-[10px] uppercase tracking-[0.3em] text-gray-400 font-black px-2 block mb-4">Image actuelle</label>
            <div class="relative group">
                <input type="file" name="image" id="image-input" class="hidden" accept="image/*">
                <label for="image-input" class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-gray-200 dark:border-white/10 rounded-[40px] cursor-pointer hover:bg-gold/5 transition-all overflow-hidden">
                    <img id="image-preview" src="{{ $product->image ? Storage::url($product->image) : '#' }}" 
                         class="{{ $product->image ? '' : 'hidden' }} w-full h-full object-contain p-4">
                    <div id="upload-placeholder" class="{{ $product->image ? 'hidden' : '' }} flex flex-col items-center">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-300 mb-4"></i>
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Modifier la photo</p>
                    </div>
                </label>
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-gold hover:bg-yellow-600 text-black font-black py-5 px-16 rounded-2xl uppercase tracking-[0.3em] text-xs transition-all shadow-xl shadow-gold/20 transform hover:-translate-y-1">
                Mettre à jour m3alem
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
            document.getElementById('upload-placeholder').classList.add('hidden');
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
    let variantIndex = {{ $product->variants->count() }};
    function addVariant() {
        const container = document.getElementById('variants-container');
        const html = `
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-6 bg-gray-50 dark:bg-white/5 rounded-[30px] items-end border border-transparent hover:border-gold/20 transition-all">
                <input type="text" name="variants[${variantIndex}][size]" placeholder="Taille" class="w-full bg-white dark:bg-darkBg border-none rounded-xl p-3 text-sm dark:text-white outline-none focus:ring-1 focus:ring-gold italic">
                <input type="text" name="variants[${variantIndex}][length]" placeholder="Longueur" class="w-full bg-white dark:bg-darkBg border-none rounded-xl p-3 text-sm dark:text-white outline-none focus:ring-1 focus:ring-gold italic">
                <input type="number" name="variants[${variantIndex}][stock]" value="0" class="w-full bg-white dark:bg-darkBg border-none rounded-xl p-3 text-sm dark:text-white outline-none focus:ring-1 focus:ring-gold italic">
                <div class="flex justify-end">
                    <button type="button" class="text-gray-400 hover:text-red-500 p-2" onclick="this.closest('.grid').remove()">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        variantIndex++;
    }
</script>
@endsection