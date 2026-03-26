<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | MOEZ DBACH</title>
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
            overflow: hidden;
        }
        .glow {
            position: absolute;
            width: 300px;
            height: 300px;
            background: #A855F7;
            filter: blur(120px);
            opacity: 0.15;
            z-index: -1;
        }
        .input-focus:focus {
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.2);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative font-sans">

    <div class="glow top-10 left-10"></div>
    <div class="glow bottom-10 right-10"></div>

    <div class="glass w-full max-w-md p-10 rounded-[40px] shadow-2xl relative z-10">
        
        <div class="text-center mb-12">
            <a href="/" class="inline-block hover:scale-105 transition-transform duration-300">
                <h1 class="text-4xl font-black tracking-tighter text-white uppercase italic">
                    MOEZ <span class="text-accent">DBACH</span>
                </h1>
            </a>
            <div class="mt-4 flex items-center justify-center gap-2">
                <span class="h-px w-8 bg-accent/30"></span>
                <p class="text-gray-400 text-[10px] font-black tracking-[0.3em] uppercase">Espace Membre</p>
                <span class="h-px w-8 bg-accent/30"></span>
            </div>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="block text-[10px] font-black text-accent uppercase tracking-widest ml-1">Email</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" required placeholder="votre@email.com"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600">
                </div>
            </div>

            <div class="space-y-2">
                <div class="flex justify-between items-center px-1">
                    <label class="block text-[10px] font-black text-accent uppercase tracking-widest">Mot de passe</label>
                    <a href="#" class="text-[9px] text-gray-500 hover:text-white uppercase font-bold">Oublié ?</a>
                </div>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 group-focus-within:text-accent transition-colors">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-4 py-4 text-sm text-white focus:border-accent focus:outline-none transition-all input-focus placeholder:text-gray-600">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-accent hover:bg-purple-600 text-white font-black py-5 rounded-2xl transition-all shadow-xl shadow-accent/20 transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest text-xs">
                Se Connecter
            </button>
        </form>

        <div class="mt-10 text-center space-y-6">
            <p class="text-gray-400 text-xs">
                Pas encore de compte ? 
                <a href="{{ route('register') }}" class="text-accent font-black hover:text-white transition-colors ml-1 uppercase tracking-tighter">S'inscrire</a>
            </p>
            
            <div class="pt-6 border-t border-white/5">
                <a href="/" class="inline-flex items-center text-[10px] text-gray-500 hover:text-accent transition-all uppercase font-black tracking-widest group">
                    <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                    Retour à la boutique
                </a>
            </div>
        </div>
    </div>

    <div class="absolute bottom-6 text-[9px] text-gray-600 font-bold uppercase tracking-[0.5em]">
        Moez Dbach &copy; 2026 Premium Quality
    </div>

</body>
</html>