@extends('modele.gestionnaire')
@section('title','Supprimer une séance')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Supprimer une séance</h1><p>Gestion académique · Vérifiez les informations du formulaire.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fa-form-panel fv4-legacy fv4-danger"><div class="fv4-warning">Cette action est définitive. Vérifiez les informations avant de confirmer.</div>
    
    



    
    <form action="{{route('deleteSeanceD',['sid'=>$seance->id])}}" method="post">

        <div class="form-group row">
            <label for="fv4-field-1" class="col-sm-2 col-form-label">ID Cours</label>
            <div class="col-sm-10">
                <input id="fv4-field-1" type="text" name="cours_id" class="form-control" value="{{$seance->cours_id}}">
            </div>
        </div>


        <div class="form-group row">
            <label for="fv4-field-2" class="col-sm-2 col-form-label">Date début</label>
            <div class="col-sm-10">
                <input id="fv4-field-2" type="datetime-local" name="date_debut" class="form-control"value="{{ \Carbon\Carbon::parse($seance->date_debut)->format('Y-m-d\TH:i') }}">
            </div>
        </div>

        <div class="form-group row">
            <label for="fv4-field-3" class="col-sm-2 col-form-label">Date fin</label>
            <div class="col-sm-10">
                <input id="fv4-field-3" type="datetime-local" name="date_fin" class="form-control" value="{{ \Carbon\Carbon::parse($seance->date_fin)->format('Y-m-d\TH:i') }}">
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-10">
                <div class="fa-form-actions"><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Annuler</a><button type="submit" class="btn btn-info">DELETE</button></div>
            </div>
        </div>

        @csrf
    </form></section>
@endsection
