<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'Back-office') · Brit Hotel</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
    <style>
        body { background: #f4f6f9; }
        .sidebar { width: 240px; min-height: 100vh; background: #1f2937; }
        .sidebar a { color: #cbd5e1; text-decoration: none; display: block; padding: .6rem 1.2rem; border-radius: .4rem; }
        .sidebar a:hover, .sidebar a.active { background: #374151; color: #fff; }
        .carte-stat { border: 0; border-left: 4px solid #0d6efd; }
        .barre { background: #0d6efd; border-radius: .3rem .3rem 0 0; min-height: 2px; }
        @media (max-width: 768px) { .sidebar { width: 100%; min-height: auto; } }
    </style>
</head>
<body>
<div class="d-md-flex">
    <nav class="sidebar p-3 text-white">
        <div class="mb-4 px-2">
            <div class="fw-bold fs-5">Brit Hotel</div>
            <small class="text-secondary">Back-office</small>
        </div>
        @php($r = request()->route()?->getName() ?? '')
        <a href="{{ route('admin.tableau') }}" class="{{ $r === 'admin.tableau' ? 'active' : '' }}">Tableau de bord</a>
        <a href="{{ route('admin.reservations.index') }}" class="{{ str_starts_with($r, 'admin.reservations') ? 'active' : '' }}">Réservations</a>
        <a href="{{ route('admin.hotels.index') }}" class="{{ str_starts_with($r, 'admin.hotels') ? 'active' : '' }}">{{ $admin->estAdmin() ? 'Hôtels' : 'Mon hôtel' }}</a>
        <a href="{{ route('admin.clients.index') }}" class="{{ str_starts_with($r, 'admin.clients') ? 'active' : '' }}">Clients</a>
        @if ($admin->estAdmin())
            <a href="{{ route('admin.comptes.index') }}" class="{{ str_starts_with($r, 'admin.comptes') ? 'active' : '' }}">Comptes & accès</a>
        @endif
        <hr class="border-secondary">
        <div class="px-2 small text-secondary mb-2">
            {{ $admin->nom }}<br>
            <span class="badge {{ $admin->estAdmin() ? 'bg-danger' : 'bg-info text-dark' }}">{{ $admin->role }}</span>
            @if ($admin->hotel) <span class="d-block mt-1">{{ $admin->hotel->nom }}</span> @endif
        </div>
        <a href="{{ route('admin.motdepasse') }}">Mot de passe</a>
        <form method="post" action="{{ route('admin.deconnexion') }}">
            @csrf
            <button class="btn btn-link text-start w-100 px-3" style="color:#cbd5e1;text-decoration:none">Déconnexion</button>
        </form>
        <a href="{{ route('accueil') }}" class="small mt-3">← Voir le site public</a>
    </nav>

    <main class="flex-grow-1 p-4">
        @if (session('succes'))
            <div class="alert alert-success">{{ session('succes') }}</div>
        @endif
        @if (session('erreur'))
            <div class="alert alert-danger">{{ session('erreur') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('contenu')
    </main>
</div>
</body>
</html>
