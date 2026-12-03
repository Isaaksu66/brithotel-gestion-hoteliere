<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Brit Hotel</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/feather.min.js"></script>
</head>
<body>

<!-- menu -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= route('accueil') ?>"><img src="images/logo.png" height="40"></a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="<?= route('accueil') ?>">Les hotels</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= route('hotel') ?>">Fiche hotel</a></li>
            @if (session('client_id') != null)
                <li class="nav-item"><a class="nav-link" href="<?= route('reservation') ?>">Reserver</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('mesreservations') ?>">Mes reservations</a></li>
            @endif
        </ul>
        <ul class="navbar-nav">
            @if (session('client_id') != null)
                <li class="nav-item"><span class="navbar-text me-3">Bonjour {{ session('client_nom') }}</span></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('deconnexion') ?>">Deconnexion</a></li>
            @else
                <li class="nav-item"><a class="nav-link" href="<?= route('connexion') ?>">Connexion</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('inscription') ?>">Creer un compte</a></li>
            @endif
        </ul>
    </div>
</nav>

<div class="container mt-4">
    @yield('contenu')
</div>

</body>
</html>
