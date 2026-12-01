<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') – Gestion de Faculté</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('faculte-v1/favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('faculte-v1/site.css') }}?v=1">
<script src="{{ asset('faculte-v1/site.js') }}" defer></script>
</head>
<body class="@yield('pageclass')">
<svg xmlns="http://www.w3.org/2000/svg" class="symbol-bank" aria-hidden="true">
<symbol id="i-cap" viewBox="0 0 24 24"><path d="m2 9 10-5 10 5-10 5L2 9Z M6 11v6c3 3 9 3 12 0v-6 M22 9v7"/></symbol>
<symbol id="i-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10h-6v-7H9v7H3Z"/></symbol>
<symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/></symbol>
<symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2Z"/></symbol>
<symbol id="i-add" viewBox="0 0 24 24"><circle cx="9" cy="7" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2Z M19 7v8m-4-4h8"/></symbol>
<symbol id="i-login" viewBox="0 0 24 24"><path d="M10 4h9v16h-9 M2 12h13m-5-5 5 5-5 5"/></symbol>
<symbol id="i-lock" viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></symbol>
<symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
<symbol id="i-eye-off" viewBox="0 0 24 24"><path d="M3 3l18 18M10 5c7-2 12 7 12 7a20 20 0 0 1-3 4M6 6a19 19 0 0 0-4 6s4 7 10 7c2 0 4-.5 5-1"/></symbol>
<symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 2l9 4v6c0 5-5 8-9 10-4-2-9-5-9-10V6Z M8 12l3 3 5-6"/></symbol>
<symbol id="i-users" viewBox="0 0 24 24"><circle cx="12" cy="6" r="3"/><path d="M6 20v-3a6 6 0 0 1 12 0v3Z M4 5a3 3 0 0 0 0 6m16-6a3 3 0 0 1 0 6M2 19v-3a4 4 0 0 1 3-4m17 7v-3a4 4 0 0 0-3-4"/></symbol>
<symbol id="i-list" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="18" rx="2"/><rect x="9" y="2" width="6" height="5" rx="1"/><path d="M9 11h6m-6 4h6m-6 4h6"/></symbol>
<symbol id="i-book" viewBox="0 0 24 24"><path d="M3 5l9-3 9 3-9 3-9-3Zm0 0v5l9 3 9-3V5M3 14l9 3 9-3M3 19l9 3 9-3"/></symbol>
<symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 10h18m-14 5h2m3 0h2m3 0h2"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m7 12 3 3 7-7"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M3 12h17m-7-7 7 7-7 7"/></symbol>
</svg>
<header class="header">
<a class="brand" href="{{ route('.admin') }}"><img src="{{ asset('faculte-v1/ummto.png') }}" alt=""><span>Université Mouloud Mammeri<small>de Tizi-Ouzou (UMMTO)</small></span></a>
<a class="project" href="{{ route('.admin') }}"><svg class="ico"><use href="#i-cap"/></svg><span>Gestion de Faculté<small>Plateforme de gestion académique</small></span></a>
<nav aria-label="Navigation principale">
<a href="{{ route('.admin') }}" class="{{ request()->routeIs('.admin') ? 'active' : '' }}"><svg class="ico"><use href="#i-home"/></svg>Accueil</a>
<a href="{{ route('aboutUs') }}" class="{{ request()->routeIs('aboutUs') ? 'active' : '' }}"><svg class="ico"><use href="#i-info"/></svg>À propos</a>
<a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}"><svg class="ico"><use href="#i-add"/></svg>S'inscrire</a>
<a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}"><svg class="ico"><use href="#i-login"/></svg>Connexion</a>
</nav>
</header>
<main class="main">
@if(session('success') || session('state'))<div class="flash" role="status">{{ session('success') ?: session('state') }}</div>@endif
@yield('content')
</main>
<footer class="footer"><span><svg class="ico"><use href="#i-cap"/></svg> UMMTO · Tizi-Ouzou</span><span>Gestion de Faculté — Projet académique non officiel</span><span><a href="https://www.ummto.dz/campus-universitaires/" target="_blank" rel="noopener noreferrer">Photo : UMMTO</a> · 2026–2027</span></footer>
</body></html>
