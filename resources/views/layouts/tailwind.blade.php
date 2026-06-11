<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
    <script>
        // Check for dark mode preference
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 flex h-screen overflow-hidden transition-colors duration-300">

    <aside class="w-68 bg-[#0D875B] text-white flex flex-col justify-between p-5 shadow-xl shrink-0 transition-colors duration-300">
        <div>
            <div class="flex items-center gap-3 px-2 py-4 mb-6 border-b border-white/10">
                <div class="bg-white/20 p-2.5 rounded-xl backdrop-blur-md shadow-inner">
                    <i class="fa-solid fa-paw text-2xl text-amber-300"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-wide">PETCARE</h1>
                    <p class="text-xs text-emerald-100/80">Klinik & Penitipan</p>
                </div>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-[#fba91a] text-slate-900 font-bold shadow-md' : 'text-emerald-50' }} rounded-xl transition-all hover:translate-x-1">
                    <i class="fa-solid fa-chart-pie text-lg"></i> Dashboard
                </a>
                <a href="{{ route('owners.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('owners.*') ? 'bg-[#fba91a] text-slate-900 font-bold shadow-md' : 'text-emerald-50' }} hover:bg-white/10 rounded-xl transition-all hover:translate-x-1">
                    <i class="fa-solid fa-users text-lg"></i> Pemilik (Owners)
                </a>
                <a href="{{ route('pets.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('pets.*') ? 'bg-[#fba91a] text-slate-900 font-bold shadow-md' : 'text-emerald-50' }} hover:bg-white/10 rounded-xl transition-all hover:translate-x-1">
                    <i class="fa-solid fa-dog text-lg"></i> Hewan (Pets)
                </a>
                <a href="{{ route('medical-records.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('medical-records.*') ? 'bg-[#fba91a] text-slate-900 font-bold shadow-md' : 'text-emerald-50' }} hover:bg-white/10 rounded-xl transition-all hover:translate-x-1">
                    <i class="fa-solid fa-notes-medical text-lg"></i> Rekam Medis
                </a>
                <a href="{{ route('boarding-services.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('boarding-services.*') ? 'bg-[#fba91a] text-slate-900 font-bold shadow-md' : 'text-emerald-50' }} hover:bg-white/10 rounded-xl transition-all hover:translate-x-1">
                    <i class="fa-solid fa-hotel text-lg"></i> Penitipan (Boarding)
                </a>
            </nav>
        </div>

        <div class="space-y-2">
            <a href="{{ route('profile.edit') }}" class="bg-black/10 p-3 rounded-xl flex items-center gap-3 border border-white/5 hover:bg-black/20 transition-colors cursor-pointer">
                @auth
                    @php $u = auth()->user(); @endphp
                    @if($u->profile_photo)
                        <img src="{{ asset('storage/' . $u->profile_photo) }}" alt="Admin" class="w-10 h-10 rounded-full object-cover border-2 border-emerald-400">
                    @else
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Admin" class="w-10 h-10 rounded-full object-cover border-2 border-emerald-400">
                    @endif

                    <div>
                        <h4 class="text-sm font-semibold truncate w-36">{{ $u->name }}</h4>
                        <p class="text-xs text-emerald-300">PetCare Operator</p>
                    </div>
                @else
                    @php 
                        $demoPhoto = session('demo_profile_photo');
                        $demoName = session('demo_name', 'Habib Admin');
                    @endphp
                    @if($demoPhoto)
                        <img src="{{ asset('storage/' . $demoPhoto) }}" alt="Admin" class="w-10 h-10 rounded-full object-cover border-2 border-orange-300">
                    @else
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Admin" class="w-10 h-10 rounded-full object-cover border-2 border-orange-300">
                    @endif
                    <div>
                        <h4 class="text-sm font-semibold truncate w-36">{{ $demoName }}</h4>
                        <p class="text-xs text-emerald-200">PetCare Operator</p>
                    </div>
                @endauth
            </a>

            @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 bg-red-500/20 hover:bg-red-500/40 text-red-100 hover:text-white rounded-xl transition-all text-sm font-semibold border border-red-400/20 hover:border-red-400/40">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
                </button>
            </form>
            @endauth
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-y-auto">
        <header class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 px-8 py-4 flex justify-between items-center shrink-0 transition-colors duration-300">
            <div>
                <h2 class="text-xl font-bold text-slate-800 dark:text-slate-100">@yield('page-title', 'Dashboard')</h2>
                <p class="text-sm text-slate-400 dark:text-slate-400">@yield('page-subtitle')</p>
            </div>
            <div class="flex items-center gap-4">
                <!-- Dark Mode Toggle -->
                <button onclick="toggleDarkMode()" class="relative bg-slate-100 dark:bg-slate-700 p-2.5 rounded-full text-slate-500 dark:text-amber-400 hover:text-emerald-500 transition-colors cursor-pointer flex items-center justify-center">
                    <i class="fa-solid fa-moon dark:hidden"></i>
                    <i class="fa-solid fa-sun hidden dark:block"></i>
                </button>
                <div class="relative bg-slate-100 dark:bg-slate-700 p-2 rounded-full text-slate-500 dark:text-slate-400 hover:text-orange-500 transition-colors cursor-pointer">
                    <i class="fa-solid fa-bell"></i>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </div>
                <div class="text-right hidden sm:block">
                    <p class="text-xs text-slate-400">@yield('page-date', now()->format('l, j F Y'))</p>
                </div>
            </div>
        </header>
        <script>
            function toggleDarkMode() {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        </script>

        <div class="p-8">
            @if(session('success'))
                <div class="bg-emerald-100 text-emerald-800 p-4 rounded-xl mb-4 text-sm font-semibold">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-rose-100 text-rose-800 p-4 rounded-xl mb-4 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

</body>
</html>
