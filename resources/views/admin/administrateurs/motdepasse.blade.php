@extends('admin.layout')
@section('titre', 'Mot de passe')

@section('contenu')
<h1 class="h3 mb-3">Changer mon mot de passe</h1>
<form method="post" action="{{ route('admin.motdepasse') }}" class="card card-body shadow-sm" style="max-width:420px">
    @csrf @method('PUT')
    <div class="mb-2"><label class="form-label">Mot de passe actuel</label><input type="password" name="actuel" class="form-control" required></div>
    <div class="mb-2"><label class="form-label">Nouveau mot de passe</label><input type="password" name="nouveau" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Confirmation</label><input type="password" name="nouveau_confirmation" class="form-control" required></div>
    <button class="btn btn-primary">Enregistrer</button>
</form>
@endsection
