import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;

// Ask before destructive form submits: <form data-confirm="Delete this room?">
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Keep a chat thread scrolled to the newest message.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-scroll-bottom]').forEach((el) => {
        el.scrollTop = el.scrollHeight;
    });
});

// Statement moment: light the words of [data-statement] one by one while the
// section crosses the screen. Only runs inside its own section.
function initStatements() {
    const sections = [...document.querySelectorAll('[data-statement]')];
    if (!sections.length) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const update = () => {
        sections.forEach((section) => {
            const words = section.querySelectorAll('.statement-word');
            const rect = section.getBoundingClientRect();
            const vh = window.innerHeight;
            // 0 when the section top reaches 85% of the screen, 1 when its middle reaches 40%.
            const start = vh * 0.85;
            const end = vh * 0.4 - rect.height / 2;
            const progress = reduce ? 1 : Math.min(1, Math.max(0, (start - rect.top) / (start - end)));
            const lit = Math.round(progress * words.length);
            words.forEach((word, i) => word.classList.toggle('is-lit', i < lit));
        });
    };
    let queued = false;
    const onScroll = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => { queued = false; update(); });
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    update();
}
document.addEventListener('DOMContentLoaded', initStatements);

Alpine.start();
