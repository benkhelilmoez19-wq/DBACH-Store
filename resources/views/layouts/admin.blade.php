<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | MOEZ DBACH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { 
                extend: { 
                    colors: { 
                        primary: '#A855F7', 
                        primaryHover: '#C084FC',
                        darkBg: '#050505', 
                        darkCard: '#0F111A', 
                    } 
                } 
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: #A855F7; border-radius: 10px; }
        
        .nav-active { 
            background: linear-gradient(135deg, #A855F7 0%, #7C3AED 100%) !important; 
            color: #fff !important; 
            box-shadow: 0 10px 20px rgba(168, 85, 247, 0.4); 
        }
        .nav-active i, .nav-active span { color: #fff !important; }
        
        .glass-header { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        
        .search-input { 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid transparent;
        }
        .search-input:focus { 
            width: 350px; 
            border-bottom: 1px solid #A855F7;
        }

        .logo-glow {
            text-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
        }
    </style>
</head>
<body class="bg-darkBg text-gray-100 font-sans overflow-hidden">

    <div class="flex h-screen">
        {{-- SIDEBAR --}}
        <aside class="w-72 bg-darkCard border-r border-white/5 flex flex-col z-40">
            <div class="p-8 text-center">
                <h1 class="text-2xl font-black text-primary tracking-tighter uppercase italic logo-glow">Moez Dbach</h1>
                <div class="flex items-center justify-center space-x-2 mt-2">
                    <span class="h-[1px] w-6 bg-primary/30"></span>
                    <p class="text-[8px] uppercase tracking-[0.4em] text-gray-500 font-bold">Directeur Admin</p>
                    <span class="h-[1px] w-6 bg-primary/30"></span>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-1.5 overflow-y-auto">
                <p class="text-[9px] uppercase tracking-widest text-gray-400 font-black px-4 mb-3 opacity-50">Gestion Globale</p>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'nav-active' : 'text-gray-400 hover:bg-primary/10 hover:text-primary' }}">
                    <i class="fa-solid fa-chart-pie text-lg"></i>
                    <span class="font-bold text-xs uppercase tracking-widest">Dashboard</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 p-3.5 rounded-xl transition-all {{ request()->routeIs('admin.orders.*') ? 'nav-active' : 'text-gray-400 hover:bg-primary/10 hover:text-primary' }}">
                    <i class="fa-solid fa-box-open text-lg"></i>
                    <span class="font-bold text-xs uppercase tracking-widest">Commandes</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 p-3.5 rounded-xl transition-all {{ request()->routeIs('admin.products.*') ? 'nav-active' : 'text-gray-400 hover:bg-primary/10 hover:text-primary' }}">
                    <i class="fa-solid fa-tags text-lg"></i>
                    <span class="font-bold text-xs uppercase tracking-widest">Stock Articles</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 p-3.5 rounded-xl transition-all {{ request()->routeIs('admin.categories.*') ? 'nav-active' : 'text-gray-400 hover:bg-primary/10 hover:text-primary' }}">
                    <i class="fa-solid fa-layer-group text-lg"></i>
                    <span class="font-bold text-xs uppercase tracking-widest">Catégories</span>
                </a>

                <p class="text-[9px] uppercase tracking-widest text-gray-400 font-black px-4 mt-6 mb-3 opacity-50">Communauté</p>

                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 p-3.5 rounded-xl transition-all {{ request()->routeIs('admin.users.*') ? 'nav-active' : 'text-gray-400 hover:bg-primary/10 hover:text-primary' }}">
                    <i class="fa-solid fa-user-shield text-lg"></i>
                    <span class="font-bold text-xs uppercase tracking-widest">Utilisateurs</span>
                </a>

                <a href="{{ route('admin.reviews.index') }}" class="flex items-center space-x-3 p-3.5 rounded-xl transition-all {{ request()->routeIs('admin.reviews.*') ? 'nav-active' : 'text-gray-400 hover:bg-primary/10 hover:text-primary' }}">
                    <i class="fa-solid fa-star-half-stroke text-lg"></i>
                    <span class="font-bold text-xs uppercase tracking-widest">Avis & Notes</span>
                </a>
            </nav>

            <div class="p-6 border-t border-white/5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 p-3.5 rounded-xl text-red-400 hover:bg-red-500/10 transition-all group">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span class="font-black text-[10px] uppercase tracking-widest">Quitter</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- CONTENU PRINCIPAL --}}
        <main class="flex-1 overflow-y-auto bg-darkBg">
            {{-- HEADER --}}
            <header class="h-16 flex items-center justify-between px-8 border-b border-white/5 bg-darkCard/80 glass-header sticky top-0 z-30">
                
                <form id="dynamic-search-form" action="{{ route('admin.products.index') }}" method="GET" class="flex items-center space-x-3 group">
                    <i class="fa-solid fa-search text-gray-500 group-focus-within:text-primary transition-colors text-sm"></i>
                    <input type="text" 
                           name="search" 
                           id="dynamic-search-input"
                           value="{{ request('search') }}"
                           placeholder="Rechercher..." 
                           class="search-input bg-transparent border-none outline-none text-xs w-64 text-white placeholder-gray-500 focus:ring-0 font-medium">
                </form>
                
                <div class="flex items-center space-x-5">
                    <div class="flex flex-col text-right">
                        <span class="text-[10px] font-black uppercase tracking-widest text-white">{{ Auth::user()->name }}</span>
                        <span class="text-[8px] text-primary font-bold uppercase tracking-[0.2em]">Administrateur</span>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-primary to-purple-400 text-white flex items-center justify-center font-black text-xs shadow-lg shadow-primary/20 ring-2 ring-white/10">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- SCRIPTS --}}
    <script>
        // GESTION DE LA RECHERCHE DYNAMIQUE
        const searchForm = document.getElementById('dynamic-search-form');
        const searchInput = document.getElementById('dynamic-search-input');
        const currentRoute = "{{ Route::currentRouteName() }}";

        if (currentRoute.includes('users')) {
            searchForm.action = "{{ route('admin.users.index') }}";
            searchInput.placeholder = "Rechercher un membre (Nom, Email, CIN)...";
        } else if (currentRoute.includes('categories')) {
            searchForm.action = "{{ route('admin.categories.index') }}";
            searchInput.placeholder = "Rechercher une catégorie...";
        } else if (currentRoute.includes('orders')) {
            searchForm.action = "{{ route('admin.orders.index') }}";
            searchInput.placeholder = "Rechercher une commande (#ID, Client)...";
        } else {
            searchForm.action = "{{ route('admin.products.index') }}";
            searchInput.placeholder = "Rechercher un article dans le stock...";
        }
    </script>
</body>
</html>