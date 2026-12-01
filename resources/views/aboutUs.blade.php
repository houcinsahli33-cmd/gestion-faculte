@extends('modele.public-faculte')
@section('title','À propos')
@section('pageclass','about-page')
@section('content')
<section class="about-wrap"><div class="about-title"><h1>À propos de nous</h1><p>Découvrez l'objectif de notre plateforme et les acteurs qui la gèrent.</p></div><div class="about-panel"><div class="intro"><div class="illustration"><svg class="ico"><use href="#i-cap"/></svg><svg class="ico books"><use href="#i-book"/></svg></div><div><h2>Gestion de Faculté</h2><p>Ce site a pour but de dématérialiser la gestion des présences des étudiants aux séances de cours. Il permet de centraliser et de simplifier les opérations liées aux étudiants, aux cours, aux séances et aux présences.</p><div class="note"><svg class="ico"><use href="#i-users"/></svg>Trois acteurs : <strong>Administrateur – Gestionnaire – Enseignant.</strong></div></div></div>
<div class="about-roles">
@foreach([['shield','Administrateur','blue',['Gestion des utilisateurs : listes, validation, ajout, modification et suppression.','Gestion des cours : liste, ajout, modification et suppression.','Accès aux fonctionnalités de gestion selon les autorisations.']],['list','Gestionnaire','green',['Gestion des étudiants et inscription aux cours.','Gestion des séances : liste, ajout, modification et suppression.','Affectation des enseignants aux cours.','Consultation des cours et des listes de présences.']],['cap','Enseignant','purple',['Pointage des étudiants pour une séance de cours.','Consultation des étudiants inscrits à un cours.','Listes des absents et présents et totaux de présences par cours.']]] as $role)
<article class="about-role {{ $role[2] }}"><h3><span><svg class="ico"><use href="#i-{{ $role[0] }}"/></svg></span>{{ $role[1] }}</h3><ul>@foreach($role[3] as $item)<li><svg class="ico"><use href="#i-check"/></svg>{{ $item }}</li>@endforeach</ul></article>
@endforeach
</div></div></section>
@endsection
