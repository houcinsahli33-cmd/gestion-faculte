<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class IsGestionnaire {
 public function handle(Request $request, Closure $next) {
        abort_unless($request->user() && in_array($request->user()->type, ['admin', 'gestionnaire'], true), 403);
        return $next($request);
 }
}
