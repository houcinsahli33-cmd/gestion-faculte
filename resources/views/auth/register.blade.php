@extends('modele.public-faculte')
@section('title','Inscription')
@section('pageclass','register-page')
@section('content')
<section class="auth-wrap"><div class="auth-copy"><h1>Créer un compte</h1><p>Rejoignez la plateforme de Gestion de Faculté pour accéder aux cours, aux séances et au suivi des présences.</p><div class="benefits">@foreach(['Accès selon votre profil','Gestion des cours et des séances','Suivi des présences','Validation du compte par un administrateur'] as $item)<div><svg class="ico"><use href="#i-check"/></svg>{{ $item }}</div>@endforeach</div></div><div class="auth-card register-card"><svg class="ico auth-icon"><use href="#i-add"/></svg><h2>Créer un compte</h2><p class="subtitle">Renseignez vos informations pour vous inscrire</p>
@if($errors->any())<div class="errors" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form action="{{ route('register') }}" method="post">@csrf
@foreach([['nom','Nom','40','family-name'],['prenom','Prénom','40','given-name'],['login','Login (identifiant)','30','username']] as $field)
<label class="field"><svg class="ico"><use href="#i-user"/></svg><input name="{{ $field[0] }}" type="text" aria-label="{{ $field[1] }}" placeholder="{{ $field[1] }} *" value="{{ old($field[0]) }}" maxlength="{{ $field[2] }}" autocomplete="{{ $field[3] }}" required></label>
@endforeach
@foreach([['mdp','Mot de passe'],['mdp_confirmation','Confirmation du mot de passe']] as $field)
<label class="field"><svg class="ico"><use href="#i-lock"/></svg><input id="{{ $field[0] }}" name="{{ $field[0] }}" type="password" aria-label="{{ $field[1] }}" placeholder="{{ $field[1] }} *" maxlength="60" autocomplete="new-password" required><button type="button" class="eye" data-password="{{ $field[0] }}" aria-label="Afficher le mot de passe" aria-pressed="false"><svg class="ico"><use href="#i-eye-off"/></svg></button></label>
@endforeach
<button class="btn primary wide" type="submit"><svg class="ico"><use href="#i-add"/></svg>S'inscrire</button></form><div class="separator">Vous avez déjà un compte ?</div><a class="login-link" href="{{ route('login') }}">Se connecter <svg class="ico"><use href="#i-arrow"/></svg></a></div></section>
@endsection
