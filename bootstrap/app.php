
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Pengguna yang belum login diarahkan ke halaman login.
        $middleware->redirectGuestsTo('/login');

        // Pengguna yang sudah login diarahkan sesuai role.
        $middleware->redirectUsersTo(function (Request $request) {

            $user = $request->user();

            if ($user->role === 'admin') {
                return route('admin.dashboard');
            }

            if ($user->role === 'petugas') {
                return route('petugas.dashboard');
            }

            abort(403, 'Role pengguna tidak dikenali.');
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
