<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Reconversion Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>* { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex" style="background:linear-gradient(135deg,#070F1F 0%,#0F2D5E 100%)">

    {{-- Image de fond --}}
    <div class="hidden lg:block lg:w-1/2 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=1000&q=80"
             alt="" class="w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 flex flex-col justify-end p-12">
            <h2 class="text-white text-3xl font-extrabold leading-tight mb-3">
                Votre nouveau départ<br>professionnel commence ici
            </h2>
            <p class="text-slate-300 text-sm leading-relaxed max-w-sm">
                Rejoignez des centaines de professionnels qui ont réussi leur reconversion grâce à notre accompagnement.
            </p>
            <div class="flex items-center gap-6 mt-8">
                @foreach([['500+','Accompagnés'],['85%','Satisfaction'],['10+','Années']] as [$n,$l])
                <div>
                    <p class="text-amber-400 text-xl font-black">{{ $n }}</p>
                    <p class="text-slate-400 text-xs">{{ $l }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6">
        <div class="w-full max-w-md">

            {{-- Logo --}}
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-6">
                    <div class="w-10 h-10 bg-amber-400 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-graduation-cap text-blue-900"></i>
                    </div>
                    <span class="text-white font-bold text-xl">Reconversion<span class="text-amber-400"> Pro</span></span>
                </a>
                <h1 class="text-white text-2xl font-bold">Bon retour 👋</h1>
                <p class="text-slate-400 text-sm mt-1">Connectez-vous à votre espace</p>
            </div>

            {{-- Messages --}}
            @if(session('status'))
            <div class="flex items-center gap-3 bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 rounded-xl px-4 py-3 mb-5">
                <i class="fas fa-check-circle flex-shrink-0"></i>
                <span class="text-sm">{{ session('status') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-500/20 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 mb-5">
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-exclamation-circle flex-shrink-0"></i>
                    <span class="text-sm font-semibold">Erreur de connexion</span>
                </div>
                @foreach($errors->all() as $error)
                <p class="text-xs ml-5 mt-0.5">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            {{-- Form --}}
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-7">
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1.5">
                            <i class="fas fa-envelope mr-1.5 text-amber-400"></i>Adresse email
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="votre@email.com"
                            class="w-full bg-white/10 border {{ $errors->has('email') ? 'border-red-400' : 'border-white/20' }}
                                   rounded-xl px-4 py-3 text-white text-sm placeholder-slate-400
                                   focus:outline-none focus:border-amber-400 focus:bg-white/15 transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1.5">
                            <i class="fas fa-lock mr-1.5 text-amber-400"></i>Mot de passe
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                placeholder="••••••••"
                                class="w-full bg-white/10 border {{ $errors->has('password') ? 'border-red-400' : 'border-white/20' }}
                                       rounded-xl px-4 py-3 text-white text-sm placeholder-slate-400
                                       focus:outline-none focus:border-amber-400 focus:bg-white/15 transition pr-11">
                            <button type="button" onclick="togglePwd()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white">
                                <i class="fas fa-eye text-sm" id="eye-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="accent-amber-400 w-4 h-4">
                            <span class="text-slate-300 text-xs">Se souvenir de moi</span>
                        </label>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-amber-400 hover:text-amber-300 text-xs font-medium transition">
                            Mot de passe oublié ?
                        </a>
                        @endif
                    </div>

                    <button type="submit"
                            class="w-full bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold py-3 rounded-xl text-sm transition shadow-lg shadow-amber-400/20 mt-2">
                        <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                    </button>
                </form>
            </div>

            <p class="text-center text-slate-400 text-sm mt-6">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="text-amber-400 hover:text-amber-300 font-semibold transition">
                    S'inscrire gratuitement
                </a>
            </p>

            <p class="text-center mt-4">
                <a href="{{ route('home') }}" class="text-slate-500 hover:text-slate-300 text-xs transition">
                    <i class="fas fa-arrow-left mr-1"></i>Retour au site
                </a>
            </p>
        </div>
    </div>

    <script>
        function togglePwd() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
