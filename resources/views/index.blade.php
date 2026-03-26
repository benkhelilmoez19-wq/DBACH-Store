<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MOEZ DBACH | Premium Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { 
                        accent: '#A855F7', 
                        accentDark: '#7E22CE', 
                        darkBg: '#0F172A', 
                        premium: '#1E293B' 
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        .glass { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .float-anim { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .product-card { transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .filter-btn.active { background: #A855F7 !important; color: white !important; box-shadow: 0 10px 20px rgba(168, 85, 247, 0.3); }
        @keyframes bump { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.3); } }
        .bump { animation: bump 0.4s ease-out; }
        .animate-notification { animation: slideIn 0.3s ease-out forwards; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0F172A; }
        ::-webkit-scrollbar-thumb { background: #A855F7; border-radius: 10px; }
        .dev-gradient { background: linear-gradient(135deg, #A855F7 0%, #4F46E5 100%); }
    </style>
</head>
<body class="bg-darkBg text-gray-100 font-sans">

    <div id="notification-container" class="fixed top-24 right-6 z-[110] flex flex-col gap-4"></div>

    <nav class="fixed w-full z-50 glass top-0 left-0 border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="/" class="text-2xl font-black tracking-tighter text-accent uppercase italic group">
                    MOEZ <span class="text-white group-hover:text-accent transition">DBACH</span>
                </a>
                
                <div class="hidden md:flex items-center space-x-8 font-bold uppercase tracking-widest text-[10px]">
                    <a href="/" class="text-accent border-b-2 border-accent pb-1">Accueil</a>
                    <button onclick="scrollAndFilter('homme')" class="hover:text-accent transition uppercase">Homme</button>
                    <button onclick="scrollAndFilter('femme')" class="hover:text-accent transition uppercase">Femme</button>
                    <button onclick="scrollAndFilter('accessoires')" class="hover:text-accent transition uppercase">Accessoires</button>
                    <button onclick="document.getElementById('developer-section').scrollIntoView({behavior:'smooth'})" class="flex items-center bg-accent/10 px-4 py-2 rounded-full border border-accent/20 text-accent hover:bg-accent hover:text-white transition duration-300 uppercase">
                        <i class="fa-solid fa-code mr-2 text-[10px]"></i>Developer
                    </button>
                </div>

                <div class="flex items-center space-x-3">
                    @auth
                        <div class="flex items-center space-x-2 glass p-1.5 rounded-2xl border border-white/10">
                            <div class="flex flex-col text-right px-2 hidden sm:flex">
                                <span class="text-[9px] font-black uppercase text-white tracking-tighter leading-none">{{ Auth::user()->name }}</span>
                                <span class="text-[7px] text-accent uppercase font-bold">{{ Auth::user()->role }}</span>
                            </div>
                            <div class="flex space-x-1">
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 rounded-xl bg-accent/20 text-accent flex items-center justify-center hover:bg-accent hover:text-white transition-all">
                                        <i class="fa-solid fa-user-gear text-sm"></i>
                                    </a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="w-10 h-10 rounded-xl bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all">
                                        <i class="fa-solid fa-power-off text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="p-2.5 rounded-xl glass hover:text-accent transition-all text-white">
                            <i class="fa-solid fa-circle-user text-xl"></i>
                        </a>
                    @endauth

                    <a href="{{ route('cart.index') }}" id="cart-btn" class="relative group p-2.5 rounded-xl glass hover:text-accent transition-all text-white">
                        <i class="fa-solid fa-bag-shopping text-xl"></i>
                        <span id="cart-count" class="absolute -top-1 -right-1 bg-accent text-white text-[9px] font-black px-1.5 py-0.5 rounded-lg transition-transform duration-300">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <header class="pt-48 pb-24 px-4 relative overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">
            <div class="relative z-10">
                <div class="inline-block px-4 py-1.5 rounded-full bg-accent/10 border border-accent/20 mb-6">
                    <span class="text-accent font-bold tracking-[0.3em] uppercase text-[9px]">Purple Edition 2026</span>
                </div>
                <h1 class="text-7xl lg:text-8xl font-black leading-[0.9] mb-8 uppercase italic tracking-tighter text-white">
                    STYLE <br><span class="text-accent">SANS LIMITE.</span>
                </h1>
                <p class="text-gray-400 text-lg mb-10 max-w-sm border-l-2 border-accent/30 pl-6">
                    L'excellence du prêt-à-porter en Tunisie. Découvrez des pièces uniques sélectionnées par Moez.
                </p>
                <div class="flex space-x-4">
                    <button onclick="document.getElementById('produits').scrollIntoView({behavior:'smooth'})" class="bg-accent text-white px-10 py-5 rounded-2xl font-black transition-all hover:scale-105 shadow-xl shadow-accent/20 uppercase tracking-widest text-xs">Explorer</button>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-20 bg-accent/10 blur-[150px] rounded-full"></div>
                <div class="relative rounded-[50px] overflow-hidden border border-white/10 float-anim">
                    <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&q=80&w=800" class="w-full h-[650px] object-cover grayscale hover:grayscale-0 transition duration-1000">
                </div>
            </div>
        </div>
    </header>

    <section id="produits" class="max-w-7xl mx-auto px-4 py-32">
        <div class="flex flex-col gap-12 mb-16">
            <div class="flex flex-col md:flex-row justify-between items-end gap-8">
                <div class="relative">
                    <div class="absolute -left-4 top-0 w-1 h-full bg-accent rounded-full"></div>
                    <h2 id="dynamic-title" class="text-5xl md:text-6xl font-black uppercase italic tracking-tighter text-white leading-none">
                        LA <span class="text-accent">VITRINE</span>
                    </h2>
                    <p class="text-[10px] uppercase tracking-[0.5em] text-gray-500 mt-4">Exclusivités Moez Dbach • 2026</p>
                </div>

                <div class="w-full md:w-72 relative group">
                    <input type="text" id="product-search" placeholder="Chercher un article..." 
                        class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 px-6 text-sm focus:outline-none focus:border-accent/50 transition-all text-white">
                    <i class="fa-solid fa-magnifying-glass absolute right-5 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-accent transition-colors"></i>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 bg-white/5 p-2 rounded-[30px] border border-white/5 self-start">
                <button onclick="scrollAndFilter('tout')" class="filter-btn active px-8 py-3 rounded-[20px] text-[10px] font-black uppercase tracking-widest transition-all">Tout</button>
                <button onclick="scrollAndFilter('homme')" class="filter-btn px-8 py-3 rounded-[20px] text-[10px] font-bold uppercase tracking-widest text-gray-400 hover:text-white transition-all">Homme</button>
                <button onclick="scrollAndFilter('femme')" class="filter-btn px-8 py-3 rounded-[20px] text-[10px] font-bold uppercase tracking-widest text-gray-400 hover:text-white transition-all">Femme</button>
                <button onclick="scrollAndFilter('accessoires')" class="filter-btn px-8 py-3 rounded-[20px] text-[10px] font-bold uppercase tracking-widest text-gray-400 hover:text-white transition-all">Accessoires</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10" id="products-grid">
            @forelse($products as $product)
                <div class="product-card group" 
                     data-category="{{ strtolower($product->category->name ?? '') }}" 
                     data-name="{{ strtolower($product->name) }}">
                    <div class="glass p-3 rounded-[40px] hover:border-accent/30 transition-all duration-500 flex flex-col h-full relative">
                        
                        {{-- BADGE REMISE --}}
                        @if($product->discount > 0)
                        <div class="absolute top-6 right-6 z-20">
                            <span class="bg-fuchsia-600 text-white text-[9px] font-black px-3 py-1.5 rounded-full uppercase tracking-tighter shadow-lg shadow-fuchsia-600/30">
                                -{{ $product->discount }}%
                            </span>
                        </div>
                        @endif

                        <div class="relative overflow-hidden rounded-[32px] aspect-[4/5] mb-6">
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col items-center justify-center gap-3">
                                <button onclick='openProductModal(@json($product))' class="bg-white text-black px-8 py-3 rounded-full font-black text-[10px] uppercase tracking-widest transform translate-y-4 group-hover:translate-y-0 transition">Détails</button>
                            </div>
                        </div>
                        <div class="px-5 pb-5 mt-auto">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-[9px] text-accent font-bold uppercase tracking-[0.3em]">{{ $product->category->name ?? 'Collection' }}</span>
                            </div>
                            <h3 class="text-xl font-black uppercase italic tracking-tighter mb-4 text-white">{{ $product->name }}</h3>
                            
                            <div class="flex justify-between items-center pt-4 border-t border-white/5 text-white">
                                <div class="flex flex-col">
                                    @if($product->discount > 0)
                                        <span class="text-[10px] text-gray-500 line-through mb-[-4px]">{{ number_format($product->price, 3, '.', ' ') }}</span>
                                        <span class="text-2xl font-black italic text-white">
                                            {{ number_format($product->price - ($product->price * $product->discount / 100), 3, '.', ' ') }} 
                                            <span class="text-[10px] text-gray-500 non-italic">DT</span>
                                        </span>
                                    @else
                                        <span class="text-2xl font-black italic">
                                            {{ number_format($product->price, 3, '.', ' ') }} 
                                            <span class="text-[10px] text-gray-500 non-italic">DT</span>
                                        </span>
                                    @endif
                                </div>
                                <button onclick='openProductModal(@json($product))' class="bg-accent text-white w-12 h-12 rounded-2xl flex items-center justify-center hover:bg-white hover:text-accent transition duration-300">
                                    <i class="fa-solid fa-plus text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-32 border-2 border-dashed border-white/5 rounded-[40px]">
                    <p class="uppercase tracking-[0.5em] text-sm text-gray-500 italic font-black">La collection arrive bientôt...</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- SECTION DEVELOPER MOEZ BEN KHELIL --}}
    <section id="developer-section" class="max-w-7xl mx-auto px-4 py-24 mb-32">
        <div class="glass rounded-[50px] p-12 relative overflow-hidden group">
            <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-accent/10 blur-[120px] rounded-full group-hover:bg-accent/20 transition-all duration-700"></div>
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h4 class="text-accent font-black uppercase tracking-[0.4em] text-xs mb-4">À propos de la plateforme</h4>
                    <h3 class="text-5xl font-black uppercase italic tracking-tighter text-white mb-6 leading-none">
                        CONÇU PAR <br><span class="text-transparent bg-clip-text dev-gradient">MOEZ BEN KHELIL</span>
                    </h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-8 max-w-md">
                        Cette interface premium a été développée sur mesure pour offrir une expérience shopping immersive. Alliant technologies Full-stack modernes et design Glassmorphism, Moez Ben Khelil signe ici une plateforme e-commerce haut de gamme dédiée à la mode tunisienne.
                    </p>
                    <div class="flex gap-6">
                        <div class="text-center">
                            <p class="text-white font-black text-2xl tracking-tighter italic leading-none">2026</p>
                            <p class="text-[8px] uppercase tracking-widest text-gray-500 mt-1">Version Pro</p>
                        </div>
                        <div class="h-10 w-[1px] bg-white/10"></div>
                        <div class="text-center">
                            <p class="text-white font-black text-2xl tracking-tighter italic leading-none">V3.0</p>
                            <p class="text-[8px] uppercase tracking-widest text-gray-500 mt-1">Build Level</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center md:justify-end">
                    <div class="relative w-48 h-48 sm:w-64 sm:h-64 rounded-full p-2 border border-accent/20">
                        <div class="w-full h-full rounded-full bg-accent/5 flex items-center justify-center border-4 border-dashed border-accent/20 animate-[spin_20s_linear_infinite]"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fa-solid fa-code text-6xl text-accent opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL PRODUIT --}}
    <div id="product-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/95 backdrop-blur-xl" onclick="closeProductModal()"></div>
        <div class="relative glass max-w-5xl w-full rounded-[40px] overflow-hidden flex flex-col md:flex-row animate-notification">
            <button onclick="closeProductModal()" class="absolute top-6 right-6 text-white/50 hover:text-white transition-all z-20"><i class="fa-solid fa-xmark text-3xl"></i></button>
            <div class="w-full md:w-1/2 h-[350px] md:h-auto">
                <img id="modal-img" src="" class="w-full h-full object-cover">
            </div>
            <div class="w-full md:w-1/2 p-10 flex flex-col justify-center text-white">
                <span id="modal-cat" class="text-accent font-black uppercase tracking-[0.5em] text-[10px] mb-4"></span>
                <h3 id="modal-title" class="text-4xl md:text-5xl font-black uppercase italic tracking-tighter mb-6 leading-none"></h3>
                <p id="modal-desc" class="text-gray-400 text-sm mb-8 border-l-2 border-accent/20 pl-6"></p>
                <div id="size-section" class="mb-10">
                    <p class="text-[10px] font-black uppercase tracking-widest text-accent mb-4">Choisir la taille</p>
                    <div class="flex flex-wrap gap-3" id="size-container"></div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex flex-col">
                        <span id="modal-old-price" class="text-xs text-gray-500 line-through"></span>
                        <span id="modal-price" class="text-4xl font-black italic text-white"></span>
                    </div>
                    <form id="modal-form" action="" method="POST" class="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="size" id="selected-size" value="Unique">
                        <button type="submit" class="bg-accent text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:scale-105 transition-all shadow-lg shadow-accent/20">
                            Ajouter au panier
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- FILTRAGE ---
        function scrollAndFilter(category) {
            const products = document.querySelectorAll('.product-card');
            const titleElement = document.getElementById('dynamic-title');
            const filter = category.toLowerCase();
            
            if(filter === 'tout') titleElement.innerHTML = 'LA <span class="text-accent">VITRINE</span>';
            else titleElement.innerHTML = `STYLE <span class="text-accent">${filter.toUpperCase()}</span>`;

            document.querySelectorAll('.filter-btn').forEach(btn => {
                const text = btn.innerText.toLowerCase();
                btn.classList.toggle('active', text.includes(filter) || (filter === 'tout' && text === 'tout'));
            });

            products.forEach(p => {
                const cat = p.dataset.category || '';
                const name = p.dataset.name || '';
                let isMatch = (filter === 'tout') || cat.includes(filter) || (filter === 'accessoires' && (cat.includes('accessoire') || name.includes('sac') || name.includes('brasler')));
                p.style.display = isMatch ? 'block' : 'none';
            });
            
            document.getElementById('produits').scrollIntoView({behavior:'smooth'});
        }

        // --- RECHERCHE ---
        document.getElementById('product-search').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(p => {
                const name = p.dataset.name || '';
                const cat = p.dataset.category || '';
                p.style.display = name.includes(term) || cat.includes(term) ? 'block' : 'none';
            });
        });

        // --- NOTIFICATIONS ---
        function showNotification(productName) {
            const container = document.getElementById('notification-container');
            const note = document.createElement('div');
            note.className = `glass p-4 rounded-2xl border-l-4 border-accent animate-notification min-w-[280px] flex items-center gap-4`;
            note.innerHTML = `
                <div class="bg-accent/20 p-2 rounded-lg text-accent"><i class="fa-solid fa-check"></i></div>
                <div>
                    <p class="text-white font-black text-[9px] uppercase">Ajouté avec succès</p>
                    <p class="text-gray-400 text-[11px]">${productName}</p>
                </div>`;
            container.appendChild(note);
            setTimeout(() => { note.style.opacity='0'; setTimeout(()=>note.remove(), 500); }, 3000);
        }

        // --- AJAX PANIER ---
        document.body.addEventListener('submit', function(e) {
            const form = e.target.closest('.add-to-cart-form');
            if (!form) return;
            e.preventDefault();

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ size: document.getElementById('selected-size').value })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const badge = document.getElementById('cart-count');
                    badge.innerText = data.cartCount;
                    badge.classList.add('bump');
                    setTimeout(()=>badge.classList.remove('bump'), 400);
                    showNotification(document.getElementById('modal-title').innerText);
                    closeProductModal();
                }
            });
        });

        // --- GESTION MODAL ---
        function openProductModal(product) {
            document.getElementById('modal-img').src = `/storage/${product.image}`;
            document.getElementById('modal-title').innerText = product.name;
            document.getElementById('modal-cat').innerText = product.category ? product.category.name : "DBACH EXCLUSIF";
            document.getElementById('modal-desc').innerText = product.description;
            
            // Logique Prix Modal avec Remise
            const price = parseFloat(product.price);
            const discount = parseFloat(product.discount || 0);
            
            if(discount > 0) {
                const finalPrice = price - (price * discount / 100);
                document.getElementById('modal-old-price').innerText = price.toFixed(3) + ' DT';
                document.getElementById('modal-price').innerText = finalPrice.toFixed(3) + ' DT';
            } else {
                document.getElementById('modal-old-price').innerText = '';
                document.getElementById('modal-price').innerText = price.toFixed(3) + ' DT';
            }

            document.getElementById('modal-form').action = `/cart/add/${product.id}`;
            
            const container = document.getElementById('size-container');
            container.innerHTML = '';
            if (product.variants && product.variants.length > 0) {
                product.variants.forEach((v, i) => {
                    const btn = document.createElement('button');
                    btn.innerText = v.size;
                    btn.className = `w-12 h-12 rounded-xl border border-white/10 flex items-center justify-center font-bold text-xs transition-all ${i===0?'bg-accent border-accent':''}`;
                    btn.onclick = () => {
                        container.querySelectorAll('button').forEach(b => b.classList.remove('bg-accent', 'border-accent'));
                        btn.classList.add('bg-accent', 'border-accent');
                        document.getElementById('selected-size').value = v.size;
                    };
                    container.appendChild(btn);
                    if(i===0) document.getElementById('selected-size').value = v.size;
                });
            } else {
                container.innerHTML = '<p class="text-gray-500 text-[10px]">Taille Unique</p>';
                document.getElementById('selected-size').value = 'Unique';
            }
            document.getElementById('product-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeProductModal() {
            document.getElementById('product-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>
</body>
</html>