const STORAGE_KEY = 'ui.theme';

function getPreferredTheme() {
  const stored = localStorage.getItem(STORAGE_KEY);
  if (stored === 'light' || stored === 'dark') return stored;
  return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

export function applyTheme(theme) {
  const root = document.documentElement;
  const t = theme || getPreferredTheme();
  if (t === 'dark') {
    root.classList.add('dark');
  } else {
    root.classList.remove('dark');
  }
}

export function toggleTheme() {
  const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
  localStorage.setItem(STORAGE_KEY, next);
  applyTheme(next);
}

export function initThemeToggle() {
  applyTheme();
  document.querySelectorAll('[data-theme-toggle]')?.forEach((btn) => {
    btn.addEventListener('click', () => {
      toggleTheme();
      btn.setAttribute('aria-pressed', document.documentElement.classList.contains('dark') ? 'true' : 'false');
    });
  });
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', initThemeToggle);

