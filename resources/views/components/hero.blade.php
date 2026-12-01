<section class="relative bg-gray-50 py-12">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid gap-8">
      <div class="inline-flex items-center gap-2 rounded-md bg-primary/10 px-2.5 py-1 sm:px-3 text-[10px] sm:text-xs font-bold uppercase tracking-wide text-primary">
        <span class="material-symbols-outlined text-xs sm:text-sm">event</span>
        <span>{{ __('Hanoi · East Asia University of Technology') }}</span>
      </div>

      <!-- Hero Image Slider -->
      <div class="relative overflow-hidden rounded-lg shadow-xl">
        <div class="swiper hero-swiper aspect-square sm:aspect-[16/7] w-full">
          <div class="swiper-wrapper">
            @for ($i = 1; $i <= 9; $i++)
              <div class="swiper-slide">
                <div class="w-full h-full bg-cover bg-center" style="background-image: url('{{ route('home.banner', ['slide' => $i]) }}');">
                </div>
              </div>
            @endfor
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
      <!-- Text Content -->
      <div class="flex flex-col gap-4 sm:gap-5 lg:gap-6">
        <h1 class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight sm:leading-tight tracking-tight text-gray-900">
          {{ __('International Conference on Autonomous Agents and Multiagent Systems') }}</h1>
<p class="text-lg text-gray-600">{{ __('Registration has yet to open. Fees, deadlines and hotel booking dates will be published here.') }}</p><a class="self-start rounded-lg bg-primary px-6 py-3 font-bold text-white" href="{{ route('registration.fees', ['lang' => app()->getLocale()]) }}">{{ __('Delegate registration') }}</a>
      </div>
      @push('scripts')
        <script>
          document.addEventListener('DOMContentLoaded', function() {
            new window.Swiper('.hero-swiper', {
              modules: [window.SwiperModules.Pagination, window.SwiperModules.Autoplay, window.SwiperModules.EffectFade],
              effect: 'fade',
              fadeEffect: {
                crossFade: true
              },
              autoplay: {
                delay: 4000,
                disableOnInteraction: false,
              },
              pagination: {
                el: '.hero-swiper .swiper-pagination',
                clickable: true,
                dynamicBullets: true,
              },
              loop: true,
              speed: 1000,
            });
          });
        </script>
      @endpush
    </div>
  </div>
</section>