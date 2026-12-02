<?php
$title = 'Dashboard';
require '_top.php';
$pdo = db();

$ord = $pdo->query("SELECT COUNT(*) n, COALESCE(SUM(CASE WHEN status<>'batal' THEN total END),0) omzet FROM orders")->fetch();
$takeaway = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE alamat='Take away' AND DATE(created_at)=CURDATE() AND status<>'batal'")->fetchColumn();
$loginToday = (int)$pdo->query("SELECT COUNT(*) FROM login_logs WHERE status='berhasil' AND DATE(created_at)=CURDATE()")->fetchColumn();

// 14 hari terakhir
$days = [];
for ($i = 13; $i >= 0; $i--) $days[date('Y-m-d', strtotime("-$i day"))] = ['omzet' => 0, 'ok' => 0, 'gagal' => 0];
foreach ($pdo->query("SELECT DATE(created_at) d, SUM(total) t FROM orders WHERE status<>'batal' AND created_at >= CURDATE() - INTERVAL 13 DAY GROUP BY d") as $r)
    if (isset($days[$r['d']])) $days[$r['d']]['omzet'] = (int)$r['t'];
foreach ($pdo->query("SELECT DATE(created_at) d, status, COUNT(*) n FROM login_logs WHERE created_at >= CURDATE() - INTERVAL 13 DAY GROUP BY d, status") as $r)
    if (isset($days[$r['d']])) $days[$r['d']][$r['status'] === 'berhasil' ? 'ok' : 'gagal'] = (int)$r['n'];

$top = $pdo->query("SELECT nama_produk n, SUM(qty) q FROM order_items GROUP BY nama_produk ORDER BY q DESC LIMIT 6")->fetchAll();
$stat = $pdo->query("SELECT status, COUNT(*) n FROM orders GROUP BY status")->fetchAll();

$data = [
  'labels' => array_map(fn($d) => date('d/m', strtotime($d)), array_keys($days)),
  'omzet' => array_column($days, 'omzet'),
  'ok' => array_column($days, 'ok'),
  'gagal' => array_column($days, 'gagal'),
  'topNama' => array_column($top, 'n'),
  'topQty' => array_map('intval', array_column($top, 'q')),
  'stNama' => array_column($stat, 'status'),
  'stN' => array_map('intval', array_column($stat, 'n')),
];
?>
<h1 class="h1-sm">Dashboard</h1>
<div class="stats">
  <div class="stat"><span>Total pesanan</span><strong><?= (int)$ord['n'] ?></strong></div>
  <div class="stat"><span>Pendapatan (tanpa batal)</span><strong><?= rupiah($ord['omzet']) ?></strong></div>
  <div class="stat"><span>Take away hari ini</span><strong><?= $takeaway ?></strong></div>
  <div class="stat"><span>Login berhasil hari ini</span><strong><?= $loginToday ?></strong></div>
</div>
<div class="charts">
  <div class="chart-box"><h3>Pendapatan 14 hari terakhir</h3><canvas id="cOmzet"></canvas></div>
  <div class="chart-box"><h3>Menu terlaris</h3><canvas id="cTop"></canvas></div>
  <div class="chart-box"><h3>Status pesanan</h3><canvas id="cStatus"></canvas></div>
  <div class="chart-box"><h3>Aktivitas login</h3><canvas id="cLogin"></canvas></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const D = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
const green = '#6e4027', rose = '#b0541f', pal = ['#6e4027', '#b0541f', '#e0a23b', '#a47551', '#d7995c', '#8a6a52'];
new Chart(cOmzet, { type: 'line', data: { labels: D.labels, datasets: [{ label: 'Rupiah', data: D.omzet, borderColor: green, backgroundColor: 'rgba(44,90,67,.15)', fill: true, tension: .35 }] }, options: { plugins: { legend: { display: false } } } });
new Chart(cTop, { type: 'bar', data: { labels: D.topNama, datasets: [{ label: 'Terjual', data: D.topQty, backgroundColor: rose }] }, options: { indexAxis: 'y', plugins: { legend: { display: false } } } });
new Chart(cStatus, { type: 'doughnut', data: { labels: D.stNama, datasets: [{ data: D.stN, backgroundColor: pal }] } });
new Chart(cLogin, { type: 'bar', data: { labels: D.labels, datasets: [{ label: 'Berhasil', data: D.ok, backgroundColor: green }, { label: 'Gagal', data: D.gagal, backgroundColor: rose }] }, options: { scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } } } });
</script>
<?php require '_bottom.php'; ?>
