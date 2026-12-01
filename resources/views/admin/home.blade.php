@extends('modele.admin')
@section('title', 'Tableau de bord')
@section('content')
@php
$groups = \App\Models\User::query()->selectRaw('type, COUNT(*) as total')->groupBy('type')->pluck('total','type');
$total = (int) $groups->sum(); $admins = (int)($groups['admin'] ?? 0); $teachers = (int)($groups['enseignant'] ?? 0); $managers = (int)($groups['gestionnaire'] ?? 0); $pending = (int)($groups['null'] ?? 0); $other = $total-$admins-$teachers-$managers-$pending;
$courses = \App\Models\Cours::count();
$recent = \App\Models\Cours::query()->whereNotNull('updated_at')->orderByDesc('updated_at')->limit(4)->get();
$stats = [['Utilisateurs',$total,'users','blue','usersList','Voir la liste'],['Cours',$courses,'book','green','coursList','Gérer les cours'],['Enseignants',$teachers,'cap','purple','enseignantList','Voir les enseignants'],['Gestionnaires',$managers,'settings','gold','gestionnaireList','Voir les gestionnaires']];
$distribution = [['Administrateurs',$admins,'#0796f5'],['Gestionnaires',$managers,'#11a85a'],['Enseignants',$teachers,'#9238f5'],['En attente',$pending,'#ffbf14'],['Autres comptes',$other,'#94a3b8']];
$gradient = []; $cursor = 0; foreach($distribution as $d){ if($d[1] > 0 && $total > 0){$end=$cursor+100*$d[1]/$total;$gradient[]=$d[2].' '.$cursor.'% '.$end.'%';$cursor=$end;}} $ring = $gradient ? 'conic-gradient('.implode(',',$gradient).')' : '#e2e8f0';
@endphp
<section class="fa-hero"><div><h1>Bienvenue, {{ auth()->user()->nom }} !</h1><p>Vous êtes connecté à l’espace Administrateur.<br>Gérez les utilisateurs et les cours de la plateforme.</p></div></section>
<div class="fa-stats">@foreach($stats as $s)<article class="fa-stat {{ $s[3] }}"><div class="fa-stat-top"><span class="fa-stat-icon"><svg class="fa-icon"><use href="#fa-{{ $s[2] }}"/></svg></span><div><strong>{{ $s[0] }}</strong><b>{{ $s[1] }}</b></div><svg class="fa-icon fa-stat-watermark" aria-hidden="true"><use href="#fa-{{ $s[2] }}"/></svg></div><a href="{{ route($s[4]) }}">{{ $s[5] }} →</a></article>@endforeach</div>
<div class="fa-dash-grid"><section class="fa-panel"><h2><svg class="fa-icon" aria-hidden="true"><use href="#fa-chart"/></svg> Répartition des comptes</h2><div class="fa-chart-wrap"><div class="fa-donut" style="background:{{ $ring }}"><div><b>{{ $total }}</b><span>comptes</span></div></div><div class="fa-legend">@foreach($distribution as $d)<div><i style="background:{{ $d[2] }}"></i><span>{{ $d[0] }}</span><strong>{{ $d[1] }} ({{ $total ? round(100*$d[1]/$total) : 0 }} %)</strong></div>@endforeach</div></div></section><section class="fa-panel"><h2><svg class="fa-icon" aria-hidden="true"><use href="#fa-calendar"/></svg> Dernières activités</h2><p class="fa-muted fa-small">Derniers cours créés ou mis à jour</p><div class="fa-activity">@forelse($recent as $c)<div><span class="fa-activity-icon"><svg class="fa-icon" aria-hidden="true"><use href="#fa-book"/></svg></span><a href="{{ route('editCours2',['cid'=>$c->id]) }}">{{ $c->intitule }}</a><time>{{ $c->updated_at->format('d/m/Y H:i') }}</time></div>@empty<p class="fa-empty">Aucun cours enregistré pour le moment.</p>@endforelse</div><a class="fa-btn fa-secondary" href="{{ route('createCoursForm') }}">Ajouter un cours</a></section></div>

@endsection
