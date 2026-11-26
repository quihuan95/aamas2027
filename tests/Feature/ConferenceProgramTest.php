<?php

namespace Tests\Feature;

use Tests\TestCase;

class ConferenceProgramTest extends TestCase
{
    public function test_conference_program_displays_general_program_details(): void
    {
        $response = $this->get(route('conference.program'));

        $response->assertOk()
            ->assertSee('From–To')
            ->assertDontSee('Duration')
            ->assertSeeInOrder(['07:30', '08:30'])
            ->assertSee('Opening Ceremony &amp; Morning Plenary Session', false)
            ->assertSee('Registration &amp; Reception', false)
            ->assertSee('Welcome Speech', false);
    }

    public function test_conference_program_displays_parallel_session_titles(): void
    {
        $response = $this->get(route('conference.program'));

        $response->assertOk()
            ->assertSee('Paper ID')
            ->assertSee('A Bandwidth-Aware Repair-Based Genetic Algorithm')
            ->assertSee('Vu Ngoc Hoa');
    }

    public function test_overall_schedule_displays_only_the_first_sheet(): void
    {
        $this->get(route('program.schedule'))
            ->assertOk()
            ->assertSee('Registration & Reception')
            ->assertDontSee('Paper ID');
    }

    public function test_technical_schedule_displays_the_three_parallel_session_sheets_in_order(): void
    {
        $this->get(route('program.technical-session'))
            ->assertOk()
            ->assertSeeInOrder([
                'A Bandwidth-Aware Repair-Based Genetic Algorithm',
                'Lightweight Attention-Based BiLSTM',
                'Applying Unsupervised Machine Learning to ESG-Based Enterprise Clustering',
            ])
            ->assertDontSee('Registration & Reception');
    }
}
