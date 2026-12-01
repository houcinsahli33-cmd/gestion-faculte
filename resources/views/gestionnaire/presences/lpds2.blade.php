@extends('modele.gestionnaire')
@section('title','Liste détaillée de présences par séance')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE</span><h1>Liste détaillée de présences par séance</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><h6><strong>Cours - {{$cours->intitule}}</strong></h6>
    
    <div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Cours ID</th>
            <th>Date de début</th>
            <th>Date de fin</th>
            <th>Etudiants</th>
        </tr>
        </thead>
        <tbody>
        @foreach($seances as $seance)
            <tr>
                <td>{{$seance->id}}</td>
                <td>{{$seance->cours_id}}</td>
                <td>{{$seance->date_debut}}</td>
                <td>{{$seance->date_fin}}</td>
                <td><a type="button" class="btn btn-info" href="{{route('lpds3',['sid'=>$seance->id, 'cid'=>$cours->id])}}">Consulter</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
