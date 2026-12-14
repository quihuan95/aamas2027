<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->extend('mail.manager', fn ($manager, $app) => new \App\Mail\AuditedMailManager($app));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach (['send', 'verify'] as $action) {
            RateLimiter::for('delegate-'.$action, function (Request $request) use ($action) {
                $email = $action === 'verify' || $request->boolean('resend')
                    ? $request->session()->get('delegate_challenge.email')
                    : $request->input('email');
                $identity = is_string($email) && trim($email) !== ''
                    ? strtolower(trim($email)) : $request->session()->getId();
                $onLimit = function (Request $request, array $headers) use ($action) {
                    $seconds = max(1, (int) $headers['Retry-After']);
                    $vi = $request->input('lang') === 'vi';
                    $request->session()->put("otp_retry_at.$action", now()->timestamp + $seconds);
                    $message = $vi ? "Bạn đã thử nhiều lần. Vui lòng thử lại sau $seconds giây."
                        : "Too many attempts. Please try again in $seconds seconds.";
                    return redirect()->route('delegate.show', [
                        'lang' => $vi ? 'vi' : 'en',
                        'next' => $request->input('next') === 'account' ? 'account' : 'profile',
                    ])->withErrors(['otp' => $message])->withInput($request->only('email'));
                };
                return [
                    Limit::perMinutes(10, 30)->by('ip:'.$request->ip())->response($onLimit),
                    Limit::perMinutes(10, 20)->by('identity:'.hash('sha256', $identity))->response($onLimit),
                ];
            });
        }
    }
}
