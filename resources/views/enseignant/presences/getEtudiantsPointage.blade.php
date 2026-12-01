@extends('modele.enseignant')
@section('title','Pointage')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE ENSEIGNANT</span><h1>Pointage</h1><p>Gestion académique · Consultez les informations et les actions disponibles.</p></div><a class="fa-btn fa-secondary" href="{{ route('enseignantHome') }}">Tableau de bord</a></div>
<section class="fa-panel fv4-legacy fv4-list"><h6><strong>Cours - {{$cours->intitule}} | Séance ID - {{$seance->id}}</strong></h6>

    <div class="fa-table-scroll"><table class="table table-sm table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>N° étudiant</th>
            <th>État actuel</th><th>Présent</th>
            <th>Absent</th>
        </tr>
        </thead>
        <tbody>
        @foreach($etudiants as $e)
            <tr>
                <td>{{$e->id}}</td>
                <td>{{$e->nom}}</td>
                <td>{{$e->prenom}}</td>
                <td>{{$e->noet}}</td><td><span class="fa-role {{ $seance->etudiants->contains($e->id) ? 'role-gestionnaire' : 'role-null' }}">{{ $seance->etudiants->contains($e->id) ? 'Présent' : 'Non pointé / absent' }}</span></td>
                <td>
                    <form action="{{route('pointage',['eid'=>$e->id, 'sid'=>$seance->id])}}" method="post">
                        <div class="form-group row">
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-info fv4-green" name="Présent">Présent</button>
                            </div>
                        </div>
                        @csrf
                    </form>
                </td>
                <td>
                    <form action="{{route('pointage',['eid'=>$e->id, 'sid'=>$seance->id])}}" method="post">
                        <div class="form-group row">
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-info fv4-red" name="Absent">Absent</button>
                            </div>
                        </div>
                        @csrf
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div></section>
@endsection
