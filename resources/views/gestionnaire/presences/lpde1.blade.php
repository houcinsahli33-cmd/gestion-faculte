@extends('modele.gestionnaire')
@section('title','Liste détaillée de présences par étudiant')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Liste détaillée de présences par étudiant</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>N° étudiant</th>
            <th>Créé le</th>
            <th>Mis à jour le</th>
            <th>Cours</th>
        </tr>
        </thead>
        <tbody>
        @foreach($etudiants as $e)
            <tr>
                <td>{{$e->id}}</td>
                <td>{{$e->nom}}</td>
                <td>{{$e->prenom}}</td>
                <td>{{$e->noet}}</td>
                <td>{{$e->created_at}}</td>
                <td>{{$e->updated_at}}</td>
                <td><a type="button" class="btn btn-info" href="{{route('lpde2',['eid'=>$e->id])}}">Consulter</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
