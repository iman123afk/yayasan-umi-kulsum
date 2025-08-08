<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        // ...
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($e instanceof NotFoundHttpException) {
            Log::warning('Halaman tidak ditemukan: ' . $request->fullUrl());
            return response()->view('errors.404', [], 404);
        }

        if ($e instanceof TokenMismatchException) {
            Log::warning('CSRF Token Mismatch: ' . $request->fullUrl());
            return redirect()
                ->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Halaman telah kadaluarsa. Silakan coba lagi.');
        }

        return parent::render($request, $e);
    }
}