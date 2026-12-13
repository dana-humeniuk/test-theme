const duration = 1200;
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

if (!reducedMotion.matches && "IntersectionObserver" in window) {
  const counters = new Map();
  const observer = new IntersectionObserver(
    entries => {
      for (const { target, isIntersecting } of entries) {
        if (!isIntersecting) continue;

        observer.unobserve(target);
        counters.get(target)?.();
        counters.delete(target);
      }
    },
    { threshold: 0.5 }
  );

  for (const counter of document.querySelectorAll("[data-counter]")) {
    const finalValue = counter.textContent;
    const parts = /^(\D*)(\d+(?:\.\d{1,3})?)(\D*)$/.exec(finalValue);
    if (!parts) continue;

    const [, prefix, number, suffix] = parts;
    const end = Number(number);
    if (end === 0 || end > Number.MAX_SAFE_INTEGER) continue;

    const decimals = number.split(".")[1]?.length ?? 0;
    const render = value => {
      counter.textContent = prefix + value.toFixed(decimals) + suffix;
    };

    counters.set(counter, () => {
      const startedAt = performance.now();
      const tick = now => {
        const progress = Math.min((now - startedAt) / duration, 1);
        if (progress >= 1 || reducedMotion.matches) {
          counter.textContent = finalValue;
          return;
        }

        render(end * (1 - (1 - progress) ** 3));
        requestAnimationFrame(tick);
      };

      requestAnimationFrame(tick);
    });

    render(0);
    observer.observe(counter);
  }
}
