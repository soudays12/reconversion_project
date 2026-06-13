<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Reconversion Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>* { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex" style="background:linear-gradient(135deg,#070F1F 0%,#0F2D5E 100%)">

    {{-- Image de fond --}}
    <div class="hidden lg:block lg:w-1/2 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1000&q=80"
             alt="" class="w-full h-full object-cover opacity-60">
        <div class="absolute inset-0 flex flex-col justify-end p-12">
            <h2 class="text-white text-3xl font-extrabold leading-tight mb-3">
                Rejoignez notre communauté<br>de professionnels
            </h2>
            <p class="text-slate-300 text-sm leading-relaxed max-w-sm">
                Créez votre compte et accédez à tous nos services d'accompagnement, formations et ressources.
            </p>
            <div class="flex items-center gap-3 mt-8">
                @foreach(['Bilan de compétences','Formations certifiantes','Coaching personnalisé'] as $item)
                <div class="flex items-center gap-2 bg-white/10 rounded-full px-3 py-1.5">
                    <i class="fas fa-check text-amber-400 text-xs"></i>
                    <span class="text-white text-xs">{{ $item }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6">
        <div class="w-full max-w-md">

            {{-- Logo --}}
            <div class="text-center mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 bg-amber-400 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-graduation-cap text-blue-900"></i>
                    </div>
                    <span class="text-white font-bold text-xl">Reconversion<span class="text-amber-400"> Pro</span></span>
                </a>
                <h1 class="text-white text-2xl font-bold">Créer un compte</h1>
                <p class="text-slate-400 text-sm mt-1">C'est gratuit et rapide</p>
            </div>

            {{-- Messages d'erreur globaux --}}
            @if($errors->any())
            <div class="bg-red-500/20 border border-red-500/40 text-red-300 rounded-xl px-4 py-3 mb-5">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-exclamation-triangle flex-shrink-0"></i>
                    <span class="text-sm font-semibold">Veuillez corriger les erreurs suivantes :</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5 ml-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Form --}}
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-7">
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1.5">
                            <i class="fas fa-user mr-1.5 text-amber-400"></i>Nom complet *
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                            placeholder="Jean Dupont"
                            class="w-full bg-white/10 border {{ $errors->has('name') ? 'border-red-400' : 'border-white/20' }}
                                   rounded-xl px-4 py-3 text-white text-sm placeholder-slate-400
                                   focus:outline-none focus:border-amber-400 transition">
                        @error('name')
                        <p class="text-red-400 text-xs mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1.5">
                            <i class="fas fa-envelope mr-1.5 text-amber-400"></i>Adresse email *
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            placeholder="votre@email.com"
                            class="w-full bg-white/10 border {{ $errors->has('email') ? 'border-red-400' : 'border-white/20' }}
                                   rounded-xl px-4 py-3 text-white text-sm placeholder-slate-400
                                   focus:outline-none focus:border-amber-400 transition">
                        @error('email')
                        <p class="text-red-400 text-xs mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1.5">
                            <i class="fas fa-lock mr-1.5 text-amber-400"></i>Mot de passe *
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                placeholder="Minimum 8 caractères"
                                class="w-full bg-white/10 border {{ $errors->has('password') ? 'border-red-400' : 'border-white/20' }}
                                       rounded-xl px-4 py-3 text-white text-sm placeholder-slate-400
                                       focus:outline-none focus:border-amber-400 transition pr-11">
                            <button type="button" onclick="togglePwd('password','eye1')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white">
                                <i class="fas fa-eye text-sm" id="eye1"></i>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-red-400 text-xs mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1.5">
                            <i class="fas fa-lock mr-1.5 text-amber-400"></i>Confirmer le mot de passe *
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password2" required
                                placeholder="Répétez le mot de passe"
                                class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white text-sm
                                       placeholder-slate-400 focus:outline-none focus:border-amber-400 transition pr-11">
                            <button type="button" onclick="togglePwd('password2','eye2')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white">
                                <i class="fas fa-eye text-sm" id="eye2"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold py-3 rounded-xl text-sm transition shadow-lg shadow-amber-400/20 mt-2">
                        <i class="fas fa-user-plus mr-2"></i>Créer mon compte
                    </button>
                </form>
            </div>

            <p class="text-center text-slate-400 text-sm mt-6">
                Déjà un compte ?
                <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-semibold transition">
                    Se connecter
                </a>
            </p>

            <p class="text-center mt-3">
                <a href="{{ route('home') }}" class="text-slate-500 hover:text-slate-300 text-xs transition">
                    <i class="fas fa-arrow-left mr-1"></i>Retour au site
                </a>
            </p>
        </div>
    </div>

    <script>
        function togglePwd(id, iconId) {
            const input = document.getElementById(id);
            const icon  = document.getElementById(iconId);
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
