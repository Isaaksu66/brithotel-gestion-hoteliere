<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · Back-office Brit Hotel</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center" style="min-height:100vh">
<div class="container" style="max-width:420px">
    <div class="card shadow">
        <div class="card-body p-4">
            <h1 class="h4 mb-1">Back-office Brit Hotel</h1>
            <p class="text-muted small mb-4">Espace réservé aux administrateurs et gérants</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form method="post" action="{{ route('admin.connexion') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="mail">Adresse mail</label>
                    <input type="email" name="mail" id="mail" class="form-control" value="{{ old('mail') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="motpasse">Mot de passe</label>
                    <input type="password" name="motpasse" id="motpasse" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Se connecter</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
