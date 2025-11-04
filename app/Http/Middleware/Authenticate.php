<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$guards
     * @return mixed
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    public function handle($request, Closure $next, ...$guards)
    {
        try {
            $this->authenticate($request, $guards);
        } catch (AuthenticationException $e) {
            // Jika tidak ada guard yang ditentukan, gunakan guard default
            if (empty($guards)) {
                $guards = [config('auth.defaults.guard')];
            }
            
            // Simpan guard ke dalam exception
            $e->guards = $guards;
            throw $e;
        }

        return $next($request);
    }

    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Mendeteksi guard dari route middleware
        $routeMiddleware = $request->route()?->middleware() ?? [];
        
        foreach ($routeMiddleware as $middleware) {
            if (str_contains($middleware, 'auth:')) {
                $guard = explode(':', $middleware)[1] ?? null;
                
                if ($guard === 'user') {
                    return route('loginadmin');
                } else if ($guard === 'karyawan') {
                    return route('login');
                }
            }
        }
        
        return route('login');
    }
}   