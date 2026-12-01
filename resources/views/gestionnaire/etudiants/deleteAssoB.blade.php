@extends('modele.gestionnaire')
@section('title','Retirer un étudiant du cours')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Retirer un étudiant du cours</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><h6><strong>Déssociation de l'étudiant {{$e->nom}} à un cours</strong></h6>

    <div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Intitulé</th>
            <th>To dessociate</th>
        </tr>
        </thead>
        <tbody>
        @foreach($cours as $c)
            <tr>
                <td>{{$c->id}}</td>
                <td>{{$c->intitule}}</td>
                <td><a type="button" class="btn btn-info" href="{{route('deleteEtuAssoC',['eid'=>$e->id,'cid'=>$c->id])}}">Dessociate</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
