@extends('modele.public-faculte')
@section('title','Accueil')
@section('pageclass','home-page')
@section('content')
<section class="home-wrap">
<div class="home-copy"><h1>Bienvenue sur la plateforme<br>de gestion de faculté</h1><div class="accent"></div><p>Une solution intégrée pour gérer les étudiants, les enseignants, les cours et les absences de votre faculté.</p>
<div class="features">
@foreach(['users'=>'Étudiants','book'=>'Cours','calendar'=>'Séances','list'=>'Absences'] as $icon=>$label)
<div><span><svg class="ico"><use href="#i-{{ $icon }}"/></svg></span><strong>{{ $label }}</strong></div>
@endforeach
</div><div class="actions"><a class="btn primary" href="{{ route('login') }}"><svg class="ico"><use href="#i-login"/></svg>Se connecter</a><a class="btn outline" href="{{ route('register') }}"><svg class="ico"><use href="#i-add"/></svg>Créer un compte</a></div></div>
<div class="home-roles">
@foreach([['shield','Administrateur','Gestion des utilisateurs, validation des comptes et gestion des cours.'],['users','Gestionnaire','Gestion des étudiants, des séances et des affectations aux cours.'],['cap','Enseignant','Suivi des cours, pointage et listes de présences.']] as $role)
<a class="role-glass" href="{{ route('login') }}"><svg class="ico"><use href="#i-{{ $role[0] }}"/></svg><h2>{{ $role[1] }}</h2><p>{{ $role[2] }}</p><span class="arrow"><svg class="ico"><use href="#i-arrow"/></svg></span></a>
@endforeach
</div></section>
@endsection
