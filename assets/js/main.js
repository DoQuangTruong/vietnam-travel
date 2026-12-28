document.addEventListener('DOMContentLoaded', () => {
    // 1. Bật/tắt khung tìm kiếm góc trên bên phải
    const searchToggle = document.getElementById('searchToggle');
    const searchPopover = document.getElementById('searchPopover');
    const searchInput = document.getElementById('headerSearchInput');

    if (searchToggle && searchPopover) {
        searchToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = searchPopover.hasAttribute('hidden');
            if (isHidden) {
                searchPopover.removeAttribute('hidden');
                searchToggle.setAttribute('aria-expanded', 'true');
                if (searchInput) searchInput.focus();
            } else {
                searchPopover.setAttribute('hidden', '');
                searchToggle.setAttribute('aria-expanded', 'false');
            }
        });

        searchPopover.addEventListener('click', (e) => e.stopPropagation());

        document.addEventListener('click', () => {
            searchPopover.setAttribute('hidden', '');
            searchToggle.setAttribute('aria-expanded', 'false');
        });
    }

    // 2. Slide địa danh tràn viền tự động chuyển mỗi 5 giây
    const slider = document.getElementById('heroSlider');
    if (slider) {
        const slides = slider.querySelectorAll('.hero-slide');
        const dots = slider.querySelectorAll('.hero-dot');
        const prevBtn = slider.querySelector('.hero-arrow.prev');
        const nextBtn = slider.querySelector('.hero-arrow.next');
        let current = 0;
        let timer = null;

        function goToSlide(index) {
            slides[current].classList.remove('active');
            if (dots[current]) dots[current].classList.remove('active');

            current = (index + slides.length) % slides.length;

            slides[current].classList.add('active');
            if (dots[current]) dots[current].classList.add('active');
        }

        function startAutoPlay() {
            stopAutoPlay();
            timer = setInterval(() => goToSlide(current + 1), 2000);
        }

        function stopAutoPlay() {
            if (timer) clearInterval(timer);
        }

        if (nextBtn) nextBtn.addEventListener('click', () => { goToSlide(current + 1); startAutoPlay(); });
        if (prevBtn) prevBtn.addEventListener('click', () => { goToSlide(current - 1); startAutoPlay(); });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                goToSlide(Number(dot.dataset.index));
                startAutoPlay();
            });
        });

        slider.addEventListener('mouseenter', stopAutoPlay);
        slider.addEventListener('mouseleave', startAutoPlay);

        startAutoPlay();
    }
});