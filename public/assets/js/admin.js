/* Back-office : graphiques du tableau de bord (données fournies par le serveur). */
document.addEventListener('DOMContentLoaded', () => {
  const src = document.getElementById('donnees-graph');
  if (!src || !window.Chart) return;
  const { graph, donut } = JSON.parse(src.textContent);
  Chart.defaults.font.family = 'Nunito, Arial, sans-serif'; Chart.defaults.color = '#6B7385';
  const fmt = (v) => new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 2 }).format(v);
  new Chart(document.getElementById('a-chart'), {
    type: 'bar',
    data: { labels: graph.mois, datasets: [
      { label: 'Encaissé', data: graph.encaisse, backgroundColor: '#0B2E6B', borderRadius: 8, maxBarThickness: 38 },
      { label: 'Prévu', data: graph.prevu, type: 'line', borderColor: '#4A9E2F', backgroundColor: '#4A9E2F', tension: .35, pointRadius: 4, borderWidth: 3 }] },
    options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, font: { weight: 700 } } }, tooltip: { callbacks: { label: (c) => `${c.dataset.label} : ${fmt(c.parsed.y)} M F CFA` } } },
      scales: { y: { beginAtZero: true, grid: { color: '#EEF0F4' }, ticks: { callback: (v) => fmt(v) + ' M' } }, x: { grid: { display: false } } } },
  });
  new Chart(document.getElementById('a-donut'), {
    type: 'doughnut',
    data: { labels: donut.map((d) => d.libelle), datasets: [{ data: donut.map((d) => d.n), backgroundColor: ['#4A9E2F', '#0B2E6B', '#E39B26', '#D93B3B'], borderWidth: 0 }] },
    options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } },
  });
});
