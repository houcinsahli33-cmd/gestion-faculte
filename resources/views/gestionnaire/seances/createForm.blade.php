@extends('modele.gestionnaire')
@section('title','Ajouter une séance')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Ajouter une séance</h1><p>Gestion académique · Vérifiez les informations du formulaire.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fa-form-panel fv4-legacy"><form action="{{route('createS',['cid'=>$c->id])}}" method="post">
        <div class="form-group row">
            <label for="fv4-field-1" class="col-sm-2 col-form-label">Intitulé du cours</label>
            <div class="col-sm-10">
                <input id="fv4-field-1" type="text" name="intitule" class="form-control" value="{{$c->intitule}}">
            </div>
        </div>

        <div class="form-group row">
            <label for="fv4-field-2" class="col-sm-2 col-form-label">ID Cours</label>
            <div class="col-sm-10">
                <input id="fv4-field-2" type="text" name="cours_id" class="form-control" value="{{$c->id}}">
            </div>
        </div>


        <div class="form-group row">
            <label for="fv4-field-3" class="col-sm-2 col-form-label">Date début</label>
            <div class="col-sm-10">
                <input id="fv4-field-3" type="datetime-local" name="date_debut" class="form-control">
            </div>
        </div>

        <div class="form-group row">
            <label for="fv4-field-4" class="col-sm-2 col-form-label">Date fin</label>
            <div class="col-sm-10">
                <input id="fv4-field-4" type="datetime-local" name="date_fin" class="form-control">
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
