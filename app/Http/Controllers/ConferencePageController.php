<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConferencePageController extends Controller
{
    public function home(Request $request): View
    {
        return $this->page($request, 'registration.start');
    }

    public function fees(Request $request): View
    {
        $date = config('aamas.early_date');
        $deadline = $date ? \Carbon\CarbonImmutable::createFromFormat('!Y-m-d', $date, 'Etc/GMT+12')->endOfDay() : null;

        return $this->page($request, 'registration.fees')->with('deadline', $deadline);
    }

    public function guide(Request $request, string $topic, ?string $section = null): View|RedirectResponse
    {
        $sections = config('conference_guide')[$topic]['sections'];
        if ($section === null) {
            $language = $request->only('lang');

            return $topic === 'register'
                ? redirect()->route('registration.fees', $language)
                : redirect()->route('conference.guide', [
                    'topic' => $topic, 'section' => array_key_first($sections),
                ] + $language);
        }

        abort_unless(isset($sections[$section]), 404);

        return $this->page($request, 'registration.guide')->with('entry', $sections[$section]);
    }

    private function page(Request $request, string $template): View
    {
        app()->setLocale($request->query('lang') === 'vi' ? 'vi' : 'en');

        return view($template);
    }
}
