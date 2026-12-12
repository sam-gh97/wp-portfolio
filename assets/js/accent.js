const COLOURS = ['#c1121f', '#b69121', '#510087'];

export default function initAccent() {
  const root = document.documentElement;
  let i = Number(localStorage.getItem('accent')) || 0;
  root.style.setProperty('--accent', COLOURS[i]);

  document.querySelectorAll('[data-accent-toggle]').forEach((btn) =>
    btn.addEventListener('click', () => {
      i = (i + 1) % COLOURS.length;
      root.style.setProperty('--accent', COLOURS[i]);
      localStorage.setItem('accent', i);
    })
  );
}
