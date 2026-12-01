@extends('modele.public-faculte')
@section('title','Connexion')
@section('pageclass','login-page')
@section('content')
<section class="auth-wrap"><div class="auth-copy"><h1>Gestion de Faculté</h1><p>Une solution web pour la gestion des utilisateurs, des cours, des étudiants, des séances et des présences.</p><div class="mini-roles">
@foreach([['users','Administrateur','Gestion des comptes et des cours','blue'],['list','Gestionnaire','Gestion des étudiants et des séances','green'],['cap','Enseignant','Suivi des cours et des présences','purple']] as $role)
<div class="mini-role {{ $role[3] }}"><svg class="ico"><use href="#i-{{ $role[0] }}"/></svg><h2>{{ $role[1] }}</h2><p>{{ $role[2] }}</p></div>
@endforeach
</div></div><div class="auth-card"><svg class="ico auth-icon"><use href="#i-cap"/></svg><h2>Se connecter</h2><p class="subtitle">Accédez à votre espace de gestion</p>
@if($errors->any())<div class="errors" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form action="{{ route('login') }}" method="post">@csrf
<label class="field"><svg class="ico"><use href="#i-user"/></svg><input name="login" type="text" aria-label="Identifiant" placeholder="Identifiant (login)" value="{{ old('login') }}" required maxlength="30" autocomplete="username"></label>
<label class="field"><svg class="ico"><use href="#i-lock"/></svg><input id="mdp" name="mdp" type="password" aria-label="Mot de passe" placeholder="Mot de passe" required maxlength="60" autocomplete="current-password"><button type="button" class="eye" data-password="mdp" aria-label="Afficher le mot de passe" aria-pressed="false"><svg class="ico"><use href="#i-eye-off"/></svg></button></label>
<button class="btn primary wide" type="submit"><svg class="ico"><use href="#i-login"/></svg>Se connecter</button></form><div class="separator">Pas encore de compte ?</div><a class="btn secondary wide" href="{{ route('register') }}"><svg class="ico"><use href="#i-add"/></svg>Créer un compte</a></div></section>
@endsection
