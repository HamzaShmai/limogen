
(function () {
    const section = document.querySelector('.pp-hero-section');
    const image   = document.querySelector('.scroll-zoom-target');
    if (!section || !image) return;

    const maxScale = 1; // kitna zoom in (1.15 = 15%)

    function onScroll() {
        const rect = section.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        const sectionHeight = rect.height || section.offsetHeight;

        // agar section viewport se bahar ho to normal size
        if (rect.bottom < 0 || rect.top > windowHeight) {
            image.style.transform = 'scale(1)';
            return;
        }

        // 0 → 1 progress
        let progress = (windowHeight - rect.top) / (windowHeight + sectionHeight);
        if (progress < 0) progress = 0;
        if (progress > 1) progress = 1;

        let scale;
        // first half: zoom IN
        if (progress <= 0.5) {
            const p = progress / 0.5; // 0–1
            scale = 1 + (maxScale - 0.5) * p;
        } 
        // second half: zoom OUT
        else {
            const p = (progress - 1) / 0.5; // 0–1
            scale = maxScale - (maxScale - 1) * p;
        }

        image.style.transform = 'scale(' + scale.toFixed(3) + ')';
    }

    document.addEventListener('scroll', onScroll);
    window.addEventListener('resize', onScroll);
    onScroll();
})();
