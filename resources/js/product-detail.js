console.log('product-detail.js loaded');

// Simple quantity selector (placeholder)
document.addEventListener('DOMContentLoaded', () => {
  const qtyInput = document.querySelector('[data-qty]');
  const inc = document.querySelector('[data-qty-inc]');
  const dec = document.querySelector('[data-qty-dec]');
  if (!qtyInput || !inc || !dec) return;
  inc.addEventListener('click', () => qtyInput.value = Number(qtyInput.value || 1) + 1);
  dec.addEventListener('click', () => qtyInput.value = Math.max(1, Number(qtyInput.value || 1) - 1));
});

