<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictStudentAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()?->isStudent()) return $next($request);
        if ($request->routeIs('dashboard', 'student.*', 'ai.*', 'sessions.room', 'sessions.leave', 'room.signal.*', 'notifications.*', 'logout')) return $next($request);
        abort(403, 'Student accounts can only access their learning portal.');
    }
}
