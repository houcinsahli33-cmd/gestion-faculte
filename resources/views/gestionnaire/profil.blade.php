@extends('modele.gestionnaire')
@section('title', 'Mon profil')
@section('content')
<link rel="stylesheet" href="{{ asset('faculte-v1/profile-v3.css') }}">
<div class="fp-page">
  <div class="fa-heading"><div><span class="fa-kicker">ESPACE GESTIONNAIRE / MON COMPTE</span><h1>Mon profil</h1><p>Gérez vos informations personnelles et la sécurité de votre compte.</p></div><a class="fa-btn fa-secondary" href="{{ route('gestionnaireHome') }}">Retour au tableau de bord</a></div>
  <section class="fp-hero" aria-label="Votre identité"><div class="fp-identity"><span class="fp-avatar"><svg class="fa-icon" aria-hidden="true"><use href="#fa-user"/></svg></span><div><span class="fp-eyebrow">MON ESPACE PERSONNEL</span><h2>{{ auth()->user()->nom }} {{ auth()->user()->prenom }}</h2><p><svg class="fa-icon" aria-hidden="true"><use href="#fa-shield"/></svg> {{ auth()->user()->isAdmin() ? 'Administrateur' : 'Gestionnaire' }}</p></div></div><span class="fp-role"><svg class="fa-icon" aria-hidden="true"><use href="#fa-check"/></svg> {{ auth()->user()->isAdmin() ? 'Compte administrateur' : 'Compte gestionnaire' }}</span></section>
  <div class="fp-grid">
    <section class="fa-panel fp-panel"><h2><span class="fp-icon"><svg class="fa-icon" aria-hidden="true"><use href="#fa-user"/></svg></span> Informations personnelles</h2><p class="fp-muted">Les informations associées à votre compte.</p>
      <dl class="fp-list">
        <div><dt>Nom</dt><dd>{{ auth()->user()->nom }}</dd><a class="fp-edit" href="{{ route('nomForm') }}"><svg class="fa-icon" aria-hidden="true"><use href="#fa-edit"/></svg> Modifier</a></div>
        <div><dt>Prénom</dt><dd>{{ auth()->user()->prenom }}</dd><a class="fp-edit" href="{{ route('prenomForm') }}"><svg class="fa-icon" aria-hidden="true"><use href="#fa-edit"/></svg> Modifier</a></div>
        <div><dt>Identifiant</dt><dd>{{ auth()->user()->login }}</dd><span class="fp-readonly">Lecture seule</span></div>
        <div><dt>Rôle</dt><dd>{{ auth()->user()->isAdmin() ? 'Administrateur' : 'Gestionnaire' }}</dd><span class="fp-readonly">Accès attribué</span></div>
      </dl>
    </section>
    <section class="fa-panel fp-panel"><h2><span class="fp-icon fp-green"><svg class="fa-icon" aria-hidden="true"><use href="#fa-shield"/></svg></span> Sécurité du compte</h2><p class="fp-muted">Protégez votre accès à la plateforme.</p><div class="fp-password"><svg class="fa-icon" aria-hidden="true"><use href="#fa-shield"/></svg><div><strong>Mot de passe</strong><p aria-label="Mot de passe masqué">••••••••••</p></div></div><a class="fa-btn fa-primary fp-wide" href="{{ route('passwordForm') }}"><svg class="fa-icon" aria-hidden="true"><use href="#fa-edit"/></svg> Modifier le mot de passe</a><div class="fp-tip"><svg class="fa-icon" aria-hidden="true"><use href="#fa-info"/></svg><div><strong>Conseil de sécurité</strong><p>Utilisez un mot de passe unique et évitez de le communiquer.</p></div></div><div class="fp-exit"><button class="fa-btn fa-danger fp-wide" type="button" data-fa-logout><svg class="fa-icon" aria-hidden="true"><use href="#fa-exit"/></svg> Se déconnecter</button></div></section>
  </div>
</div>
@endsection
