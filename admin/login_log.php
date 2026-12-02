<?php
$title = 'Riwayat login';
require '_top.php';
$only = ($_GET['s'] ?? '') === 'gagal';
$sql = 'SELECT l.*, u.nama FROM login_logs l LEFT JOIN users u ON u.id=l.user_id' . ($only ? " WHERE l.status='gagal'" : '') . ' ORDER BY l.id DESC LIMIT 300';
$rows = db()->query($sql)->fetchAll();
?>
<h1 class="h1-sm">Riwayat login</h1>
<div class="chips">
  <a class="chip<?= $only ? '' : ' on' ?>" style="text-decoration:none;color:inherit" href="login_log.php">Semua</a>
  <a class="chip<?= $only ? ' on' : '' ?>" style="text-decoration:none;color:inherit" href="login_log.php?s=gagal">Hanya gagal</a>
</div>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>Waktu</th><th>Nama</th><th>Email</th><th>Status</th><th>IP</th><th>Perangkat</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= e($r['created_at']) ?></td><td><?= e($r['nama'] ?? '-') ?></td><td><?= e($r['email']) ?></td>
    <td><span class="badge b-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td><td><?= e($r['ip']) ?></td><td class="muted"><?= e(substr($r['user_agent'], 0, 60)) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6" class="empty">Belum ada catatan login.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php require '_bottom.php'; ?>
