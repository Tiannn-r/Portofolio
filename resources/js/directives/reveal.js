/**
 * Global Scroll Reveal Directive (v-reveal)
 *
 * Supports two-way scrolling (re-animates when scrolling up or down).
 * Relaxed, graceful duration (900ms default) with smooth cubic-bezier easing.
 */

const observers = new WeakMap();

export const vReveal = {
  mounted(el, binding) {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      el.classList.add('is-revealed');
      return;
    }

    let type = 'fade-up';
    let delay = 0;
    let duration = 900; // Relaxed, slow, serene default
    let distance = '24px';

    if (binding.arg) {
      type = binding.arg;
    }

    if (typeof binding.value === 'string') {
      type = binding.value;
    } else if (typeof binding.value === 'number') {
      delay = binding.value;
    } else if (typeof binding.value === 'object' && binding.value !== null) {
      if (binding.value.type) type = binding.value.type;
      if (binding.value.delay !== undefined) delay = Number(binding.value.delay) || 0;
      if (binding.value.duration !== undefined) duration = Number(binding.value.duration) || 900;
      if (binding.value.distance) distance = binding.value.distance;
    }

    const typeClass = `reveal-${type}`;
    el.classList.add('reveal-item', typeClass);
    el.style.setProperty('--reveal-delay', `${delay}ms`);
    el.style.setProperty('--reveal-duration', `${duration}ms`);
    if (distance) {
      el.style.setProperty('--reveal-distance', distance);
    }

    // Two-way scroll observer: activates both on scroll down and scroll up
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            // Apply configured stagger delay on entry
            el.style.setProperty('--reveal-delay', `${delay}ms`);
            el.classList.add('is-revealed');
          } else {
            // Reset state when element leaves viewport so it re-animates smoothly on re-entry
            el.style.setProperty('--reveal-delay', '0ms');
            el.classList.remove('is-revealed');
          }
        });
      },
      {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.05,
      }
    );

    observers.set(el, observer);
    observer.observe(el);
  },

  unmounted(el) {
    const observer = observers.get(el);
    if (observer) {
      observer.unobserve(el);
      observers.delete(el);
    }
  },
};

export default vReveal;
