@extends('layout')

@section('contenu')
<h1>Connexion</h1>

@if (isset($erreur))
    <div class="alert alert-danger">{{ $erreur }}</div>
@endif

<form method="post" action="<?= route('connexion') ?>" class="w-50">
    @csrf
    Mail : <input type="email" name="txtmail" class="form-control mb-2">
    Mot de passe : <input type="password" name="txtmdp" class="form-control mb-2">
    <input type="submit" value="Se connecter" class="btn btn-primary">
</form>
@endsection
