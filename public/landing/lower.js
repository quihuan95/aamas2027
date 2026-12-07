(() => {
  const sections = document.querySelectorAll("[data-lower-reveal], [data-lower-words]");
  if (!("IntersectionObserver" in window) || matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const track = document.querySelector(".sponsors-track");
  if (track) {
    const startLoop = () => {
      const distance = track.firstElementChild.getBoundingClientRect().width;
      const loop = track.animate(
        [{ transform: "translateX(0)" }, { transform: `translateX(-${distance}px)` }],
        { duration: distance / 40 * 1000, iterations: Infinity }
      );
      track.parentElement.addEventListener("pointerenter", () => loop.updatePlaybackRate(.5));
      track.parentElement.addEventListener("pointerleave", () => loop.updatePlaybackRate(1));
    };
    if (document.readyState === "complete") startLoop();
    else window.addEventListener("load", startLoop, { once: true });
  }

  const reveal = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      entry.target.classList.remove("lower-pending", "lower-words-pending");
      reveal.unobserve(entry.target);
    }
  });

  for (const section of sections) {
    if (section.hasAttribute("data-lower-words")) {
      const words = section.textContent.trim().split(/\s+/);
      section.replaceChildren();
      words.forEach((word, index) => {
        const span = document.createElement("span");
        span.textContent = word;
        span.style.display = "inline-block";
        span.style.setProperty("--word-delay", index * 0.045 + "s");
        section.append(span, " ");
      });
      section.classList.add("lower-words-pending");
    } else {
      section.classList.add("lower-pending");
    }
    reveal.observe(section);
  }
})();
