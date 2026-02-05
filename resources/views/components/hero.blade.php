<section class="relative bg-gray-50 py-12 sm:py-16 md:py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 sm:gap-10 lg:gap-12 lg:grid-cols-2">
            <!-- Text Content -->
            <div class="flex flex-col gap-4 sm:gap-5 lg:gap-6">
                <div
                    class="inline-flex items-center gap-2 rounded-lg bg-primary/10 px-2.5 py-1 sm:px-3 text-[10px] sm:text-xs font-bold uppercase tracking-wide text-primary">
                    <span class="material-symbols-outlined text-xs sm:text-sm">event</span>
                    <span>December 09-10, 2026</span>
                </div>
                <h1
                    class="font-display text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight sm:leading-tight tracking-tight text-gray-900">
                    Welcome to the <br class="hidden sm:block">
                    <span class="sm:inline">2<sup>nd</sup> International Conference on</span> <br class="hidden sm:block">
                    <span class="text-primary">Data Science, AI</span> <br class="hidden sm:block">
                    <span class="sm:inline">and <span class="text-primary">Applications</span></span>
                </h1>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed text-justify">
                    We are excited to welcome you to the 2<sup>nd</sup> International Conference on Data Science, AI and Application (ICDSAIA 2026), where experts, researchers, and innovators from around the world will gather to explore the latest advancements in Data Science, Artificial Intelligence, and their real-world applications. Over the course of the conference, you'll engage with thought leaders, collaborate with peers, and discover groundbreaking solutions that are shaping the future of these transformative fields
                </p>
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 pt-2">
                    <a class="inline-flex h-11 sm:h-12 items-center justify-center rounded-lg bg-primary px-5 sm:px-6 text-sm sm:text-base font-bold text-white transition-colors hover:bg-primary-dark w-full sm:w-auto"
                        href="{{ route('authors.call-for-paper') }}">
                        Call for Papers
                    </a>
                    <a class="inline-flex h-11 sm:h-12 items-center justify-center rounded-lg border border-gray-300 bg-white px-5 sm:px-6 text-sm sm:text-base font-bold text-gray-700 transition-colors hover:bg-gray-50 w-full sm:w-auto"
                        href="#">
                        Download Brochure
                    </a>
                </div>
            </div>
            <!-- Hero Image Slider -->
            <div class="relative overflow-hidden rounded-xl sm:rounded-2xl shadow-xl">
                <div class="swiper hero-swiper aspect-square sm:aspect-[4/5] lg:aspect-[3/4] w-full">
                    <div class="swiper-wrapper">
                        @for($i = 1; $i <= 6; $i++)
                            <div class="swiper-slide">
                                <div class="w-full h-full bg-cover bg-center"
                                    style="background-image: url('{{ asset('storage/slider_home/' . $i . '.jpg') }}');">
                                </div>
                            </div>
                        @endfor
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                <!-- Decorative overlay card -->
                <div
                    class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6 rounded-lg bg-white/90 p-3 sm:p-4 backdrop-blur shadow-lg z-10">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div
                            class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center rounded-full bg-primary/20 text-primary flex-shrink-0">
                            <span class="material-symbols-outlined text-base sm:text-lg">location_on</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-bold text-gray-900 leading-tight">Phan Tay Nhac Street, Xuan Phuong Ward, Hanoi, Vietnam</p>
                            <p class="text-[10px] sm:text-xs text-gray-600 mt-0.5">EAST ASIA UNIVERSITY OF TECHNOLOGY</p>
                        </div>
                    </div>
                </div>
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


