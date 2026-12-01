@extends('modele.enseignant')
@section('title','Cours')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE ENSEIGNANT</span><h1>Cours</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('enseignantHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Intitulé</th>
            <th>Etudiants</th>
        </tr>
        </thead>
        <tbody>
        @foreach($cours as $c)
            <tr>
                <td>{{$c->id}}</td>
                <td>{{$c->intitule}}</td>
                <td><a type="button" class="btn btn-info" href="{{route('etudiants', ['cid'=>$c->id])}}">Consulter</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
