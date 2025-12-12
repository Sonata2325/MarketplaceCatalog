// Basic client-side helpers for filters and infinite scroll placeholder
console.log('catalog.js loaded');

// Autocomplete (placeholder: simple datalist population via fetch /search?q=)
async function setupAutocomplete() {
  const input = document.querySelector('input[name="q"]');
  if (!input) return;
  let timer;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    const q = input.value.trim();
    if (!q) return;
    timer = setTimeout(async () => {
      try {
        // In real app, call suggestion endpoint; here we no-op
        // const res = await fetch(`/suggest?q=${encodeURIComponent(q)}`);
      } catch (e) {}
    }, 250);
  });
}

setupAutocomplete();

