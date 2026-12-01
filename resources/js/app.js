import './bootstrap';

// Lightweight storefront UI interactions (no external APIs)
document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const expanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
            mobileMenuBtn.setAttribute('aria-expanded', String(!expanded));
        });
    }

    // Product gallery thumbnail switcher
    const mainImg = document.querySelector('[data-gallery-main]');
    const thumbs = document.querySelectorAll('[data-gallery-thumb]');
    if (mainImg && thumbs.length > 0) {
        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const src = thumb.getAttribute('data-gallery-thumb');
                if (src) {
                    mainImg.setAttribute('src', src);
                    thumbs.forEach((t) => t.classList.remove('ring-2', 'ring-emerald-600'));
                    thumb.classList.add('ring-2', 'ring-emerald-600');
                }
            });
        });
    }
});
