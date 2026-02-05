import './bootstrap';
import Alpine from 'alpinejs';

// Import Swiper styles
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/scrollbar';
import 'swiper/css/effect-fade';
import 'swiper/css/effect-cube';
import 'swiper/css/effect-flip';
import 'swiper/css/effect-coverflow';

// Import Swiper JS
import Swiper from 'swiper';
import { Navigation, Pagination, Scrollbar, Autoplay, EffectFade, EffectCube, EffectFlip, EffectCoverflow } from 'swiper/modules';

// Make Swiper available globally
window.Swiper = Swiper;
window.SwiperModules = {
    Navigation,
    Pagination,
    Scrollbar,
    Autoplay,
    EffectFade,
    EffectCube,
    EffectFlip,
    EffectCoverflow
};

window.Alpine = Alpine;
Alpine.start();
