@extends('modele.public-faculte')
@section('title','Validation du compte')
@section('pageclass','fp-pending-page')
@section('content')
<link rel="stylesheet" href="{{ asset('faculte-v1/profile-v3.css') }}">
<section class="fp-pending-wrap" aria-labelledby="fp-pending-title">
  <div class="fp-pending-card">
    @if(session('Success'))
      <span class="fp-result-icon" aria-hidden="true"><svg class="ico"><use href="#i-check"/></svg></span>
      <span class="fp-result-label">INSCRIPTION ENREGISTRÉE</span>
      <h1 id="fp-pending-title">Inscription réussie !</h1>
      <p class="fp-intro">Votre demande de création de compte a bien été enregistrée.</p>
    @else
      <span class="fp-result-icon fp-result-neutral" aria-hidden="true"><svg class="ico"><use href="#i-info"/></svg></span>
      <span class="fp-result-label">ACCÈS À LA PLATEFORME</span>
      <h1 id="fp-pending-title">Validation du compte</h1>
      <p class="fp-intro">Les nouveaux comptes doivent être validés avant de pouvoir accéder à la plateforme.</p>
    @endif
    <div class="fp-pending-note"><span class="fp-clock" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg></span><div><h2>Validation par l’administrateur</h2><p>Un administrateur doit approuver votre inscription et vous attribuer un rôle avant votre première connexion.</p></div></div>
    <ol class="fp-steps" aria-label="Étapes de création d’un compte"><li><span class="fp-step-num">1</span><span>Inscription</span></li><li><span class="fp-step-num">2</span><span>Validation</span></li><li><span class="fp-step-num">3</span><span>Accès au compte</span></li></ol>
    <div class="fp-pending-actions"><a class="btn primary wide" href="{{ route('.admin') }}"><svg class="ico" aria-hidden="true"><use href="#i-home"/></svg> Retour à l’accueil</a><a class="btn secondary wide" href="{{ route('login') }}"><svg class="ico" aria-hidden="true"><use href="#i-login"/></svg> Se connecter après validation</a></div>
    <p class="fp-footnote"><svg class="ico" aria-hidden="true"><use href="#i-info"/></svg> L’accès reste indisponible tant que le compte n’est pas validé.</p>
  </div>
</section>
@endsection
