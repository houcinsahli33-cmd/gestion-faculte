@extends('modele.gestionnaire')
@section('title','Supprimer un étudiant')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Supprimer un étudiant</h1><p>Gestion académique · Vérifiez les informations du formulaire.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fa-form-panel fv4-legacy fv4-danger"><div class="fv4-warning">Cette action est définitive. Vérifiez les informations avant de confirmer.</div>
    
    

    
    <form method="post" action="{{route('delete3',['eid'=>$etudiant->id])}}">
        <div class="form-group row">
            <label for="fv4-field-1" class="col-sm-2 col-form-label">Nom</label>
            <div class="col-sm-10">
                <input id="fv4-field-1" type="text" name="nom" class="form-control" value="{{$etudiant->nom}}">
            </div>
        </div>
        <div class="form-group row">
            <label for="fv4-field-2" class="col-sm-2 col-form-label">Prénom</label>
            <div class="col-sm-10">
                <input id="fv4-field-2" type="text" name="prenom" class="form-control" value="{{$etudiant->prenom}}">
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
                <div class="fa-form-actions"><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Annuler</a><button type="submit" class="btn btn-info fv4-red">Supprimer</button></div>
            </div>
        </div>

        @csrf
    </form></section>
@endsection
