<?php

namespace Tests\Feature;

use Tests\TestCase;

class ConferencePagesTest extends TestCase
{
    public function test_every_guide_section_renders_in_the_shared_layout(): void
    {
        foreach (config('conference_guide') as $topic => $guide) {
            foreach ($guide['sections'] as $section => $entry) {
                foreach (['en', 'vi'] as $lang) {
                    $this->get(route('conference.guide', compact('topic', 'section', 'lang')))
                        ->assertOk()
                        ->assertSee('landing/conference.css')
                        ->assertSee('<h1', false)
                        ->assertSeeText($entry[$lang][0]);
                }
            }
        }
    }

    public function test_staff_sign_in_uses_the_conference_theme(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('landing/staff.css');
    }
}
