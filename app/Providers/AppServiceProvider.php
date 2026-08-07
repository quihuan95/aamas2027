<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(MessageSending::class, function (MessageSending $event): void {
            $address = config('mail.always_bcc');

            if (! filled($address)) {
                return;
            }

            $recipients = collect([
                ...$event->message->getTo(),
                ...$event->message->getCc(),
                ...$event->message->getBcc(),
            ]);

            $alreadyRecipient = $recipients->contains(
                fn ($recipient) => strcasecmp($recipient->getAddress(), $address) === 0
            );

            if (! $alreadyRecipient) {
                $event->message->addBcc($address);
            }
        });
    }
}
