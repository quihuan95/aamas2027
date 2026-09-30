<?php

namespace Tests\Feature;

use App\Models\Registration;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationSessionErrorsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');
        $this->travelTo(now('Asia/Ho_Chi_Minh')->setDate(2026, 9, 30)->setTime(10, 0));
    }

    private function enforceCsrf(): void
    {
        $this->app->bind(ValidateCsrfToken::class, fn ($app) => new class($app, $app['encrypter']) extends ValidateCsrfToken
        {
            protected function runningUnitTests()
            {
                return false;
            }
        });
    }

    public function test_expired_csrf_token_returns_to_form_with_input_kept(): void
    {
        $this->enforceCsrf();

        $formUrl = route('registration.payment.create');

        $response = $this->from($formUrl)->post(route('registration.payment.store'), [
            '_token' => 'expired-token',
            'full_name' => 'Nguyen Van A',
            'email' => 'a@example.com',
            'paper_id' => '157',
            'passport' => UploadedFile::fake()->create('cccd.jpg', 100, 'image/jpeg'),
        ], ['referer' => $formUrl]);

        $response->assertRedirect($formUrl)
            ->assertSessionHas('error')
            ->assertSessionHasInput('full_name', 'Nguyen Van A')
            ->assertSessionHasInput('paper_id', '157')
            ->assertSessionMissing('_old_input.passport');

        $this->assertSame(0, Registration::query()->count());

        $this->get($formUrl)
            ->assertOk()
            ->assertSee('Your session expired before the form was submitted')
            ->assertSee('value="Nguyen Van A"', false);
    }

    public function test_post_larger_than_server_limit_returns_to_form_with_message(): void
    {
        $formUrl = route('registration.payment.create');

        $response = $this->call('POST', route('registration.payment.store'), [], [], [], [
            'CONTENT_LENGTH' => 500 * 1024 * 1024,
            'HTTP_REFERER' => $formUrl,
        ]);

        $response->assertRedirect($formUrl.'?upload_error=too_large');

        $this->get($formUrl.'?upload_error=too_large')
            ->assertOk()
            ->assertSee('The uploaded file is too large');
    }

    public function test_json_requests_keep_default_419(): void
    {
        $this->enforceCsrf();

        $this->postJson(route('registration.payment.verify-staff-code'), [
            '_token' => 'expired-token',
            'staff_code' => 'x',
        ])->assertStatus(419);
    }
}
