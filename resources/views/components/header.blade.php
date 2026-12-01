@php($locale = app()->getLocale())
<header class="sticky top-0 z-50 border-b border-gray-200 bg-white" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-4 px-4 py-3 sm:px-6">
        <a href="{{ route('home', ['lang' => $locale]) }}" class="mr-auto text-xl font-bold">AAMAS 2027</a>
        <button class="rounded border px-3 py-2 lg:hidden" @click="open = !open" aria-controls="conference-nav" :aria-expanded="open.toString()">Menu</button>
        <nav id="conference-nav" aria-label="{{ $locale === 'vi' ? 'Điều hướng chính' : 'Main navigation' }}" :class="{ 'hidden': !open }" class="hidden order-last w-full flex-col gap-1 text-sm font-semibold lg:order-none lg:flex lg:w-auto lg:flex-row lg:items-center">
            @foreach (collect(config('conference_guide'))->except('on-site') as $topic => $guide)
                <div class="relative group" x-data="{ expanded: false }"
                    @pointerenter="if ($event.pointerType === 'mouse' && window.matchMedia('(min-width: 64rem)').matches) expanded = true"
                    @pointerleave="if ($event.pointerType === 'mouse') expanded = false"
                    @click.outside="expanded = false" @focusout="if (!$el.contains($event.relatedTarget)) expanded = false"
                    @keydown.escape.stop="expanded = false; $refs.trigger.focus()">
                    <button type="button" x-ref="trigger" @click="expanded = $event.detail && $event.pointerType === 'mouse' && window.matchMedia('(min-width: 64rem)').matches ? true : !expanded"
                        :aria-expanded="expanded.toString()" aria-controls="guide-{{ $topic }}"
                        class="flex items-center gap-1 px-2 py-2 text-sm font-medium text-gray-600 hover:text-primary">
                        {{ $guide['label'][$locale] }}
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_drop_down</span>
                    </button>
                    <div id="guide-{{ $topic }}" x-show="expanded" x-cloak class="lg:absolute lg:left-0 lg:top-full lg:z-50 lg:w-64 lg:pt-2">
                      <div class="rounded-lg border border-gray-200 bg-white py-2 lg:shadow-lg">
                        @if ($topic === 'register')
                            <a class="block px-4 py-2 text-sm font-normal text-gray-700 hover:bg-primary/10 hover:text-primary" href="{{ route('registration.fees', ['lang' => $locale]) }}">{{ $locale === 'vi' ? 'Gói và phí tham dự' : 'Packages and Fees' }}</a>
                        @endif
                        @foreach ($guide['sections'] as $id => $section)
                            <a class="block px-4 py-2 text-sm font-normal text-gray-700 hover:bg-primary/10 hover:text-primary" href="{{ route('conference.guide', ['topic' => $topic, 'section' => $id, 'lang' => $locale]) }}">{{ $section[$locale][0] }}</a>
                        @endforeach
                      </div>
                    </div>
                </div>
            @endforeach
            @if (session()->has('delegate_email'))
                <a class="block lg:hidden rounded bg-primary px-4 py-2 text-white" href="{{ route('delegate.account', ['lang' => $locale]) }}">{{ $locale === 'vi' ? 'Đăng ký của tôi' : 'My Registration' }}</a>
            @else
                <a class="block lg:hidden rounded bg-primary px-4 py-2 text-white" href="{{ route('delegate.show', ['lang' => $locale]) }}">{{ $locale === 'vi' ? 'Đăng ký ngay' : 'Register Now' }}</a>
            @endif
        </nav>
        <form method="get" action="{{ url()->current() }}" @submit="$el.action = window.location.pathname + window.location.hash">
            @foreach (request()->except('lang') as $key => $value)
                @if (is_scalar($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
            @endforeach
            <button type="submit" name="lang" value="{{ $locale === 'vi' ? 'en' : 'vi' }}" role="switch"
                aria-label="{{ $locale === 'vi' ? 'Ngôn ngữ tiếng Việt' : 'Vietnamese language' }}" aria-checked="{{ $locale === 'vi' ? 'true' : 'false' }}"
                class="inline-flex items-center rounded-full border border-gray-300 bg-gray-100 p-1 text-xs font-bold">
                @foreach (['en', 'vi'] as $code)
                    <span aria-hidden="true" class="rounded-full px-2 py-1 {{ $locale === $code ? 'bg-primary text-white' : 'text-gray-600' }}">{{ strtoupper($code) }}</span>
                @endforeach
            </button>
        </form>
            @if (session()->has('delegate_email'))
                <a class="hidden lg:block rounded bg-primary px-4 py-2 text-white" href="{{ route('delegate.account', ['lang' => $locale]) }}">{{ $locale === 'vi' ? 'Đăng ký của tôi' : 'My Registration' }}</a>
            @else
                <a class="hidden lg:block rounded bg-primary px-4 py-2 text-white" href="{{ route('delegate.show', ['lang' => $locale]) }}">{{ $locale === 'vi' ? 'Đăng ký ngay' : 'Register Now' }}</a>
            @endif
    </div>
</header>
