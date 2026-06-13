<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        #sidebar { transition: transform .25s ease; }
        #overlay  { transition: opacity .25s ease; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

{{-- ── Overlay mobile ── --}}
<div id="overlay" class="fixed inset-0 bg-black/50 z-30 hidden opacity-0 lg:hidden"
     onclick="closeSidebar()"></div>

{{-- ── SIDEBAR ── --}}
<aside id="sidebar"
       class="fixed top-0 left-0 h-full w-64 bg-slate-900 text-white z-40 flex flex-col
              -translate-x-full lg:translate-x-0">

    {{-- Logo --}}
    <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 bg-amber-400 rounded-lg flex items-center justify-center">
                <i class="fas fa-graduation-cap text-blue-900 text-sm"></i>
            </div>
            <div>
                <p class="font-bold text-white text-sm leading-none">Reconversion</p>
                <p class="text-amber-400 text-xs font-semibold">Admin Panel</p>
            </div>
        </div>
        <button onclick="closeSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1">
            <i class="fas fa-times"></i>
        </button>
    </div>

    {{-- User --}}
    <div class="px-6 py-4 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-amber-400 rounded-full flex items-center justify-center font-bold text-blue-900 text-sm">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-white text-sm font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-slate-400 text-xs">Administrateur</p>
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
        @php
        $links = [
            ['admin.dashboard',    'fa-tachometer-alt', 'Tableau de bord', 'admin.dashboard'],
            ['admin.appointments', 'fa-calendar-alt',   'Rendez-vous',     'admin.appointments*'],
            ['admin.enrollments',  'fa-user-graduate',  'Inscriptions',    'admin.enrollments*'],
            ['admin.courses',      'fa-book',           'Formations',      'admin.courses*'],
            ['admin.services',     'fa-briefcase',      'Services',        'admin.services*'],
            ['admin.resources',    'fa-file-alt',       'Ressources',      'admin.resources*'],
            ['admin.users',        'fa-users',          'Utilisateurs',    'admin.users*'],
        ];
        @endphp
        @foreach($links as [$route, $icon, $label, $pattern])
        <a href="{{ route($route) }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs($pattern) ? 'bg-amber-400 text-slate-900' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fas {{ $icon }} w-4 text-center"></i>
            <span>{{ $label }}</span>
        </a>
        @endforeach
    </nav>

    {{-- Footer --}}
    <div class="px-3 py-4 border-t border-white/10 space-y-0.5">
        <a href="{{ route('home') }}" target="_blank"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-slate-400 hover:text-white hover:bg-white/10 transition">
            <i class="fas fa-external-link-alt w-4 text-center"></i>
            <span>Voir le site</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-slate-400 hover:text-red-400 hover:bg-red-400/10 transition">
                <i class="fas fa-sign-out-alt w-4 text-center"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</aside>

{{-- ── MAIN ── --}}
<div class="lg:ml-64 min-h-screen flex flex-col">

    {{-- Topbar --}}
    <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between sticky top-0 z-20">
        <div class="flex items-center gap-3">
            {{-- Hamburger --}}
            <button onclick="openSidebar()"
                    class="lg:hidden w-9 h-9 flex items-center justify-center rounded-lg hover:bg-slate-100 transition">
                <i class="fas fa-bars text-slate-600"></i>
            </button>
            <h1 class="font-bold text-slate-800 text-base sm:text-lg">@yield('title')</h1>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-400 hidden sm:block">{{ now()->format('d/m/Y') }}</span>
            <div class="w-8 h-8 bg-amber-400 rounded-full flex items-center justify-center font-bold text-blue-900 text-xs">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main class="flex-1 p-4 sm:p-6">

        {{-- Messages --}}
        @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 mb-5">
            <i class="fas fa-check-circle text-emerald-500"></i>
            <span class="text-sm font-medium flex-1">{{ session('success') }}</span>
            <button onclick="this.closest('div').remove()" class="text-emerald-400 hover:text-emerald-600">&times;</button>
        </div>
        @endif
        @if(session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-5">
            <i class="fas fa-exclamation-circle text-red-500"></i>
            <span class="text-sm font-medium flex-1">{{ session('error') }}</span>
            <button onclick="this.closest('div').remove()" class="text-red-400 hover:text-red-600">&times;</button>
        </div>
        @endif
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-5">
            <p class="font-semibold text-sm mb-1"><i class="fas fa-exclamation-triangle mr-1"></i>Erreurs :</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    function openSidebar() {
        const s = document.getElementById('sidebar');
        const o = document.getElementById('overlay');
        s.classList.remove('-translate-x-full');
        o.classList.remove('hidden');
        setTimeout(() => o.classList.remove('opacity-0'), 10);
    }
    function closeSidebar() {
        const s = document.getElementById('sidebar');
        const o = document.getElementById('overlay');
        s.classList.add('-translate-x-full');
        o.classList.add('opacity-0');
        setTimeout(() => o.classList.add('hidden'), 250);
    }
</script>

</body>
</html>
