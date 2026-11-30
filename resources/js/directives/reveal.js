/**
 * Global Scroll Reveal Directive (v-reveal)
 *
 * Ultra-smooth, GPU-accelerated scroll reveal using native IntersectionObserver.
 * Features:
 * - Directional reveals (fade-up, fade-down, fade-left, fade-right, scale-up, fade)
 * - Configurable delay, duration, and translation distance
 * - Automatic cleanup after animation ends (prevents conflicts with hover transforms)
 * - Respects prefers-reduced-motion media query
 * - Threshold and rootMargin optimized for seamless viewport entrance
 */

const observers = new WeakMap();

export const vReveal = {
  mounted(el, binding) {
    // 1. Accessibility: Check prefers-reduced-motion
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      el.classList.add('is-revealed');
      return;
    }

    // 2. Parse options
    let type = 'fade-up';
    let delay = 0;
    let duration = 650;
    let distance = '20px';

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
      if (binding.value.duration !== undefined) duration = Number(binding.value.duration) || 650;
      if (binding.value.distance) distance = binding.value.distance;
    }

    const typeClass = `reveal-${type}`;
    el.classList.add('reveal-item', typeClass);
    el.style.setProperty('--reveal-delay', `${delay}ms`);
    el.style.setProperty('--reveal-duration', `${duration}ms`);
    if (distance) {
      el.style.setProperty('--reveal-distance', distance);
    }

    // 3. Create IntersectionObserver
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            // Add revealed class to start CSS transition
            el.classList.add('is-revealed');
            observer.unobserve(el);
            observers.delete(el);

            // Clean up reveal classes and inline properties once the animation completes
            // This ensures hover effects (e.g. scale, translate) work without any interference
            const cleanupTime = duration + delay + 120;
            setTimeout(() => {
              el.classList.remove('reveal-item', typeClass, 'is-revealed');
              el.style.removeProperty('--reveal-delay');
              el.style.removeProperty('--reveal-duration');
              el.style.removeProperty('--reveal-distance');
            }, cleanupTime);
          }
        });
      },
      {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.08,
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
