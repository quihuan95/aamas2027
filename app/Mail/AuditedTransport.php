<?php

namespace App\Mail;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\RawMessage;
use Throwable;

final class AuditedTransport implements TransportInterface
{
    public function __construct(private TransportInterface $inner, private string $mailer) {}

    public function __toString(): string
    {
        return (string) $this->inner;
    }

    public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
    {
        $log = Log::channel('mail');
        $attempt = ['attempt_id' => (string) Str::uuid(), 'mailer' => $this->mailer];
        $details = [];
        if ($message instanceof Email) {
            if (!str_contains(strtolower((string) $message->getSubject()), 'verification code')) {
                foreach (['always_cc' => 'addCc', 'always_bcc' => 'addBcc'] as $setting => $method) {
                    foreach (array_filter(array_map('trim', explode(',', (string) config('mail.'.$setting)))) as $address) {
                        if (filter_var($address, FILTER_VALIDATE_EMAIL)) $message->$method($address);
                    }
                }
            }
            if ($envelope) {
                $envelope = new Envelope($envelope->getSender(), array_merge(
                    $envelope->getRecipients(), $message->getCc(), $message->getBcc()
                ));
            }
            $addresses = static fn (Address $address) => $address->getAddress();
            $details = [
                'from' => array_map($addresses, $message->getFrom()),
                'to' => array_map($addresses, $message->getTo()),
                'cc' => array_map($addresses, $message->getCc()),
                'bcc' => array_map($addresses, $message->getBcc()),
                'subject' => $message->getSubject(),
                'text' => $this->redactCode($message->getTextBody()),
                'html' => $this->redactCode($message->getHtmlBody()),
            ];
        }
        $log->info('mail.sending', $attempt + $details);
        try {
            $sent = $this->inner->send($message, $envelope);
        } catch (Throwable $error) {
            $log->error('mail.failed', $attempt + ['error_class' => $error::class, 'error_code' => $error->getCode()]);
            throw $error;
        }
        $log->info($sent ? 'mail.transport_accepted' : 'mail.skipped', $attempt + ['message_id' => $sent?->getMessageId()]);

        return $sent;
    }

    private function redactCode(?string $body): ?string
    {
        return $body === null ? null : preg_replace('/((?:Your Verification Code|Your sign-in code \/ Mã đăng nhập):\s*)\d{6}/u', '$1[OTP]', $body);
    }
}
