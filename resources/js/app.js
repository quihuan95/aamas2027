import './package-chooser';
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

document.addEventListener('change', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.matches('[data-file-input]')) {
        return;
    }

    const label = input.closest('label')?.querySelector('[data-file-name]');
    const file = input.files?.[0];
    const maxBytes = 5 * 1024 * 1024;
    const allowed = (input.getAttribute('accept') || '')
        .split(',')
        .map((ext) => ext.trim().toLowerCase())
        .filter(Boolean);
    const extension = file ? `.${file.name.split('.').pop().toLowerCase()}` : '';

    let error = '';
    if (file && file.size > maxBytes) {
        error = `"${file.name}" is larger than 5 MB. Please choose a smaller file.`;
    } else if (file && allowed.length && !allowed.includes(extension)) {
        error = `"${file.name}" is not allowed. Please upload a JPG, PNG or PDF file.`;
    }

    if (error) {
        input.value = '';
        window.alert(error);
    }

    if (label) {
        label.textContent = error ? error : (input.files?.length ? input.files[0].name : 'No file chosen');
        label.classList.toggle('text-red-600', Boolean(error));
        label.classList.toggle('text-gray-600', !error);
    }
});

window.Alpine = Alpine;
Alpine.start();
