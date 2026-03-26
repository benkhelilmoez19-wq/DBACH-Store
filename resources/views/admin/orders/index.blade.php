@extends('layouts.admin')

@section('content')
<style>
    /* Panneau Glassmorphism Adaptatif */
    .glass-panel {
        background: rgba(255, 255, 255, 0.7); /* Clair */
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    /* Version Sombre forcée ou via classe .dark */
    .dark .glass-panel {
        background: rgba(17, 18, 23, 0.6);
        border: 1px solid rgba(157, 80, 187, 0.1);
    }
    
    .text-primary-neon {
        color: #9d50bb;
        text-shadow: 0 0 15px rgba(157, 80, 187, 0.3);
    }

    .sidebar-active-gradient {
        background: linear-gradient(135deg, #9d50bb 0%, #6e48aa 100%);
    }

    @keyframes pulse-violet {
        0% { box-shadow: 0 0 0 0 rgba(157, 80, 187, 0.4); }
        70% { box-shadow: 0 0 0 12px rgba(157, 80, 187, 0); }
        100% { box-shadow: 0 0 0 0 rgba(157, 80, 187, 0); }
    }
    
    .hover-pulse-violet:hover {
        animation: pulse-violet 1.5s infinite;
    }

    .custom-scrollbar::-webkit-scrollbar { height: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #9d50bb;
        border-radius: 10px;
    }
</style>

<div class="space-y-10">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div>
            <h2 class="text-5xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white leading-none">
                Flux des <span class="text-primary-neon">Commandes</span>
            </h2>
            <div class="flex items-center mt-4 space-x-3">
                <div class="w-12 h-[3px] sidebar-active-gradient rounded-full"></div>
                <p class="text-[10px] uppercase tracking-[0.5em] text-gray-500 dark:text-gray-400 font-bold">Gestion des transactions prioritaires</p>
            </div>
        </div>
        
        <div class="flex space-x-4 w-full md:w-auto">
            {{-- Stat Total --}}
            <div class="flex-1 md:flex-none px-10 py-5 glass-panel rounded-[2rem] text-center border-b-2 border-primary-neon/30 shadow-xl">
                <p class="text-[9px] uppercase text-gray-400 dark:text-gray-500 font-black mb-1 tracking-widest">Total</p>
                <p class="text-3xl font-black text-gray-900 dark:text-white italic">
                    {{ $orders instanceof \Illuminate\Pagination\LengthAwarePaginator ? $orders->total() : $orders->count() }}
                </p>
            </div>
            {{-- Stat En cours --}}
            <div class="flex-1 md:flex-none px-10 py-5 sidebar-active-gradient rounded-[2rem] text-center shadow-lg shadow-purple-900/20">
                <p class="text-[9px] uppercase text-white/70 font-black mb-1 tracking-widest">En cours</p>
                <p class="text-3xl font-black text-white italic">
                    {{ $orders->where('status', 'pending')->count() }}
                </p>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-2xl border border-gray-100 dark:border-white/5">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-white/[0.02] border-b border-gray-100 dark:border-white/5">
                        <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 dark:text-gray-500">Référence</th>
                        <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 dark:text-gray-500">Identité Client</th>
                        <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 dark:text-gray-500 text-center">Volume</th>
                        <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 dark:text-gray-500">État</th>
                        <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 dark:text-gray-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                    @forelse($orders as $order)
                    <tr class="group hover:bg-gray-50/50 dark:hover:bg-white/[0.03] transition-all duration-500">
                        <td class="p-8">
                            <span class="font-mono text-sm text-gray-400 dark:text-gray-500 group-hover:text-primary-neon transition-colors">#ORD-{{ $order->id }}</span>
                        </td>
                        <td class="p-8">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-2xl sidebar-active-gradient flex items-center justify-center text-white font-black text-lg shadow-lg">
                                    {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800 dark:text-gray-200 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">{{ $order->user->name ?? 'Anonyme' }}</span>
                                    <span class="text-[10px] text-gray-500 font-medium tracking-wide mt-1 italic">
                                        {{ $order->created_at ? $order->created_at->format('d M Y à H:i') : '---' }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="p-8 text-center">
                            <div class="flex flex-col">
                                <span class="font-black text-2xl text-gray-900 dark:text-white italic tracking-tighter">
                                    {{ number_format($order->total_amount, 3, '.', ' ') }}
                                </span>
                                <span class="text-[8px] text-primary-neon uppercase font-black tracking-widest mt-1">DT</span>
                            </div>
                        </td>
                        <td class="p-8">
                            @if($order->status == 'completed' || $order->status == 'paid')
                                <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                                    <span class="text-[9px] font-black uppercase tracking-widest">Validé</span>
                                </div>
                            @elseif($order->status == 'pending')
                                <div class="inline-flex items-center px-4 py-2 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-primary-neon">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-primary-neon mr-2"></span>
                                    <span class="text-[9px] font-black uppercase tracking-widest">Attente</span>
                                </div>
                            @endif
                        </td>
                        <td class="p-8 text-right">
                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                               class="inline-flex w-12 h-12 rounded-2xl bg-gray-100 dark:bg-transparent dark:glass-panel items-center justify-center text-gray-600 dark:text-white hover:sidebar-active-gradient hover:text-white transition-all duration-500 hover-pulse-violet border border-gray-200 dark:border-white/5 shadow-sm">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-32 text-center text-gray-300 dark:text-gray-600 uppercase font-black tracking-[0.5em] opacity-30">
                            <i class="fa-solid fa-folder-open text-6xl mb-4 block text-primary-neon"></i>
                            Aucun flux détecté
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection