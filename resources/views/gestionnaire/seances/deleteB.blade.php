@extends('modele.gestionnaire')
@section('title','Supprimer une séance')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Supprimer une séance</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><h6><strong>Cours - {{$cours->intitule}}</strong></h6>
    
    <div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>CoursID</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Supprimer</th>
        </tr>
        </thead>
        <tbody>
        @foreach($seances as $s)
            <tr>
                <td>{{$s->id}}</td>
                <td>{{$s->cours_id}}</td>
                <td>{{$s->date_debut}}</td>
                <td>{{$s->date_fin}}</td>
                <td><a type="button" class="btn btn-info" href="{{route('deleteSeanceC',['sid'=>$s->id])}}">DELETE</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
