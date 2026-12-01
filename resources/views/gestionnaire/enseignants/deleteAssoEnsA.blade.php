@extends('modele.gestionnaire')
@section('title','Suppression Association Enseignant-Cours')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Suppression Association Enseignant-Cours</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>To dessociate</th>
        </tr>
        </thead>
        <tbody>
        @foreach($enseignants as $e)
            <tr>
                <td>{{$e->id}}</td>
                <td>{{$e->nom}}</td>
                <td>{{$e->prenom}}</td>
                <td><a type="button" class="btn btn-info" href="{{route('listEnsDeCoursB',['eid'=>$e->id])}}">Dessociate</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
