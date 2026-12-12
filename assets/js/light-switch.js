export default function initLightSwitch() {
  const root = document.documentElement;
  let on = localStorage.getItem('lights') !== 'off';

  const apply = () => {
    root.classList.toggle('dark', !on);
    document.querySelectorAll('[data-light-switch]').forEach((btn) =>
      btn.setAttribute('aria-pressed', String(on))
    );
  };

  apply();

  document.querySelectorAll('[data-light-switch]').forEach((btn) =>
    btn.addEventListener('click', () => {
      on = !on;
      localStorage.setItem('lights', on ? 'on' : 'off');
      apply();
    })
  );
}
