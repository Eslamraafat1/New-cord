<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\ViewErrorBag;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (Throwable $e, $request) {
            if ($request->is('admin*', 'dashboard*', 'login', 'home', 'api/*', 'card*', 'faqs*') || $request->expectsJson()) {
                return null;
            }

            // Unknown URLs must answer with a real 404 (a 301 to the home page is treated as a soft 404 by Google)
            if ($e instanceof NotFoundHttpException || $e instanceof ModelNotFoundException) {
                return $this->notFoundResponse($request);
            }

            // Any other failure still sends the visitor to the home page, but as a temporary redirect
            return redirect('/', 302);
        });
    }

    private function notFoundResponse($request)
    {
        try {
            if ($request->is('ar') || $request->is('ar/*')) {
                app()->setLocale('ar');
            }

            // URLs that match no route never go through the web middleware, so $errors is not shared yet
            if (! view()->shared('errors')) {
                view()->share('errors', new ViewErrorBag());
            }

            return response()->view('errors.404', [], 404);
        } catch (Throwable $viewError) {
            return response(
                '<!doctype html><html><head><meta charset="utf-8"><meta name="robots" content="noindex"><title>404</title></head>'
                . '<body style="font-family:sans-serif;text-align:center;padding:80px"><h1>404</h1><p>Page not found</p><p><a href="/">Cord Digital</a></p></body></html>',
                404
            );
        }
    }
}
