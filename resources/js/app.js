const cards = document.querySelectorAll('.catalog-reveal');

if (cards.length && 'IntersectionObserver' in window && matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    const observer = new IntersectionObserver((entries) => {
        for (const { target, isIntersecting } of entries) {
            if (isIntersecting) {
                target.classList.replace('awaiting-reveal', 'is-revealed');
                observer.unobserve(target);
            }
        }
    });

    for (const card of cards) {
        card.classList.add('awaiting-reveal');
        observer.observe(card);
    }
}
