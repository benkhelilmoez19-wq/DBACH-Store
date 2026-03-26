@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h2 class="text-5xl font-black uppercase italic tracking-tighter text-gray-900 dark:text-white">
        Gestion <span class="text-gold">Clients</span>
    </h2>
    <p class="text-gray-500 mt-2 font-medium tracking-wide italic">Liste des membres de la communauté Moez Dbach.</p>
</div>

<div class="bg-white dark:bg-darkCard rounded-[50px] p-10 border border-gray-200 dark:border-white/5 shadow-2xl transition-all duration-300">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-gray-400 dark:text-gray-500 text-[9px] uppercase tracking-[0.4em] border-b border-gray-100 dark:border-white/5">
                    <th class="pb-6">ID</th>
                    <th class="pb-6">Nom & Prénom</th>
                    <th class="pb-6">Email</th>
                    <th class="pb-6">Date d'inscription</th>
                    <th class="pb-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                @forelse($users as $user)
                <tr class="group hover:bg-gray-50 dark:hover:bg-white/5 transition-all">
                    <td class="py-6 font-bold text-xs text-gold">#{{ $user->id }}</td>
                    
                    <td class="py-6 italic font-black text-sm uppercase text-gray-900 dark:text-white">
                        {{ $user->name }}
                    </td>
                    
                    <td class="py-6 text-gray-500 dark:text-gray-400 text-sm">
                        {{ $user->email }}
                    </td>
                    
                    <td class="py-6 text-xs text-gray-400 dark:text-gray-500">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    
                    <td class="py-6 text-right">
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer ce client m3alem ?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-10 h-10 rounded-xl bg-red-500/10 text-red-600 dark:text-red-500 hover:bg-red-500 hover:text-white transition-all duration-300">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <i class="fa-solid fa-users-slash text-4xl text-gray-200 dark:text-gray-800 mb-4 block"></i>
                        <p class="text-gray-400 dark:text-gray-500 uppercase tracking-[0.3em] text-[10px] font-bold">Aucun client inscrit pour le moment</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-10 admin-pagination">
        {{ $users->links() }}
    </div>
</div>

<style>
    /* Style pour que la pagination Laravel s'adapte au thème Moez Dbach */
    .admin-pagination nav svg { height: 20px; }
    .admin-pagination nav div div p { color: #6b7280; font-size: 10px; text-transform: uppercase; font-weight: 800; }
</style>
@endsection