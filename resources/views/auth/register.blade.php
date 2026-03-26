<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte | MOEZ DBACH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { 
                        accent: '#A855F7',
                        darkBg: '#0F172A'
                    }
                }
            }
        }
    </script>
    <style>
        .glass { 
            background: rgba(15, 23, 42, 0.75); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(168, 85, 247, 0.2); 
        }
        body { 
            background: radial-gradient(circle at top right, #2e1065, #0f172a); 
        }
        .glow {
            position: absolute;
            width: 400px;
            height: 400px;
            background: #A855F7;
            filter: blur(150px);
            opacity: 0.12;
            z-index: -1;
        }
        .input-focus:focus {
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.2);
        }
        textarea { resize: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 py-16 relative font-sans">

    <div class="glow top-0 left-0"></div>
    <div class="glow bottom-0 right-0"></div>

    <div class="glass w-full max-w-2xl p-8 md:p-12 rounded-[40px] shadow-2xl relative z-10">
        
        <div class="text-center mb-10">
            <h1 class="text-4xl font-black tracking-tighter text-white uppercase italic">
                MOEZ <span class="text-accent">DBACH</span>
            </h1>
            <div class="mt-4 flex items-center justify-center gap-2">
                <span class="h-px w-6 bg-accent/30"></span>
                <p class="text-gray-400 text-[10px] font-black tracking-[0.3em] uppercase">Nouvelle Inscription</p>
                <span class="h-px w-6 bg-accent/30"></span>
            </div>
        </div>

        <form action="{{ route('register') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @csrf
            
            <div class="md:col-span-2 space-y-2">
                <label class="block text-[10px] font-black text-accent uppercase tracking-widest ml-1">Nom Complet</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-user text-sm"></i>
                    </span>
                    <input type="text" name="name" required placeholder="Ex: Moez Khelil"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[10px] font-black text-accent uppercase tracking-widest ml-1">Email</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </span>
                    <input type="email" name="email" required placeholder="votre@email.com"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[10px] font-black text-accent uppercase tracking-widest ml-1">Téléphone</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-phone text-sm"></i>
                    </span>
                    <input type="text" name="phone" placeholder="99 000 000"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600">
                </div>
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="block text-[10px] font-black text-accent uppercase tracking-widest ml-1">Adresse de livraison</label>
                <div class="relative group">
                    <span class="absolute top-4 left-4 text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-location-dot text-sm"></i>
                    </span>
                    <textarea name="address" rows="2" placeholder="Votre adresse complète en Tunisie..."
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600"></textarea>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[10px] font-black text-accent uppercase tracking-widest ml-1">Mot de passe</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </span>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[10px] font-black text-accent uppercase tracking-widest ml-1">Confirmation</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-shield-check text-sm"></i>
                    </span>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600">
                </div>
            </div>

            <div class="md:col-span-2 mt-6">
                <button type="submit" 
                    class="w-full bg-accent hover:bg-purple-600 text-white font-black py-5 rounded-2xl transition-all shadow-xl shadow-accent/25 transform hover:-translate-y-1 active:scale-95 uppercase tracking-[0.2em] text-xs">
                    Créer mon compte
                </button>
            </div>
        </form>

        <div class="mt-10 text-center border-t border-white/5 pt-8">
            <p class="text-gray-400 text-xs">
                Déjà membre ? 
                <a href="{{ route('login') }}" class="text-accent font-black hover:text-white transition-colors ml-1 uppercase tracking-tighter">Se connecter</a>
            </p>
            <a href="/" class="inline-block mt-6 text-[10px] text-gray-500 hover:text-accent transition-all uppercase font-black tracking-widest">
                ← Retour à la boutique
            </a>
        </div>
    </div>

    <div class="absolute bottom-6 text-[9px] text-gray-600 font-bold uppercase tracking-[0.5em]">
        Moez Dbach &copy; 2026 Premium Quality
    </div>

</body>
</html>