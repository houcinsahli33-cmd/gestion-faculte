@extends('modele.gestionnaire')
@section('title','Modifier un étudiant')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Modifier un étudiant</h1><p>Gestion académique · Vérifiez les informations du formulaire.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fa-form-panel fv4-legacy"><form action="{{route('editEtu3',['eid'=>$etudiant->id])}}" method="post">
        <div class="form-group row">
            <label for="fv4-field-1" class="col-sm-2 col-form-label">Nom</label>
            <div class="col-sm-10">
                <input id="fv4-field-1" type="text" name="nom" class="form-control" value="{{$etudiant->nom}}">
            </div>
        </div>
        <div class="form-group row">
            <label for="fv4-field-2" class="col-sm-2 col-form-label">Prénom</label>
            <div class="col-sm-10">
                <input id="fv4-field-2" type="text" name="prenom" class="form-control"  value="{{$etudiant->prenom}}">
            </div>
        </div>

        <div class="form-group row">
            <label for="fv4-field-3" class="col-sm-2 col-form-label">Numéro étudiant</label>
            <div class="col-sm-10">
                <input id="fv4-field-3" type="text" name="noet" class="form-control" value="{{$etudiant->noet}}">
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-10">
                <div class="fa-form-actions"><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Annuler</a><button type="submit" class="btn btn-info">Modifier</button></div>
            </div>
        </div>

        @csrf
    </form></section>
@endsection
