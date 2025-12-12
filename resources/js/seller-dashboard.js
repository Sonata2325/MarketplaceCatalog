import { renderBarChart } from './charts.js';

async function fetchJSON(url) {
  const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
  return res.json();
}

document.addEventListener('DOMContentLoaded', async () => {
  const stocks = await fetchJSON('/api/seller/analytics/product-stocks');
  const ratings = await fetchJSON('/api/seller/analytics/product-ratings');

  const c1 = document.getElementById('chartSellerStocks');
  const c2 = document.getElementById('chartSellerRatings');
  if (c1) {
    const ctx1 = c1.getContext('2d');
    renderBarChart(ctx1, stocks.labels, stocks.values, 'Stock');
  }
  if (c2) {
    const ctx2 = c2.getContext('2d');
    renderBarChart(ctx2, ratings.labels, ratings.values, 'Average Rating');
  }
});
