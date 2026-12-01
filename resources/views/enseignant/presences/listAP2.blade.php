@extends('modele.enseignant')
@section('title','Séances')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE ENSEIGNANT</span><h1>Séances</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('enseignantHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><h6><strong>Cours - {{$cours->intitule}}</strong></h6>
    <div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>CoursID</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Présents</th>
            <th>Absents</th>
        </tr>
        </thead>
        <tbody>
        @foreach($seances as $s)
            <tr>
                <td>{{$s->id}}</td>
                <td>{{$s->cours_id}}</td>
                <td>{{$s->date_debut}}</td>
                <td>{{$s->date_fin}}</td>
                <td><a type="button" class="btn btn-info" href="{{route('listP',['sid'=>$s->id])}}">Consulter</a></td>
                <td><a type="button" class="btn btn-info" href="{{route('listA',['sid'=>$s->id, 'cid'=>$cours->id])}}">Consulter</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
