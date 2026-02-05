# SwiperJS Usage Guide

SwiperJS đã được cài đặt và cấu hình trong project. Bạn có thể sử dụng Swiper theo 2 cách:

## Cách 1: Sử dụng Component Blade (Khuyến nghị)

Sử dụng component `<x-swiper>` đã được tạo sẵn:

```blade
<x-swiper 
    :slides="[
        '<div class=\"p-8 bg-blue-500 text-white\">Slide 1</div>',
        '<div class=\"p-8 bg-green-500 text-white\">Slide 2</div>',
        '<div class=\"p-8 bg-red-500 text-white\">Slide 3</div>',
    ]"
    :navigation="true"
    :pagination="true"
    :autoplay="3000"
    :loop="true"
    slides-per-view="1"
    space-between="30"
/>
```

### Các props có sẵn:

- `id`: ID của swiper (mặc định: tự động generate)
- `slides`: Array các slide content (HTML strings)
- `modules`: Array các modules cần sử dụng (navigation, pagination, scrollbar)
- `autoplay`: false hoặc số milliseconds (ví dụ: 3000)
- `loop`: true/false
- `effect`: 'slide', 'fade', 'cube', 'flip', 'coverflow'
- `spaceBetween`: Khoảng cách giữa các slide (px)
- `slidesPerView`: Số slide hiển thị cùng lúc
- `breakpoints`: Object breakpoints cho responsive
- `navigation`: true/false
- `pagination`: true/false
- `scrollbar`: true/false
- `class`: CSS classes bổ sung

### Ví dụ với breakpoints:

```blade
<x-swiper 
    :slides="$imageSlides"
    slides-per-view="1"
    :breakpoints="[
        '640' => ['slidesPerView' => 2, 'spaceBetween' => 20],
        '1024' => ['slidesPerView' => 3, 'spaceBetween' => 30],
    ]"
/>
```

## Cách 2: Sử dụng trực tiếp với JavaScript

Nếu bạn muốn tự control hoàn toàn:

```blade
<div class="swiper" id="my-swiper">
    <div class="swiper-wrapper">
        <div class="swiper-slide">Slide 1</div>
        <div class="swiper-slide">Slide 2</div>
        <div class="swiper-slide">Slide 3</div>
    </div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    new window.Swiper('#my-swiper', {
        modules: [window.SwiperModules.Navigation, window.SwiperModules.Pagination],
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        autoplay: {
            delay: 3000,
        },
        loop: true,
    });
});
</script>
@endpush
```

## Các Modules có sẵn:

- `window.SwiperModules.Navigation` - Navigation arrows
- `window.SwiperModules.Pagination` - Pagination dots
- `window.SwiperModules.Scrollbar` - Scrollbar
- `window.SwiperModules.Autoplay` - Auto play
- `window.SwiperModules.EffectFade` - Fade effect
- `window.SwiperModules.EffectCube` - Cube effect
- `window.SwiperModules.EffectFlip` - Flip effect
- `window.SwiperModules.EffectCoverflow` - Coverflow effect

## CSS Classes có sẵn:

Tất cả các CSS classes của Swiper đã được import, bạn có thể sử dụng:
- `.swiper`
- `.swiper-wrapper`
- `.swiper-slide`
- `.swiper-button-next`
- `.swiper-button-prev`
- `.swiper-pagination`
- `.swiper-scrollbar`

## Tùy chỉnh CSS:

Bạn có thể thêm custom CSS vào `resources/css/app.css` để tùy chỉnh giao diện Swiper.

