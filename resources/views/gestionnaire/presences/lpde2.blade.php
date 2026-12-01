@extends('modele.gestionnaire')
@section('title','Liste détaillée de présences par étudiant')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Liste détaillée de présences par étudiant</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><h6><strong>Etudiant - {{$e->nom}}</strong></h6>
    
    <div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Intitulé</th>
            <th>Nb de séances</th>
            <th>Présences</th>
            <th>Absences</th>
        </tr>
        </thead>
        <tbody>
        @foreach($cours as $c)
            <tr>
                <td>{{$c->id}}</td>
                <td>{{$c->intitule}}</td>
                <td>{{$c->seance->count()}}</td>
                <td>{{$e->seances->where('cours_id',$c->id)->count()}}</td>
                <td>{{$c->seance->count() - $e->seances->where('cours_id',$c->id)->count()}}</td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
