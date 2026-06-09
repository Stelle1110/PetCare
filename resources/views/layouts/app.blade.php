<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare - Sistem Informasi Klinik & Penitipan Hewan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; }
        .sidebar {
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: rgba(0,0,0,.85);
        }
        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
        }
        @media (max-width: 767.98px) {
            .sidebar { position: relative; min-height: auto; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand ms-3" href="{{ route('dashboard') }}">PetCare</a>

            <button class="navbar-toggler me-3" type="button" data-bs-toggle="collapse" data-bs-target="#topbarToggle">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="topbarToggle">
                <ul class="navbar-nav ms-auto me-3">
                    @auth
                        @if(Route::has('logout'))
                            <li class="nav-item">
                                <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-top').submit(); return false;">Logout</a>
                            </li>
                            <form id="logout-form-top" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <aside class="col-12 col-md-3 col-lg-2 bg-light sidebar p-3">
                <h5>Menu</h5>
                <ul class="nav nav-pills flex-column mb-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('owners.*') ? 'active' : '' }}" href="{{ route('owners.index') }}">Data Pemilik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pets.*') ? 'active' : '' }}" href="{{ route('pets.index') }}">Data Hewan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('medical-records.*') ? 'active' : '' }}" href="{{ route('medical-records.index') }}">Rekam Medis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('boarding-services.*') ? 'active' : '' }}" href="{{ route('boarding-services.index') }}">Penitipan Hewan</a>
                    </li>
                    @auth
                        @if(Route::has('logout'))
                            <li class="nav-item mt-2">
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
                                <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            </li>
                        @endif
                    @endauth
                    </ul>
                    <div class="bg-black/10 p-3 rounded-xl flex items-center gap-3 border border-white/5">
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
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Admin" class="w-10 h-10 rounded-full object-cover border-2 border-emerald-400">
                            <div>
                                <h4 class="text-sm font-semibold truncate w-36">Habib Admin</h4>
                                <p class="text-xs text-emerald-300">PetCare Operator</p>
                            </div>
                        @endauth
                    </div>
                </ul>
            </aside>

            <main class="col-12 col-md-9 col-lg-10 py-4">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>