@extends('modele.gestionnaire')
@section('title','Retirer une affectation')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Retirer une affectation</h1><p>Gestion académique · Vérifiez les informations du formulaire.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fa-form-panel fv4-legacy fv4-danger"><div class="fv4-warning">Cette action est définitive. Vérifiez les informations avant de confirmer.</div>
    
    

    
    <form action="{{route('deleteAssoEns',['eid'=>$e->id,'cid'=>$c->id])}}" method="post">
        <div class="form-group row">
            <label for="fv4-field-1" class="col-sm-2 col-form-label">Nom de l'enseignant</label>
            <div class="col-sm-10">
                <input id="fv4-field-1" type="text" name="nom" class="form-control" value="{{$e->nom}}">
            </div>
        </div>
        <div class="form-group row">
            <label for="fv4-field-2" class="col-sm-2 col-form-label">Intitulé du cours</label>
            <div class="col-sm-10">
                <input id="fv4-field-2" type="text" name="intitule" class="form-control" value="{{$c->intitule}}">
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-10">
                <div class="fa-form-actions"><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Annuler</a><button type="submit" class="btn btn-info">Dessociate</button></div>
            </div>
        </div>

        @csrf
    </form></section>
@endsection
