@extends('layouts.admin')

@section('content')
{{-- Conteneur principal avec isolation du mode sombre --}}
<div class="dark-mode-force-wrapper min-h-screen bg-[#0b0c10] text-gray-200 p-4 md:p-8">
    <style>
        /* 1. FORCE LE NOIR SUR LE LAYOUT PARENT (C'est souvent ici que ça bloque) */
        body, 
        .main-panel, 
        .content-wrapper, 
        main { 
            background-color: #0b0c10 !important; 
        }

        /* 2. OPTIMISATION DU GLASSMORPHISM */
        .glass-card-premium {
            background: rgba(17, 18, 23, 0.9) !important; /* Augmentation de l'opacité pour bloquer le fond */
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(157, 80, 187, 0.15);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8);
        }
        
        /* 3. EFFETS NÉONS */
        .text-primary-neon {
            color: #9d50bb !important;
            text-shadow: 0 0 12px rgba(157, 80, 187, 0.5);
        }

        .sidebar-active-gradient {
            background: linear-gradient(135deg, #9d50bb 0%, #6e48aa 100%) !important;
        }

        .force-white { color: #ffffff !important; }
        
        /* 4. FIX POUR LE SELECT (IMPORTANT) */
        /* Pour éviter que le menu déroulant devienne blanc sur certains navigateurs */
        select option {
            background-color: #1a1b1e !important;
            color: white !important;
        }

        .neon-border-focus:focus {
            border-color: #9d50bb !important;
            box-shadow: 0 0 15px rgba(157, 80, 187, 0.2) !important;
        }

        .animate-spin-slow { animation: spin 4s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>

    <div class="max-w-7xl mx-auto space-y-8">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="relative">
                <h2 class="text-5xl font-black uppercase italic tracking-tighter force-white leading-none">
                    Détails Commande <span class="text-primary-neon">#{{ $order->id }}</span>
                </h2>
                <div class="flex items-center mt-3 ml-1">
                    <span class="w-8 h-[2px] bg-primary-neon/50 mr-3"></span>
                    <p class="text-[10px] uppercase tracking-[0.4em] text-gray-500 font-bold">Flux de transaction sécurisé</p>
                </div>
            </div>
            
            <a href="{{ route('admin.orders.index') }}" 
               class="group flex items-center px-8 py-4 bg-white/5 border border-white/10 rounded-[20px] hover:border-primary-neon/50 transition-all duration-500 shadow-xl">
                <i class="fas fa-arrow-left mr-3 text-primary-neon group-hover:-translate-x-2 transition-transform"></i>
                <span class="text-[10px] uppercase font-black text-gray-400 group-hover:text-white tracking-widest">Retour au flux</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Colonne Gauche --}}
            <div class="space-y-6">
                {{-- Carte Client --}}
                <div class="glass-card-premium p-8 rounded-[40px] relative overflow-hidden group border-l-4 border-primary-neon">
                    <div class="absolute -top-10 -right-10 opacity-[0.03] group-hover:opacity-[0.07] transition-opacity">
                        <i class="fas fa-user-circle text-[200px] text-white"></i>
                    </div>
                    
                    <h3 class="text-primary-neon font-black uppercase text-[10px] tracking-[0.3em] mb-8">Customer Profile</h3>
                    
                    <div class="flex items-center space-x-5 mb-8">
                        <div class="w-16 h-16 rounded-3xl sidebar-active-gradient flex items-center justify-center text-white text-2xl font-black shadow-[0_10px_20px_rgba(157,80,187,0.3)]">
                            {{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-black text-2xl force-white italic tracking-tighter leading-none">{{ $order->user->name ?? 'Client Externe' }}</p>
                            <p class="text-gray-500 text-xs mt-2 font-medium">{{ $order->user->email ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4 pt-6 border-t border-white/5">
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-black uppercase text-gray-600 tracking-widest">Contact GSM</span>
                            <span class="text-sm font-bold force-white">{{ $order->user->phone ?? '23 526 798' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-black uppercase text-gray-600 tracking-widest">Session log</span>
                            <span class="text-sm font-bold text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Carte Livraison --}}
                <div class="glass-card-premium p-8 rounded-[40px]">
                    <h3 class="text-primary-neon font-black uppercase text-[10px] tracking-[0.3em] mb-4">Shipping Area</h3>
                    <div class="flex items-start space-x-3 bg-white/5 p-4 rounded-2xl border border-white/5">
                        <i class="fas fa-map-marker-alt text-primary-neon mt-1"></i>
                        <p class="text-sm text-gray-300 font-medium italic">{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            {{-- Colonne Droite --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="glass-card-premium rounded-[45px] overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-white/[0.03] border-b border-white/5">
                                <th class="p-8 text-[10px] font-black uppercase tracking-[0.4em] text-gray-500">Designation</th>
                                <th class="p-8 text-[10px] font-black uppercase tracking-[0.4em] text-gray-500 text-center">Quantité</th>
                                <th class="p-8 text-[10px] font-black uppercase tracking-[0.4em] text-gray-500 text-right">Sous-Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($order->items as $item)
                            <tr class="group hover:bg-white/[0.01] transition-all">
                                <td class="p-8 flex items-center space-x-6">
                                    <div class="w-20 h-20 bg-black/40 rounded-[25px] flex items-center justify-center border border-white/10 p-2 overflow-hidden shadow-inner">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-cover rounded-xl">
                                        @else
                                            <i class="fas fa-box text-gray-800 text-2xl"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-black text-white uppercase italic tracking-tight group-hover:text-primary-neon transition-colors">{{ $item->product->name ?? 'Article' }}</p>
                                        <p class="text-[9px] text-gray-600 font-black mt-1 uppercase italic">Unit: {{ number_format($item->price_at_purchase, 3) }} DT</p>
                                    </div>
                                </td>
                                <td class="p-8 text-center">
                                    <span class="bg-white/5 border border-white/5 px-5 py-2 rounded-2xl force-white font-black italic text-lg shadow-xl">x{{ $item->quantity }}</span>
                                </td>
                                <td class="p-8 text-right">
                                    <p class="font-black text-2xl force-white italic tracking-tighter">{{ number_format($item->price_at_purchase * $item->quantity, 3) }} <span class="text-[10px] text-primary-neon">DT</span></p>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-primary-neon/5">
                            <tr class="border-t border-primary-neon/20">
                                <td colspan="2" class="p-10 text-right">
                                    <span class="text-[12px] font-black uppercase tracking-[0.5em] text-gray-500">Total net à payer</span>
                                </td>
                                <td class="p-10 text-right">
                                    <span class="text-5xl font-black text-primary-neon italic tracking-tighter shadow-neon">
                                        {{ number_format($order->total_amount, 3) }} <span class="text-sm">DT</span>
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Status Manager --}}
                <div class="glass-card-premium p-8 rounded-[40px] border border-white/5">
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="flex flex-col lg:flex-row items-center justify-between gap-8">
                        @csrf @method('PUT')
                        <div class="flex items-center space-x-5">
                            <div class="w-16 h-16 bg-primary-neon/10 rounded-[25px] flex items-center justify-center border border-primary-neon/20">
                                <i class="fas fa-sync-alt text-primary-neon text-xl animate-spin-slow"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-500 mb-1">Status Manager</p>
                                <p class="force-white font-black text-lg italic uppercase">{{ $order->status }} <span class="inline-block w-2 h-2 rounded-full bg-primary-neon ml-2 animate-pulse"></span></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center w-full lg:w-auto gap-4">
                            <div class="relative flex-1 lg:w-72">
                                <select name="status" class="w-full bg-black/50 border border-white/10 rounded-2xl p-5 text-[10px] font-black uppercase tracking-[0.2em] force-white focus:ring-2 ring-primary-neon outline-none appearance-none transition-all">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-primary-neon pointer-events-none"></i>
                            </div>
                            <button type="submit" class="sidebar-active-gradient force-white font-black px-10 py-5 rounded-[22px] text-[11px] uppercase tracking-widest hover:scale-[1.03] active:scale-95 transition-all shadow-[0_15px_30px_rgba(157,80,187,0.3)]">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection