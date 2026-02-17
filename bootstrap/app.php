<?php

// bootstrap/app.php

use App\Http\Middleware\AdminMiddleware; // Assurez-vous d'importer votre classe
use Illuminate\Foundation\Application;//créer l’application


use Illuminate\Foundation\Configuration\Exceptions;//gérer les erreurs

use Illuminate\Foundation\Configuration\Middleware;//gérer les middlewares

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // C'est ici qu'on définit l'alias "admin"
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();


//démarre l’application Laravel
//configure les routes
//configure les middlewares
//configure la gestion des erreurs