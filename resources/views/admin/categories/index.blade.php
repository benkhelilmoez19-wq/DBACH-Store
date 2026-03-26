@extends('layouts.admin')

@section('content')
<style>
    /* Carte Glassmorphism Adaptative */
    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    /* Version Sombre */
    .dark .glass-card {
        background: rgba(15, 17, 26, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .neon-shadow:hover {
        box-shadow: 0 0 20px rgba(168, 85, 247, 0.3);
    }

    .category-row {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .category-row:hover {
        transform: scale(1.005) translateX(5px);
    }

    /* Scrollbar pour le tableau si nécessaire */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #A855F7; border-radius: 10px; }
</style>

<div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
    <div>
        <div class="flex items-center space-x-3 mb-2">
            <span class="h-1 w-12 bg-primary rounded-full"></span>
            <span class="text-primary font-black uppercase tracking-[0.3em] text-[10px]">Inventaire Pro</span>
        </div>
        <h2 class="text-6xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white leading-none">
            Gestion <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-purple-400">Catégories</span>
        </h2>
        <p class="text-gray-500 dark:text-gray-400 mt-4 font-medium tracking-wide italic max-w-md italic">Organisez vos collections avec une structure moderne et efficace.</p>
    </div>
    
    <button onclick="toggleModal('modal-add')" class="group relative bg-primary hover:bg-primaryHover text-white font-black py-5 px-10 rounded-2xl uppercase tracking-widest text-[10px] transition-all overflow-hidden shadow-2xl shadow-primary/20">
        <span class="relative z-10 flex items-center">
            <i class="fa-solid fa-plus-circle mr-2 text-lg"></i> Créer une catégorie
        </span>
        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
    </button>
</div>

{{-- TABLEAU DE GESTION --}}
<div class="glass-card rounded-[40px] p-2 shadow-2xl overflow-hidden border border-gray-100 dark:border-white/5">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-separate border-spacing-y-2 px-4">
            <thead>
                <tr class="text-gray-400 dark:text-gray-500 text-[10px] uppercase tracking-[0.4em]">
                    <th class="px-6 py-8 font-black">Référence</th>
                    <th class="px-6 py-8 font-black">Désignation</th>
                    <th class="px-6 py-8 font-black">Statistiques</th>
                    <th class="px-6 py-8 font-black text-right">Contrôle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                @forelse($categories as $category)
                <tr class="category-row group hover:bg-gray-50 dark:hover:bg-white/5">
                    <td class="px-6 py-6">
                        <span class="font-black text-xs text-primary bg-primary/10 px-4 py-2 rounded-lg border border-primary/20">
                            #{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>
                    <td class="px-6 py-6">
                        <div class="flex flex-col">
                            <span class="font-black text-lg uppercase italic tracking-tight text-gray-900 dark:text-white group-hover:text-primary transition-colors">
                                {{ $category->name }}
                            </span>
                            <span class="text-[9px] text-gray-500 dark:text-gray-400 uppercase tracking-widest font-bold">Slug: {{ $category->slug }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full border-2 border-white dark:border-darkCard bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-[10px] font-bold text-gray-600 dark:text-white">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-500 dark:text-gray-400">
                                <strong class="text-gray-900 dark:text-white">{{ $category->products_count ?? 0 }}</strong> Produits
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-6 text-right">
                        <div class="flex justify-end space-x-3 opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <button onclick="editCategory({{ $category->id }}, '{{ $category->name }}')" class="w-12 h-12 rounded-2xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-primary hover:bg-primary hover:text-white transition-all neon-shadow flex items-center justify-center">
                                <i class="fa-solid fa-pen-nib"></i>
                            </button>

                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer définitivement cette catégorie ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-12 h-12 rounded-2xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center text-gray-500 uppercase tracking-widest text-xs font-black italic opacity-50">
                        Aucune catégorie trouvée dans la base
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL AJOUT --}}
<div id="modal-add" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 dark:bg-black/90 backdrop-blur-md p-4 transition-all">
    <div class="bg-white dark:bg-darkCard w-full max-w-lg rounded-[45px] p-12 border border-gray-100 dark:border-primary/20 shadow-2xl transform transition-all">
        <div class="mb-10 text-center">
            <h3 class="text-3xl font-black uppercase italic text-gray-900 dark:text-white mb-2">Nouvelle <span class="text-primary">Catégorie</span></h3>
            <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Créer une nouvelle section au catalogue</p>
        </div>
        
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="mb-8">
                <label class="block text-[10px] uppercase tracking-[0.3em] text-primary font-black mb-4">Désignation</label>
                <input type="text" name="name" placeholder="Ex: Accessoires..." required 
                       class="w-full bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-2xl p-5 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary outline-none italic font-bold text-lg placeholder:text-gray-300 dark:placeholder:text-white/10 transition-all">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <button type="button" onclick="toggleModal('modal-add')" class="py-5 rounded-2xl text-gray-400 dark:text-gray-500 font-black uppercase text-[10px] tracking-widest hover:bg-gray-100 dark:hover:bg-white/5 transition-all">Annuler</button>
                <button type="submit" class="bg-primary py-5 rounded-2xl text-white font-black uppercase text-[10px] tracking-widest shadow-xl shadow-primary/20 hover:scale-105 transition-transform">Confirmer</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDITION --}}
<div id="modal-edit" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 dark:bg-black/90 backdrop-blur-md p-4 transition-all">
    <div class="bg-white dark:bg-darkCard w-full max-w-lg rounded-[45px] p-12 border border-primary/20 shadow-2xl transform transition-all">
        <div class="mb-10 text-center">
            <h3 class="text-3xl font-black uppercase italic text-gray-900 dark:text-white mb-2">Modifier <span class="text-primary">Catégorie</span></h3>
            <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Édition des informations existantes</p>
        </div>
        
        <form id="form-edit" method="POST">
            @csrf @method('PUT')
            <div class="mb-8">
                <label class="block text-[10px] uppercase tracking-[0.3em] text-primary font-black mb-4">Nouveau nom de collection</label>
                <input type="text" name="name" id="edit-name" required 
                       class="w-full bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-2xl p-5 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary outline-none italic font-bold text-lg transition-all">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <button type="button" onclick="toggleModal('modal-edit')" class="py-5 rounded-2xl text-gray-400 dark:text-gray-500 font-black uppercase text-[10px] tracking-widest hover:bg-gray-100 dark:hover:bg-white/5 transition-all">Annuler</button>
                <button type="submit" class="bg-primary py-5 rounded-2xl text-white font-black uppercase text-[10px] tracking-widest shadow-xl shadow-primary/20 hover:scale-105 transition-transform">Sauvegarder</button>
            </div>
        </form>
    </div>
</div>

<script>
    /**
     * Ouvre ou ferme un modal par son ID
     */
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.style.opacity = '0';
            setTimeout(() => { modal.style.opacity = '1'; }, 10);
        } else {
            modal.classList.add('hidden');
        }
    }

    /**
     * Prépare et ouvre le modal d'édition
     */
    function editCategory(id, name) {
        // Remplir le champ avec le nom actuel
        document.getElementById('edit-name').value = name;
        // Injecter l'ID dans l'action de la route Laravel
        document.getElementById('form-edit').action = `/admin/categories/${id}`;
        // Afficher le modal
        toggleModal('modal-edit');
    }

    // Fermeture des modaux en cliquant à l'extérieur
    window.onclick = function(event) {
        if (event.target.id === 'modal-add') toggleModal('modal-add');
        if (event.target.id === 'modal-edit') toggleModal('modal-edit');
    }
</script>
@endsection