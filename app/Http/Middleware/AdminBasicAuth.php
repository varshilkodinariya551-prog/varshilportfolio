<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protects the enquiry inbox with HTTP Basic auth using ADMIN_USER /
 * ADMIN_PASSWORD from .env. If no password is set, the inbox is hidden (404).
 */
class AdminBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = (string) config('app.admin_user');
        $pass = (string) config('app.admin_password');

        abort_if($pass === '', 404);

        $ok = hash_equals($user, (string) $request->getUser())
            && hash_equals($pass, (string) $request->getPassword());

        if (! $ok) {
            return response('Unauthorized', 401, ['WWW-Authenticate' => 'Basic realm="Inbox"']);
        }

        return $next($request);
    }
}
