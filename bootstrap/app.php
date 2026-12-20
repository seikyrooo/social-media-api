<?php

use App\Http\Middleware\CleanStrings;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php', apiPrefix: '', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(CleanStrings::class);

        // There is no login page to send guests to, they get a 401.
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // JSON errors even when the client does not send Accept: application/json.
        $exceptions->shouldRenderJsonWhen(fn () => true);
        $exceptions->render(fn (NotFoundHttpException $e) => response()->json(['message' => 'Not found.'], 404));
    })
    ->create();
