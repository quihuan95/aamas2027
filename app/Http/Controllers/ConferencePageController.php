<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConferencePageController extends Controller
{
    public function home(Request $request): View
    {
        return $this->page($request, 'home');
    }

    public function fees(Request $request): View
    {
        $settings = \App\Support\RegistrationPricing::settings();
        $deadline = $settings['early']
            ? \Carbon\CarbonImmutable::createFromFormat('!Y-m-d', $settings['early'], 'Etc/GMT+12')->endOfDay()
            : null;

        return $this->page($request, 'registration.fees')->with(compact('deadline', 'settings'));
    }

    public function guide(Request $request, string $topic, ?string $section = null): View|RedirectResponse
    {
        $sections = config('conference_guide')[$topic]['sections'];

        if ($section === null) {
            if ($topic === 'register' && config('aamas.registration_open')) {
                return redirect()->route('registration.fees', $request->only('lang'));
            }

            return redirect()->route('conference.guide', [
                'topic' => $topic,
                'section' => array_key_first($sections),
            ] + $request->only('lang'));
        }

        abort_unless(isset($sections[$section]), 404);

        return $this->page($request, 'information.guide')->with('entry', $sections[$section]);
    }

    private function page(Request $request, string $template): View
    {
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');

        return view($template);
    }
}
