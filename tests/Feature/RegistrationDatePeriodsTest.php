<?php

namespace Tests\Feature;

use App\Services\RegistrationService;
use Carbon\Carbon;
use Tests\TestCase;

class RegistrationDatePeriodsTest extends TestCase
{
    public function test_category_dates_and_transitions(): void
    {
        $service = app(RegistrationService::class);

        // Early Bird (24/09 – 26/09/2026)
        $this->assertSame('early_bird', $service->currentCategory(Carbon::parse('2026-09-24 00:00:00', 'Asia/Ho_Chi_Minh')));
        $this->assertSame('early_bird', $service->currentCategory(Carbon::parse('2026-09-26 23:59:59', 'Asia/Ho_Chi_Minh')));

        // Regular (27/09 – 10/10/2026) - hết ngày 10/10/2026
        $this->assertSame('regular', $service->currentCategory(Carbon::parse('2026-09-27 00:00:00', 'Asia/Ho_Chi_Minh')));
        $this->assertSame('regular', $service->currentCategory(Carbon::parse('2026-10-08 12:00:00', 'Asia/Ho_Chi_Minh')));
        $this->assertSame('regular', $service->currentCategory(Carbon::parse('2026-10-10 23:59:59', 'Asia/Ho_Chi_Minh')));

        // Late (11/10 – 09/12/2026) - từ 11/10 tới 09/12/2026
        $this->assertSame('late', $service->currentCategory(Carbon::parse('2026-10-11 00:00:00', 'Asia/Ho_Chi_Minh')));
        $this->assertSame('late', $service->currentCategory(Carbon::parse('2026-10-22 12:00:00', 'Asia/Ho_Chi_Minh')));
        $this->assertSame('late', $service->currentCategory(Carbon::parse('2026-12-09 23:59:59', 'Asia/Ho_Chi_Minh')));

        // Closed after 09/12/2026
        $this->assertNull($service->currentCategory(Carbon::parse('2026-12-10 00:00:00', 'Asia/Ho_Chi_Minh')));
    }

    public function test_fees_page_displays_correct_period_labels(): void
    {
        $this->get(route('registration.fees'))
            ->assertOk()
            ->assertSee('27/09 – 10/10/2026')
            ->assertSee('11/10 – 09/12/2026');
    }
}
