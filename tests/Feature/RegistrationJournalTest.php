<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Tests\TestCase;

class RegistrationJournalTest extends TestCase
{
    public function test_mail_contents_results_and_registration_events_go_to_separate_files(): void
    {
        $dir = sys_get_temp_dir().'/'.Str::uuid();
        foreach (['mail','registration'] as $channel) {
            config(["logging.channels.$channel"=>['driver'=>'single','path'=>"$dir/$channel.log"]]);
        }

        try {
            $this->post(route('delegate.send'), ['email'=>'journal@example.org'])->assertRedirect();
            $registration = File::get("$dir/registration.log");
            $this->assertStringContainsString('otp.requested', $registration);
            $this->assertStringNotContainsString('Your Verification Code', $registration);
            $contents = File::get("$dir/mail.log");
            $this->assertStringContainsString('journal@example.org', $contents);
            $this->assertStringContainsString('valid for 10 minutes', $contents);
            $this->assertSame(2, substr_count($contents, 'Your Verification Code: [OTP]'));
            $this->assertDoesNotMatchRegularExpression('/Your Verification Code: [0-9]{6}/', $contents);
            $this->assertStringNotContainsString('otp.requested', $contents);
            $this->assertStringContainsString('mail.transport_accepted', $contents);

            $transport = $this->createMock(TransportInterface::class);
            $transport->method('send')->willThrowException(new TransportException('Simulated failure'));
            Mail::extend('broken', fn () => $transport);
            config(['mail.mailers.broken'=>['transport'=>'broken']]);
            try {
                Mail::mailer('broken')->raw('Test failure body', fn ($message) => $message->to('journal@example.org')->subject('Test failure'));
                $this->fail('The transport exception must reach the caller.');
            } catch (TransportException) {
                $contents = File::get("$dir/mail.log");
                $this->assertStringContainsString('Test failure body', $contents);
                $this->assertStringContainsString('mail.failed', $contents);
                $this->assertSame(1, substr_count($contents, 'mail.transport_accepted'));
            }
        } finally {
            foreach (['mail','registration'] as $channel) {
                Log::channel($channel)->getLogger()->close();
                Log::forgetChannel($channel);
            }
            File::deleteDirectory($dir);
        }
    }
}
