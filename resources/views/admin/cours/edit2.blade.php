@extends('modele.admin')
@section('title', 'Modifier un cours')
@section('content')
<div class="fa-heading"><div><span class="fa-kicker">ESPACE ADMINISTRATEUR</span><h1>Modifier un cours</h1><p>Renseignez ou vérifiez l’intitulé du cours.</p></div><div class="fa-actions"><a class="fa-btn fa-secondary" href="{{ route('coursList') }}">← Retour à la liste</a></div></div><section class="fa-panel fa-form-panel"><h2>Modifier un cours</h2><form method="POST" action="{{ route('editCours3',['cid'=>$cours->id]) }}">@csrf<div class="fa-fields"><div class="fa-field"><label for="f-intitule">Intitulé du cours</label><input id="f-intitule" name="intitule" type="text" value="{{ old('intitule',$cours->intitule) }}" required maxlength="50" autocomplete="off"></div></div><div class="fa-form-actions"><a class="fa-btn fa-secondary" href="{{ route('coursList') }}">Annuler</a><button class="fa-btn fa-primary" type="submit">Enregistrer</button></div></form></section>
@endsection
