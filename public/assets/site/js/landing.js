(() => {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('match-enter');
            observer.unobserve(entry.target);
        }
    });
    function observeSections() {
        observer.disconnect();
        document.querySelectorAll('.match-heading, .training-slot, .cup-ticket, .coach-profile, .award-story, footer')
            .forEach(item => {
                if (!item.classList.contains('match-enter')) observer.observe(item);
            });
    }
    observeSections();
    document.addEventListener('live:updated', observeSections);
})();
(() => {
    const frame = document.querySelector('.match-photo');
    if (!frame) return;
    frame.addEventListener('error', event => {
        if (event.target instanceof HTMLImageElement) event.target.hidden = true;
    }, true);
    const photo = frame.querySelector('img');
    if (photo?.complete && !photo.naturalWidth) photo.hidden = true;
})();
