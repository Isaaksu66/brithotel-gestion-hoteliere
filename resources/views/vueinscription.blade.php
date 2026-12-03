@extends('layout')

@section('contenu')
<h1>Creer un compte</h1>

@if (isset($erreur))
    <div class="alert alert-danger">{{ $erreur }}</div>
@endif

<form method="post" action="<?= route('inscription') ?>" class="w-50">
    @csrf
    Nom : <input type="text" name="txtnom" class="form-control mb-2">
    Mail : <input type="email" name="txtmail" class="form-control mb-2">
    Mot de passe : <input type="password" name="txtmdp" class="form-control mb-2">
    Confirmer le mot de passe : <input type="password" name="txtmdp2" class="form-control mb-2">
    <input type="submit" value="Creer" class="btn btn-primary">
</form>
@endsection
