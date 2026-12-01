@extends('modele.gestionnaire')
@section('title','Copier toutes les associations (etudiants)')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Copier toutes les associations (etudiants)</h1><p>Gestion académique · Vérifiez les informations du formulaire.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fa-form-panel fv4-legacy"><form action="{{route('copierAsso',['cid1'=>$cours1->id, 'cid2'=>$cours2->id])}}" method="post">
        <div class="form-group row">
            <label for="fv4-field-1" class="col-sm-2 col-form-label">Intitulé du premier cours</label>
            <div class="col-sm-10">
                <input id="fv4-field-1" type="text" name="intitule" class="form-control"  value="{{$cours1->intitule}}">
            </div>
        </div>

        <div class="form-group row">
            <label for="fv4-field-2" class="col-sm-2 col-form-label">Intitulé du cours auquel on y copie</label>
            <div class="col-sm-10">
                <input id="fv4-field-2" type="text" name="intitule" class="form-control"  value="{{$cours2->intitule}}">
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-10">
                <div class="fa-form-actions"><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Annuler</a><button type="submit" class="btn btn-info">Copier</button></div>
            </div>
        </div>

        @csrf
    </form></section>
@endsection
