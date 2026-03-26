@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
        <div>
            <h2 class="text-5xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white">
                Tableau de <span class="text-gold">Bord</span>
            </h2>
            <p class="text-gray-500 mt-2 font-medium tracking-wide italic">
                Bienvenue m3alem <span class="text-gray-900 dark:text-white font-bold">{{ Auth::user()->name }}</span>, voici l'état actuel de **Moez Dbach**.
            </p>
        </div>
        <div class="bg-white/50 dark:bg-white/5 px-6 py-3 rounded-2xl border border-gray-200 dark:border-white/5 flex items-center space-x-4 shadow-xl backdrop-blur-md">
            <i class="fa-regular fa-calendar-check text-gold text-xl"></i>
            <div class="flex flex-col text-gray-900 dark:text-white">
                <span class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Session du</span>
                <span class="text-xs font-black uppercase tracking-widest">{{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        
        <div class="bg-white dark:bg-darkCard p-8 rounded-[40px] border border-gray-200 dark:border-white/5 hover:border-gold/30 transition-all duration-500 group relative overflow-hidden shadow-sm">
            <div class="absolute -right-4 -top-4 text-gold/10 text-8xl group-hover:text-gold/20 transition-all transform group-hover:rotate-12">
                <i class="fa-solid fa-coins"></i>
            </div>
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.3em] mb-4">Revenu Total (Payé)</p>
            <h3 class="text-3xl font-black tracking-tighter italic text-gray-900 dark:text-white">
                {{ number_format($revenuTotal ?? 0, 3, '.', ' ') }} <span class="text-[10px] text-gold uppercase not-italic">DT</span>
            </h3>
            <div class="mt-4 flex items-center {{ ($revenuTotal ?? 0) > 0 ? 'text-green-500' : 'text-gray-400' }} text-[10px] font-black uppercase tracking-widest">
                <i class="fa-solid fa-chart-line mr-2"></i> Performance Boutique
            </div>
        </div>

        <div class="bg-white dark:bg-darkCard p-8 rounded-[40px] border border-gray-200 dark:border-white/5 hover:border-gold/30 transition-all duration-500 group relative overflow-hidden shadow-sm">
            <div class="absolute -right-4 -top-4 text-gold/10 text-8xl group-hover:text-gold/20 transition-all transform group-hover:rotate-12">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.3em] mb-4">Total Commandes</p>
            <h3 class="text-3xl font-black tracking-tighter italic text-gray-900 dark:text-white">{{ $totalOrders ?? 0 }}</h3>
            <div class="mt-4 flex items-center text-gold text-[10px] font-black uppercase tracking-widest">
                <i class="fa-solid fa-clock mr-2"></i> {{ $ordersEnAttente ?? 0 }} en attente
            </div>
        </div>

        <div class="bg-white dark:bg-darkCard p-8 rounded-[40px] border border-gray-200 dark:border-white/5 hover:border-gold/30 transition-all duration-500 group relative overflow-hidden shadow-sm">
            <div class="absolute -right-4 -top-4 text-gold/10 text-8xl group-hover:text-gold/20 transition-all transform group-hover:rotate-12">
                <i class="fa-solid fa-users"></i>
            </div>
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.3em] mb-4">Communauté</p>
            <h3 class="text-3xl font-black tracking-tighter italic text-gray-900 dark:text-white">
                {{ $totalClients ?? 0 }} <span class="text-[10px] text-gray-500 not-italic uppercase font-bold">Membres</span>
            </h3>
            <div class="mt-4 flex items-center text-blue-500 text-[10px] font-black uppercase tracking-widest">
                <i class="fa-solid fa-user-check mr-2"></i> Fidélité Clientèle
            </div>
        </div>

        <div class="bg-white dark:bg-darkCard p-8 rounded-[40px] border border-gray-200 dark:border-white/5 hover:border-gold/30 transition-all duration-500 group relative overflow-hidden shadow-sm">
            <div class="absolute -right-4 -top-4 text-gold/10 text-8xl group-hover:text-gold/20 transition-all transform group-hover:rotate-12">
                <i class="fa-solid fa-shirt"></i>
            </div>
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.3em] mb-4">Inventaire</p>
            <h3 class="text-3xl font-black tracking-tighter italic text-gray-900 dark:text-white">
                {{ $totalProducts ?? 0 }} <span class="text-[10px] text-gray-500 not-italic uppercase font-bold">Articles</span>
            </h3>
            <div class="mt-4 flex items-center text-purple-500 text-[10px] font-black uppercase tracking-widest">
                <i class="fa-solid fa-layer-group mr-2"></i> {{ count($categories ?? []) }} Catégories
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        
        <div class="lg:col-span-2 bg-white dark:bg-darkCard rounded-[50px] p-10 border border-gray-200 dark:border-white/5 shadow-2xl">
            <div class="flex justify-between items-center mb-10">
                <h3 class="text-xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white">
                    Commandes <span class="text-gold">Récentes</span>
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-[9px] font-black uppercase tracking-[0.3em] bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 px-6 py-2.5 rounded-2xl hover:bg-gold hover:text-black transition-all duration-300 text-gray-600 dark:text-gray-400">
                    Historique Complet
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 dark:text-gray-500 text-[9px] uppercase tracking-[0.4em] border-b border-gray-100 dark:border-white/5">
                            <th class="pb-6">ID</th>
                            <th class="pb-6">Client</th>
                            <th class="pb-6 text-center">Statut</th>
                            <th class="pb-6 text-right">Montant</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                        @forelse($recentOrders ?? [] as $order)
                        <tr class="group hover:bg-gray-50 dark:hover:bg-white/5 transition-all">
                            <td class="py-6 font-bold text-xs text-gold">#{{ $order->id }}</td>
                            <td class="py-6 italic font-black text-sm uppercase text-gray-900 dark:text-white">{{ $order->user->name ?? 'Client Inconnu' }}</td>
                            <td class="py-6 text-center">
                                <span class="px-4 py-1.5 {{ $order->status == 'paid' ? 'bg-green-500/10 text-green-600 dark:text-green-400 border-green-500/20' : 'bg-gold/10 text-gold border-gold/20' }} text-[9px] font-black uppercase rounded-full border">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-6 text-right font-black italic text-gray-900 dark:text-white">{{ number_format($order->total_amount, 3, '.', ' ') }} DT</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-20 text-center">
                                <i class="fa-solid fa-box-open text-4xl text-gray-200 dark:text-gray-800 mb-4 block"></i>
                                <p class="text-gray-400 uppercase tracking-[0.3em] text-[10px] font-bold">Aucune commande enregistrée</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-darkCard rounded-[50px] p-10 border border-gray-200 dark:border-white/5 shadow-2xl flex flex-col">
            <h3 class="text-xl font-black uppercase italic tracking-tighter mb-10 text-gray-900 dark:text-white">
                Ventes par <span class="text-gold">Catégorie</span>
            </h3>
            
            <div class="space-y-10 flex-1">
                @forelse($categories ?? [] as $cat)
                    @php
                        $percentage = ($totalProducts ?? 0) > 0 ? ($cat->products_count / $totalProducts) * 100 : 0;
                    @endphp
                    <div class="group">
                        <div class="flex justify-between text-[10px] font-black uppercase tracking-[0.3em] mb-4 text-gray-500 group-hover:text-gold transition">
                            <span>{{ $cat->name }}</span>
                            <span class="text-gray-900 dark:text-white">{{ round($percentage) }}%</span>
                        </div>
                        <div class="h-1.5 bg-gray-100 dark:bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full bg-gold rounded-full shadow-[0_0_15px_rgba(212,175,55,0.4)] transition-all duration-1000" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-10 italic text-[10px] uppercase tracking-widest">Aucune donnée disponible</p>
                @endforelse
            </div>

            <div class="mt-16">
                <a href="{{ route('admin.products.create') }}" class="w-full bg-gray-900 dark:bg-white text-white dark:text-black font-black uppercase tracking-widest py-5 rounded-[25px] hover:bg-gold dark:hover:bg-gold transition-all duration-500 shadow-xl group flex items-center justify-center space-x-3">
                    <i class="fa-solid fa-plus-circle text-lg transition-transform group-hover:rotate-90"></i>
                    <span class="text-xs">Nouvel Article</span>
                </a>
            </div>
        </div>

    </div>
@endsection