@props([
    'id' => 'swiper-' . uniqid(),
    'slides' => [],
    'modules' => ['navigation', 'pagination'],
    'autoplay' => false,
    'loop' => false,
    'effect' => 'slide', // slide, fade, cube, flip, coverflow
    'spaceBetween' => 30,
    'slidesPerView' => 1,
    'breakpoints' => [],
    'class' => '',
    'navigation' => true,
    'pagination' => true,
    'scrollbar' => false,
])

<div class="swiper {{ $class }}" id="{{ $id }}">
    <div class="swiper-wrapper">
        @foreach($slides as $slide)
            <div class="swiper-slide">
                {!! $slide !!}
            </div>
        @endforeach
    </div>
    
    @if($navigation)
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    @endif
    
    @if($pagination)
        <div class="swiper-pagination"></div>
    @endif
    
    @if($scrollbar)
        <div class="swiper-scrollbar"></div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const swiperConfig = {
        modules: [
            @if(in_array('navigation', $modules)) window.SwiperModules.Navigation, @endif
            @if(in_array('pagination', $modules)) window.SwiperModules.Pagination, @endif
            @if(in_array('scrollbar', $modules)) window.SwiperModules.Scrollbar, @endif
            @if($autoplay) window.SwiperModules.Autoplay, @endif
            @if($effect === 'fade') window.SwiperModules.EffectFade, @endif
            @if($effect === 'cube') window.SwiperModules.EffectCube, @endif
            @if($effect === 'flip') window.SwiperModules.EffectFlip, @endif
            @if($effect === 'coverflow') window.SwiperModules.EffectCoverflow, @endif
        ].filter(Boolean),
        spaceBetween: {{ $spaceBetween }},
        slidesPerView: {{ $slidesPerView }},
        loop: {{ $loop ? 'true' : 'false' }},
        @if($effect !== 'slide')
        effect: '{{ $effect }}',
        @endif
        @if($autoplay)
        autoplay: {
            delay: {{ is_numeric($autoplay) ? $autoplay : 3000 }},
            disableOnInteraction: false,
        },
        @endif
        @if($navigation)
        navigation: {
            nextEl: '#{{ $id }} .swiper-button-next',
            prevEl: '#{{ $id }} .swiper-button-prev',
        },
        @endif
        @if($pagination)
        pagination: {
            el: '#{{ $id }} .swiper-pagination',
            clickable: true,
        },
        @endif
        @if($scrollbar)
        scrollbar: {
            el: '#{{ $id }} .swiper-scrollbar',
        },
        @endif
        @if(!empty($breakpoints))
        breakpoints: @json($breakpoints),
        @endif
    };
    
    new window.Swiper('#{{ $id }}', swiperConfig);
});
</script>
@endpush

