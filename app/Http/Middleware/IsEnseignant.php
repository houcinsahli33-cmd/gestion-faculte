<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class IsEnseignant {
 public function handle(Request $request, Closure $next) {
        abort_unless($request->user() && in_array($request->user()->type, ['admin', 'enseignant'], true), 403);
        if (!$request->user()->isAdmin()) {
            $cid = $request->route('cid');
            $sid = $request->route('sid');
            $eid = $request->route('eid');
            if ($sid !== null) {
                $seance = \App\Models\Seance::findOrFail($sid);
                abort_if($cid !== null && (string)$cid !== (string)$seance->cours_id, 403);
                $cid = $seance->cours_id;
            }
            if ($cid !== null) {
                abort_unless($request->user()->cours()->where('cours.id', $cid)->exists(), 403);
            }
            if ($eid !== null && $sid !== null) {
                abort_unless($seance->cours()->firstOrFail()->etudiants()->where('etudiants.id', $eid)->exists(), 403);
            }
        }
        return $next($request);
 }
}
