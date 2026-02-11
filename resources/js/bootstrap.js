import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Import jQuery (required for Slick)
import $ from 'jquery';
window.$ = window.jQuery = $;

// Import Slick Carousel
import 'slick-carousel';

// Import Bootstrap JavaScript components
import * as bootstrap from 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Make Bootstrap available globally
window.bootstrap = bootstrap;

// Initialize tooltips and popovers automatically
document.addEventListener('DOMContentLoaded', function () {
    // Initialize all tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize all popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});
