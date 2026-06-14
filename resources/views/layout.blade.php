<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Reconversion Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        :root {
            --primary:    #0F2D5E;
            --primary-l:  #1A4080;
            --accent:     #F59E0B;
            --accent-d:   #D97706;
            --dark:       #070F1F;
            --glass-bg:   rgba(255,255,255,0.08);
            --glass-border: rgba(255,255,255,0.15);
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-track { background:#f1f5f9; }
        ::-webkit-scrollbar-thumb { background:#94a3b8; border-radius:3px; }

        /* ── Navbar ── */
        .navbar {
            background: rgba(7,15,31,0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .nav-link {
            color: #94a3b8; font-size:.875rem; font-weight:500;
            padding:.4rem 0; position:relative; transition:color .2s;
        }
        .nav-link::after {
            content:''; position:absolute; bottom:-4px; left:0;
            width:0; height:2px; background:var(--accent);
            border-radius:1px; transition:width .3s ease;
        }
        .nav-link:hover, .nav-link.active { color:#fff; }
        .nav-link:hover::after, .nav-link.active::after { width:100%; }

        /* ── Buttons ── */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-d) 100%);
            color: #0F2D5E; padding:.65rem 1.75rem; border-radius:.5rem;
            font-weight:700; font-size:.875rem; letter-spacing:.02em;
            transition:all .25s; display:inline-flex; align-items:center;
            box-shadow: 0 4px 15px rgba(245,158,11,.3);
        }
        .btn-primary:hover {
            transform:translateY(-2px);
            box-shadow: 0 8px 25px rgba(245,158,11,.45);
        }
        .btn-outline {
            border:2px solid rgba(255,255,255,.3); color:#fff;
            padding:.65rem 1.75rem; border-radius:.5rem;
            font-weight:600; font-size:.875rem;
            transition:all .25s; display:inline-flex; align-items:center;
            backdrop-filter:blur(8px);
        }
        .btn-outline:hover {
            border-color:#fff; background:rgba(255,255,255,.1);
        }
        .btn-dark {
            background:var(--primary); color:#fff;
            padding:.65rem 1.75rem; border-radius:.5rem;
            font-weight:600; font-size:.875rem;
            transition:all .25s; display:inline-flex; align-items:center;
        }
        .btn-dark:hover { background:var(--primary-l); transform:translateY(-1px); }

        /* ── Cards ── */
        .card {
            background:#fff; border-radius:1rem;
            box-shadow:0 1px 3px rgba(0,0,0,.06), 0 8px 24px rgba(0,0,0,.06);
            transition:box-shadow .3s, transform .3s;
        }
        .card:hover { box-shadow:0 12px 40px rgba(15,45,94,.12); transform:translateY(-4px); }

        /* ── Glass card ── */
        .glass-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter:blur(16px);
            -webkit-backdrop-filter:blur(16px);
            border-radius:1rem;
        }

        /* ── Typography ── */
        .eyebrow {
            color:var(--accent); font-size:.78rem; font-weight:700;
            text-transform:uppercase; letter-spacing:.12em;
        }
        .section-title { color:#0F172A; font-size:2.1rem; font-weight:800; line-height:1.2; }
        .section-sub { color:#64748B; line-height:1.7; }
        .divider { width:48px; height:4px; background:var(--accent); border-radius:2px; }

        /* ── Badge ── */
        .badge {
            font-size:.72rem; font-weight:700; padding:.25rem .8rem;
            border-radius:999px; display:inline-block;
        }

        /* ── Image overlay ── */
        .img-overlay {
            position:relative; overflow:hidden; border-radius:1rem;
        }
        .img-overlay img {
            width:100%; height:100%; object-fit:cover;
            transition:transform .5s ease;
        }
        .img-overlay:hover img { transform:scale(1.05); }
        .img-overlay::after {
            content:''; position:absolute; inset:0;
            background:linear-gradient(to top, rgba(7,15,31,.6) 0%, transparent 50%);
        }

        /* ── Toast ── */
        .toast {
            position:fixed; top:1.25rem; right:1.25rem; z-index:9999;
            max-width:380px; border-radius:.75rem; padding:1rem 1.25rem;
            box-shadow:0 16px 40px rgba(0,0,0,.2);
            animation:toastIn .35s cubic-bezier(.34,1.56,.64,1);
        }
        @keyframes toastIn {
            from { opacity:0; transform:translateX(60px) scale(.9); }
            to   { opacity:1; transform:translateX(0) scale(1); }
        }

        /* ── Gradient text ── */
        .gradient-text {
            background:linear-gradient(135deg, #F59E0B, #FCD34D);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
            background-clip:text;
        }

        /* ── Footer ── */
        .footer-bg {
            background:var(--dark);
        }

        /* ── Mobile menu ── */
        #mobile-menu { display:none; }
        #mobile-menu.open { display:block; }

        /* ── Animations ── */
        @keyframes float {
            0%,100% { transform:translateY(0); }
            50%      { transform:translateY(-10px); }
        }
        .float-anim { animation:float 4s ease-in-out infinite; }

        /* ── Stats counter ── */
        .stat-num { font-size:2.5rem; font-weight:900; line-height:1; }
    </style>
    @yield('extra-styles')
</head>
<body class="bg-slate-50 antialiased">

    {{-- ── Toast notifications ── --}}
    @if(session('success'))
    <div class="toast bg-emerald-600 text-white flex items-start gap-3" id="toast-s">
        <i class="fas fa-check-circle text-xl mt-0.5 flex-shrink-0"></i>
        <span class="text-sm font-medium flex-1">{{ session('success') }}</span>
        <button onclick="this.closest('.toast').remove()" class="text-white/60 hover:text-white ml-1">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="toast bg-red-600 text-white flex items-start gap-3" id="toast-e">
        <i class="fas fa-exclamation-circle text-xl mt-0.5 flex-shrink-0"></i>
        <span class="text-sm font-medium flex-1">{{ session('error') }}</span>
        <button onclick="this.closest('.toast').remove()" class="text-white/60 hover:text-white ml-1">&times;</button>
    </div>
    @endif

    {{-- ── NAVBAR ── --}}
    <nav class="navbar sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-amber-400 to-amber-500 flex items-center justify-center shadow-lg">
                        <i class="fas fa-graduation-cap text-blue-900 text-sm"></i>
                    </div>
                    <span class="font-bold text-white text-lg">Reconversion<span class="text-amber-400"> Pro</span></span>
                </a>

                {{-- Desktop links --}}
                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('home') }}"          class="nav-link {{ request()->routeIs('home')       ? 'active':'' }}">Accueil</a>
                    <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services*')  ? 'active':'' }}">Services</a>
                    <a href="{{ route('courses.index') }}"  class="nav-link {{ request()->routeIs('courses*')   ? 'active':'' }}">Formations</a>
                    <a href="{{ route('resources.index') }}" class="nav-link {{ request()->routeIs('resources*') ? 'active':'' }}">Ressources</a>
                    <a href="{{ route('how-it-works') }}"   class="nav-link {{ request()->routeIs('how-it-works') ? 'active':'' }}">Comment ça marche</a>
                    <a href="{{ route('faq') }}"            class="nav-link {{ request()->routeIs('faq')         ? 'active':'' }}">FAQ</a>
                    <a href="{{ route('about') }}"          class="nav-link {{ request()->routeIs('about')      ? 'active':'' }}">À propos</a>
                </div>

                {{-- Auth --}}
                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-amber-400"><i class="fas fa-cog mr-1"></i>Admin</a>
                        @endif
                        <a href="{{ route('courses.my-enrollments') }}" class="nav-link">Mes formations</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="btn-outline text-sm py-2 px-4">Déconnexion</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Connexion</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-5">
                            <i class="fas fa-user-plus mr-2"></i>S'inscrire
                        </a>
                    @endauth
                </div>

                {{-- Burger --}}
                <button onclick="document.getElementById('mobile-menu').classList.toggle('open')"
                        class="lg:hidden text-white p-2 rounded-lg hover:bg-white/10">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="border-t border-white/10 bg-slate-900">
            <div class="px-4 py-4 space-y-1">
                @foreach([['home','Accueil'],['services.index','Services'],['courses.index','Formations'],['resources.index','Ressources'],['how-it-works','Comment ça marche'],['faq','FAQ'],['about','À propos'],['contact','Contact']] as [$r,$l])
                <a href="{{ route($r) }}" class="block text-slate-300 hover:text-white hover:bg-white/5 px-3 py-2.5 rounded-lg text-sm font-medium transition">{{ $l }}</a>
                @endforeach
                <div class="pt-3 border-t border-white/10 space-y-2">
                    @auth
                        <a href="{{ route('courses.my-enrollments') }}" class="block text-center btn-dark text-sm w-full justify-center">Mes formations</a>
                    @else
                        <a href="{{ route('login') }}"    class="block text-center btn-outline text-sm w-full justify-center">Connexion</a>
                        <a href="{{ route('register') }}" class="block text-center btn-primary text-sm w-full justify-center mt-2">S'inscrire</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ── CONTENT ── --}}
    <main>@yield('content')</main>

    {{-- ── FOOTER ── --}}
    <footer class="footer-bg mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 mb-12">

                <div class="md:col-span-4">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-amber-400 to-amber-500 flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-blue-900 text-sm"></i>
                        </div>
                        <span class="font-bold text-white text-lg">Reconversion<span class="text-amber-400"> Pro</span></span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed mb-5">
                        Votre partenaire de confiance pour une reconversion professionnelle réussie. Nous accompagnons les Camerounais vers de nouvelles opportunités de carrière.
                    </p>
                    <div class="flex gap-2.5">
                        @foreach([['fab fa-facebook-f','#'],['fab fa-linkedin-in','#'],['fab fa-whatsapp','#'],['fab fa-youtube','#']] as [$icon,$href])
                        <a href="{{ $href }}" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center text-slate-400 hover:bg-amber-400 hover:text-blue-900 transition text-sm">
                            <i class="{{ $icon }}"></i>
                        </a>
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-widest">Services</h4>
                    <ul class="space-y-2.5">
                        @foreach(['Reconversion','Transition','Développement','Organismes'] as $c)
                        <li><a href="{{ route('services.category', $c) }}" class="text-slate-400 hover:text-amber-400 text-sm transition">{{ $c }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-widest">Liens rapides</h4>
                    <ul class="space-y-2.5">
                        @foreach([['courses.index','Nos formations'],['appointments.create','Prendre RDV'],['resources.index','Ressources'],['about','À propos'],['contact','Contact']] as [$r,$l])
                        <li><a href="{{ route($r) }}" class="text-slate-400 hover:text-amber-400 text-sm transition">{{ $l }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-widest">Contact</h4>
                    <ul class="space-y-3.5">
                        @foreach([['fa-map-marker-alt','Paris, France'],['fa-phone','+237 658 631 693'],['fa-envelope','info@reconversionpro.cm'],['fa-clock','Lun – Ven : 8h – 18h']] as [$icon,$val])
                        <li class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-md bg-amber-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas {{ $icon }} text-amber-400 text-xs"></i>
                            </div>
                            <span class="text-slate-400 text-sm">{{ $val }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

            </div>

            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-3">
                <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} Reconversion Pro — Tous droits réservés</p>
                <div class="flex gap-5">
                    <a href="#" class="text-slate-500 hover:text-slate-300 text-xs transition">Conditions d'utilisation</a>
                    <a href="#" class="text-slate-500 hover:text-slate-300 text-xs transition">Confidentialité</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        // Auto-dismiss toasts
        setTimeout(() => {
            document.querySelectorAll('.toast').forEach(t => {
                t.style.transition='opacity .4s';
                t.style.opacity='0';
                setTimeout(()=>t.remove(), 400);
            });
        }, 5000);
    </script>
    @yield('extra-scripts')
</body>
</html>
