// Simple toast auto-dismiss helper (for x-toast component)
export function initToastAutoDismiss() {
  document.querySelectorAll('[data-toast-autodismiss]')?.forEach((el) => {
    const duration = Number(el.getAttribute('data-toast-autodismiss')) || 4000;
    setTimeout(() => {
      el.dispatchEvent(new CustomEvent('close-toast', { bubbles: true }));
    }, duration);
  });
}

document.addEventListener('DOMContentLoaded', initToastAutoDismiss);
