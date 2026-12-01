<section class="bg-primary py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="mb-4 text-3xl font-bold text-white sm:text-4xl">{{ __('Conference information') }}</h2>
</div><div class="grid gap-6 md:grid-cols-3">
@foreach (['packages' => ['Package','event'], 'authors' => ['For authors','description'], 'hotel' => ['Staying in Hanoi','hotel']] as $id => [$title,$icon])
            <a href="{{ route('registration.fees', ['lang' => app()->getLocale()]) }}#{{ $id }}" 
               class="group bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition-all border border-white/20 hover:border-white/40">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/20 group-hover:bg-white transition-colors">
                        <span class="material-symbols-outlined text-white text-2xl">{{ $icon }}</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-white transition-colors">{{ __($title) }}</h3>
                        
                    </div>
                </div>
            </a>
@endforeach
</div></div></section>