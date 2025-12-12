import { renderBarChart, renderPieChart, renderLineChart } from './charts.js';

async function fetchJSON(url) {
  const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
  return res.json();
}

document.addEventListener('DOMContentLoaded', async () => {
  // Use data injected from controller instead of fetching via API (avoids auth issues)
  const data = window.__ADMIN_DATA__ || {};
  const prodCat = data.productsByCategory || { labels: [], values: [] };
  const sellersLoc = data.sellersByLocation || { labels: [], values: [] };
  const growth = data.growth || { labels: [], values: [] };

  const ctx1 = document.getElementById('chartProductsByCategory')?.getContext('2d');
  const ctx2 = document.getElementById('chartSellersByLocation')?.getContext('2d');
  const ctx3 = document.getElementById('chartGrowth')?.getContext('2d');

  if (ctx1) renderBarChart(ctx1, prodCat.labels, prodCat.values, 'Products');
  if (ctx2) renderPieChart(ctx2, sellersLoc.labels, sellersLoc.values);
  if (ctx3) renderLineChart(ctx3, growth.labels, growth.values, 'User Registrations');
});

