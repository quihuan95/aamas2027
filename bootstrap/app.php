<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'payment/vnpay/ipn',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 413 is thrown before the session starts, so it is reported via a query flag instead of flash data.
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            $status = $e->getStatusCode();

            if (! in_array($status, [413, 419], true)
                || ! $request->isMethod('post')
                || ! $request->is('registration/*')
                || $request->expectsJson()) {
                return null;
            }

            $referer = (string) $request->headers->get('referer');
            $back = $referer !== '' && parse_url($referer, PHP_URL_HOST) === $request->getHost()
                ? $referer
                : route('registration.payment.create');

            if ($status === 413) {
                $back = preg_replace('/([?&])upload_error=[^&]*&?/', '$1', $back);
                $back = rtrim($back, '?&');

                return redirect()->to($back.(str_contains($back, '?') ? '&' : '?').'upload_error=too_large');
            }

            return redirect()->to($back)
                ->withInput($request->except(['_token', 'passport', 'student_proof', 'bank_transfer_proof']))
                ->with('error', 'Your session expired before the form was submitted. Your information has been kept — please re-attach your files and submit again.');
        });
    })->create();
