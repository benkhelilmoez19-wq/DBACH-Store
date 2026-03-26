<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier | Premium DBACH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: radial-gradient(circle at top right, #2d1b4e, #1a1a2e, #0f0c29);
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 24px;
        }

        .btn-purple {
            background: linear-gradient(45deg, #8b5cf6, #d946ef);
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.4);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-purple:hover:not(:disabled) {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 0 35px rgba(217, 70, 239, 0.6);
        }

        .btn-purple:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Modal Premium Setup */
        #success-modal {
            display: none;
            opacity: 0;
            transition: all 0.5s ease;
        }

        #success-modal.active {
            display: flex;
            opacity: 1;
            backdrop-filter: blur(12px);
        }

        .text-purple-glow {
            color: #c084fc;
            text-shadow: 0 0 10px rgba(192, 132, 252, 0.5);
        }

        @keyframes progressLoad {
            0% { width: 0%; }
            100% { width: 100%; }
        }
        .animate-progress {
            animation: progressLoad 3.5s linear forwards;
        }
    </style>
</head>
<body class="p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-black tracking-tighter uppercase italic">
                <i class="fas fa-shopping-cart text-purple-400 mr-2"></i> Mon <span class="text-purple-glow">Panier</span>
            </h1>
            <a href="{{ route('home') }}" class="group text-gray-400 hover:text-purple-300 transition flex items-center">
                <i class="fas fa-chevron-left mr-2 transition-transform group-hover:-translate-x-2"></i> 
                Continuer le shopping
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Liste des Produits --}}
            <div class="lg:col-span-2 space-y-4" id="cart-container">
                @php $total = 0 @endphp
                @if(session('cart') && count(session('cart')) > 0)
                    @foreach(session('cart') as $id => $details)
                        @php $total += $details['price'] * $details['quantity'] @endphp
                        <div class="glass-card p-5 flex items-center justify-between transition hover:bg-white/5 border-l-4 border-l-transparent hover:border-l-purple-500">
                            <div class="flex items-center space-x-6">
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $details['image']) }}" class="w-24 h-24 object-cover rounded-2xl border border-purple-500/30" alt="{{ $details['name'] }}">
                                    <span class="absolute -top-2 -right-2 bg-purple-600 text-xs font-bold px-2 py-1 rounded-lg">x{{ $details['quantity'] }}</span>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white">{{ $details['name'] }}</h3>
                                    <p class="text-xs text-purple-400 font-medium uppercase tracking-widest">{{ $details['size'] ?? 'Taille Unique' }}</p>
                                    <p class="text-white font-black text-lg mt-2">{{ number_format($details['price'], 3, '.', ' ') }} <span class="text-xs text-gray-400">DT</span></p>
                                </div>
                            </div>
                            
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-12 h-12 rounded-full bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition flex items-center justify-center">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                @else
                    <div class="glass-card p-20 text-center border-dashed border-2 border-purple-500/20">
                        <i class="fas fa-ghost text-4xl text-purple-400 mb-4"></i>
                        <p class="text-xl text-gray-400">Ton panier est vide m3alem.</p>
                    </div>
                @endif
            </div>

            {{-- Sidebar Résumé & Checkout --}}
            <div class="lg:col-span-1">
                <div class="glass-card p-8 sticky top-8 bg-gradient-to-b from-white/10 to-transparent">
                    <h2 class="text-2xl font-black mb-8 italic uppercase tracking-tighter">Résumé</h2>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-gray-400">
                            <span>Livraison</span>
                            <span class="text-green-400 font-bold">GRATUIT</span>
                        </div>
                        <div class="pt-6 border-t border-purple-500/30 flex justify-between items-end">
                            <span class="text-lg font-bold">TOTAL</span>
                            <span class="text-3xl font-black text-purple-glow">{{ number_format($total, 3, '.', ' ') }} DT</span>
                        </div>
                    </div>

                    @auth
                    <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="text-xs font-black uppercase text-purple-400 ml-1">📍 Adresse de livraison</label>
                            <input type="text" name="address" value="{{ auth()->user()->address }}" required 
                                class="w-full bg-black/40 border border-white/10 rounded-xl p-4 mt-2 focus:border-purple-500 outline-none transition text-white">
                        </div>
                        <div>
                            <label class="text-xs font-black uppercase text-purple-400 ml-1">📞 Téléphone</label>
                            <input type="tel" name="phone" value="{{ auth()->user()->phone }}" required 
                                class="w-full bg-black/40 border border-white/10 rounded-xl p-4 mt-2 focus:border-purple-500 outline-none transition text-white">
                        </div>
                        
                        <button type="submit" id="submitBtn" class="w-full py-5 btn-purple rounded-2xl font-black uppercase text-lg">
                            Confirmer la commande
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="block w-full py-5 text-center bg-white/5 rounded-2xl font-bold hover:bg-white/10 transition">
                        Connectez-vous pour commander
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DE SUCCÈS --}}
    <div id="success-modal" class="fixed inset-0 z-50 items-center justify-center p-4 bg-black/80">
        <div class="glass-card max-w-sm w-full p-10 text-center shadow-2xl shadow-purple-500/20">
            <div class="w-20 h-20 bg-gradient-to-tr from-green-500 to-emerald-400 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-green-500/40">
                <i class="fas fa-check text-3xl text-white"></i>
            </div>
            <h2 class="text-2xl font-black text-white mb-2 uppercase italic">Style Confirmé !</h2>
            <p class="text-gray-400 mb-8">Moez, votre commande est enregistrée. On arrive bientôt !</p>
            
            <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden mb-2">
                <div id="modal-progress" class="bg-purple-500 h-full w-0"></div>
            </div>
            <p class="text-[10px] text-purple-400 uppercase tracking-widest">Redirection en cours...</p>
        </div>
    </div>

    <script>
        const form = document.getElementById('checkoutForm');
        const modal = document.getElementById('success-modal');
        const submitBtn = document.getElementById('submitBtn');
        const progress = document.getElementById('modal-progress');

        if(form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // État de chargement
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner animate-spin mr-2"></i> Envoi...';

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Affichage du modal
                        modal.classList.add('active');
                        progress.classList.add('animate-progress');

                        // Redirection après 3.5s
                        setTimeout(() => {
                            window.location.href = "{{ route('home') }}";
                        }, 3500);
                    } else {
                        throw new Error(result.error || 'Erreur inconnue');
                    }
                } catch (error) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Confirmer la commande';
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: error.message,
                        background: '#1a1a2e',
                        color: '#fff',
                        confirmButtonColor: '#8b5cf6'
                    });
                }
            });
        }
    </script>
</body>
</html>