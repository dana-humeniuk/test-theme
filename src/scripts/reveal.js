const reveals = document.querySelectorAll("[data-reveal]");
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

if (reveals.length && !reducedMotion.matches) {
  Promise.all([import("aos"), import("aos/dist/aos.css")])
    .then(([{ default: AOS }]) => {
      if (reducedMotion.matches) return;

      for (const element of reveals) {
        element.dataset.aos = element.dataset.reveal;
      }

      AOS.init({
        offset: 24,
        duration: 650,
        easing: "ease-out-cubic",
        once: true,
        disableMutationObserver: true,
      });
    })
    .catch(() => {
      for (const element of reveals) {
        element.removeAttribute("data-aos");
      }
    });
}
