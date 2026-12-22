@php($lang = app()->getLocale())
<header class="site-header">
  <div class="bar">
    <a class="brand" href="{{ route('home', ['lang' => $lang]) }}">AAMAS 2027</a>
    <nav aria-label="{{ __('Conference information') }}">
      <details class="site-directory">
        <summary>
          <span>{{ __('Conference information') }}</span>
          <svg class="directory-chevron" aria-hidden="true" width="12" height="12" viewBox="0 0 12 12">
            <path d="M2 4L6 8L10 4" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </summary>
        <div class="directory-panel">
          @foreach(config('conference_guide') as $topic => $guide)
            <details class="directory-group" name="conference-directory"
                @if(request()->route('topic') === $topic || (!request()->route('topic') && $loop->first)) open @endif>
              <summary>{{ $guide['label'][$lang] }}</summary>
              <ul>
                @foreach($guide['sections'] as $key => $entry)
                  <li>
                    <a href="{{ route('conference.guide', [$topic, $key, 'lang' => $lang]) }}"
                       @if(request()->route('topic') === $topic && request()->route('section') === $key) aria-current="page" @endif>
                      {{ $entry[$lang][0] }}
                    </a>
                  </li>
                @endforeach
              </ul>
            </details>
          @endforeach
        </div>
      </details>
      @if(config('aamas.registration_open'))
        <a href="{{ route('registration.start', ['lang' => $lang]) }}">{{ __('Registration') }}</a>
      @endif
      <a href="{{ route('conference.guide', ['help', 'support', 'lang' => $lang]) }}">{{ __('Help Centre') }}</a>
      <a href="{{ request()->fullUrlWithQuery(['lang' => $lang === 'vi' ? 'en' : 'vi']) }}"
         hreflang="{{ $lang === 'vi' ? 'en' : 'vi' }}">{{ $lang === 'vi' ? 'English' : 'Tiếng Việt' }}</a>
    </nav>
  </div>
</header>
