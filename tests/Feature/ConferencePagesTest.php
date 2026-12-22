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

    public function test_home_displays_conference_information(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('International Conference on Autonomous Agents and Multiagent Systems')
            ->assertSee('landing/conference.css')
            ->assertDontSee('landing/registration.js')
            ->assertDontSee('Registration form');
    }

    public function test_registration_endpoints_are_hidden_when_portal_is_closed(): void
    {
        config(['aamas.registration_open' => false]);

        foreach ([
            '/registration',
            '/registration/fees',
            '/registration/profile',
            '/registration/sign-in/google',
            '/registration/steps/5',
            '/registration/group',
            '/my-registration',
            '/information/payments',
        ] as $path) {
            $this->get($path)->assertNotFound();
        }

        $this->post('/registration/profile/code')->assertNotFound();
        $this->post('/registration/steps/8')->assertNotFound();
    }

    public function test_staff_sign_in_uses_the_conference_theme(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('landing/staff.css');
    }
}
