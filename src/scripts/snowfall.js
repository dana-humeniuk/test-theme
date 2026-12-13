const snow = document.querySelector("#holiday-snow");
const toggle = document.querySelector("[data-snow-toggle]");
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
const storageKey = "site-theme-snowfall-paused";

if (snow && toggle) {
  let paused = false;
  try {
    paused = sessionStorage.getItem(storageKey) === "true";
  } catch {
    // The control still works when browser storage is unavailable.
  }

  const update = () => {
    const active = !paused && !reducedMotion.matches;
    snow.hidden = !active;
    toggle.hidden = reducedMotion.matches;
    toggle.setAttribute("aria-pressed", String(active));
  };

  toggle.addEventListener("click", () => {
    paused = !paused;
    update();
    try {
      sessionStorage.setItem(storageKey, String(paused));
    } catch {
      // Keep the new preference for the current page.
    }
  });

  reducedMotion.addEventListener("change", update);
  update();
}
