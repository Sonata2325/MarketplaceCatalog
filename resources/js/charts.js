export function renderBarChart(ctx, labels, values, label = 'Data') {
  new window.Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label,
        data: values,
        backgroundColor: '#3b82f6',
      }],
    },
    options: { responsive: true, maintainAspectRatio: false },
  });
}

export function renderPieChart(ctx, labels, values) {
  const colors = ['#10b981','#f97316','#ef4444','#8b5cf6','#06b6d4','#f59e0b','#22c55e','#e11d48'];
  new window.Chart(ctx, {
    type: 'pie',
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: labels.map((_, i) => colors[i % colors.length]),
      }],
    },
    options: { responsive: true, maintainAspectRatio: false },
  });
}

export function renderLineChart(ctx, labels, values, label = 'Trend') {
  new window.Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label,
        data: values,
        borderColor: '#22c55e',
        fill: false,
      }],
    },
    options: { responsive: true, maintainAspectRatio: false },
  });
}

