@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-4xl font-black uppercase italic tracking-tighter dark:text-white text-gray-900">
                Avis <span class="text-primary text-shadow-glow">Clients</span>
            </h2>
            <p class="text-[10px] uppercase tracking-[0.5em] text-gray-500 font-bold mt-2">Modération et retours d'expérience</p>
        </div>
        
        <div class="px-6 py-3 bg-white dark:bg-darkCard rounded-2xl border border-gray-100 dark:border-white/5 shadow-sm">
            <p class="text-[9px] uppercase text-gray-500 font-black mb-1 text-center">Total Avis</p>
            <p class="text-xl font-black text-primary text-center">{{ $reviews->total() }}</p>
        </div>
    </div>

    {{-- Liste des Avis --}}
    <div class="bg-white dark:bg-darkCard rounded-[32px] border border-gray-100 dark:border-white/5 overflow-hidden shadow-xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 dark:bg-white/[0.02] border-b border-gray-100 dark:border-white/5">
                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-primary">Utilisateur</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-primary">Note</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-primary">Commentaire</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-primary">Produit</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-primary text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-white/5 text-sm">
                @forelse($reviews as $review)
                <tr class="group hover:bg-primary/[0.02] transition-all duration-300">
                    <td class="p-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-black">
                                {{ strtoupper(substr($review->user->name ?? '?', 0, 1)) }}
                            </div>
                            <span class="font-bold text-gray-900 dark:text-gray-100">{{ $review->user->name ?? 'Anonyme' }}</span>
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="flex text-primary text-[10px] space-x-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star shadow-primary"></i>
                            @endfor
                        </div>
                    </td>
                    <td class="p-6">
                        <p class="text-gray-500 dark:text-gray-400 italic leading-relaxed">
                            "{{ $review->comment }}"
                        </p>
                    </td>
                    <td class="p-6">
                        <span class="text-[10px] font-black uppercase px-3 py-1 bg-gray-100 dark:bg-white/5 rounded-full text-gray-400">
                            {{ $review->product->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="p-6 text-right">
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cet avis ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-xl bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-lg hover:shadow-red-500/20">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center space-y-4 opacity-20">
                            <i class="fa-solid fa-comments text-6xl text-primary"></i>
                            <p class="text-xs font-black uppercase tracking-[0.5em]">Aucun avis m3alem</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
</div>

<style>
    .text-shadow-glow { text-shadow: 0 0 15px rgba(0, 245, 255, 0.4); }
</style>
@endsection