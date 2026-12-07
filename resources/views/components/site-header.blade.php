<header class="event-header">
  <nav class="event-nav" aria-label="Main navigation">
    <div class="event-nav-inner">
      <div class="event-nav-bar">
        <a class="event-brand" href="{{ route('home') }}" aria-label="Home">AAMAS 2027</a>
        <button class="event-menu-toggle" type="button" aria-expanded="false" aria-controls="event-menu" aria-label="Open Menu">
          <x-heroicon-o-bars-3 class="menu-open-icon" aria-hidden="true" />
          <x-heroicon-o-x-mark class="menu-close-icon" aria-hidden="true" />
        </button>
      </div>
      <div class="event-menu" id="event-menu"><a href="{{ route('registration.fees', ['lang'=>app()->getLocale()]) }}">{{ __('Delegate registration') }}</a>
        <details><summary>{{ __('Conference information') }}</summary><div class="guide-links">
          @foreach(config('conference_guide') as $topic => $guide)
            <section><strong>{{ $guide['label'][app()->getLocale()] }}</strong>
            @foreach($guide['sections'] as $key => $entry)
              <a href="{{ route('conference.guide', ['topic'=>$topic, 'section'=>$key, 'lang'=>app()->getLocale()]) }}">{{ $entry[app()->getLocale()][0] }}</a>
            @endforeach
            </section>
          @endforeach
        </div></details>
        <a href="{{ route('delegate.account', ['lang'=>app()->getLocale()]) }}">{{ __('My Registration') }}</a>
        @unless(request()->routeIs('home'))<a href="{{ request()->fullUrlWithQuery(['lang'=>app()->getLocale()==='vi'?'en':'vi']) }}">{{ app()->getLocale()==='vi'?'EN':'VI' }}</a>@endunless</div>
    </div>
  </nav>
  <div class="menu-backdrop" aria-hidden="true"></div>
</header>
