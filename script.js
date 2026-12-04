const svg = document.getElementById("svg");
const curve = "M0 502S175 272 500 272s500 230 500 230V0H0Z";
const flat = "M0 2S175 1 500 1s500 1 500 1V0H0Z";

const tl = gsap.timeline({
  onComplete: () => {
    document.body.style.overflow = "visible";
  },
});

// Animate loader heading
tl.from(".loader-wrap-heading h1", {
  y: 200,
  opacity: 0,
  duration: 1,
  ease: "power3.out",
});

// Morph SVG curve
tl.to(
  svg,
  {
    duration: 0.8,
    attr: { d: curve },
    ease: "power2.inOut",
  },
  "+=0.2"
).to(svg, {
  duration: 0.8,
  attr: { d: flat },
  ease: "power2.inOut",
});

// Slide loader up and hide it
tl.to(".loader-wrap", {
  y: "-100%",
  duration: 1,
  ease: "power4.inOut",
});

tl.set(".loader-wrap", {
  display: "none",
});

// Reveal main container content
tl.from(
  ".container",
  {
    y: 100,
    opacity: 0,
    duration: 1,
    ease: "power3.out",
  },
  "-=1"
);

// Animate nav bar
tl.from(
  "nav",
  {
    opacity: 0,
    y: 20,
    duration: 1,
    ease: "power3.out",
  },
  "-=0.8"
);

// 🔁 Continuous logo rotation inside loader
gsap.to(".loader-wrap-heading img", {
  rotation: 360,
  repeat: -1,
  ease: "linear",
  duration: 6,
});// 🟢 Add logo scale animation
tl.fromTo(
  "#logo",
  { scale: 0, opacity: 0 },
  { scale: 1, opacity: 1, duration: 1, ease: "power3.out" },
  "-=0.8"
);

// ♾️ Then a smooth one-time rotation
tl.to(
  "#logo",
  {
    // rotation: 360,
    duration: 0.6,
    repeat: 0, // ❗ only one rotation
    ease: "linear",
    transformOrigin: "50% 50%",
  },
  "-=0.3" // slight overlap with end of scale for smoothness
);


