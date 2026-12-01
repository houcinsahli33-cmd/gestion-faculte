@extends('modele.gestionnaire')
@section('title','Ajouter un étudiant')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Ajouter un étudiant</h1><p>Gestion académique · Vérifiez les informations du formulaire.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fa-form-panel fv4-legacy"><form action="{{route('createEtudiant')}}" method="post">
        <div class="form-group row">
            <label for="fv4-field-1" class="col-sm-2 col-form-label">Nom</label>
            <div class="col-sm-10">
                <input id="fv4-field-1" type="text" name="nom" class="form-control" placeholder="Nom"  value="{{old('nom')}}">
            </div>
        </div>
        <div class="form-group row">
            <label for="fv4-field-2" class="col-sm-2 col-form-label">Prénom</label>
            <div class="col-sm-10">
                <input id="fv4-field-2" type="text" name="prenom" class="form-control" placeholder="Prénom" value="{{old('prenom')}}">
            </div>
        </div>

        <div class="form-group row">
            <label for="fv4-field-3" class="col-sm-2 col-form-label">Numéro étudiant</label>
            <div class="col-sm-10">
                <input id="fv4-field-3" type="text" name="noet" class="form-control" placeholder="Numéro étudiant">
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-10">
                <div class="fa-form-actions"><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Annuler</a><button type="submit" class="btn btn-info">Ajouter</button></div>
            </div>
        </div>

        @csrf
    </form></section>
@endsection
