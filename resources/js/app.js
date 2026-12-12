const toggle = document.getElementById('menu-toggle');
const menu = document.getElementById('menu-mobile');

function setMenu(open) {
  menu.hidden = !open;
  toggle.setAttribute('aria-expanded', open);
  toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
  toggle.querySelector('[data-icon="menu"]').hidden = open;
  toggle.querySelector('[data-icon="close"]').hidden = !open;
}

toggle?.addEventListener('click', () => setMenu(menu.hidden));

document.getElementById('site-header')?.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && !menu.hidden) {
    setMenu(false);
    toggle.focus();
  }
});

menu?.querySelectorAll('a[href^="#"]').forEach((a) => {
  a.addEventListener('click', () => {
    setMenu(false);
    const id = a.getAttribute('href').slice(1);
    requestAnimationFrame(() => document.getElementById(id)?.focus({ preventScroll: true }));
  });
});