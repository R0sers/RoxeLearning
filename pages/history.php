<?php
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
$ini  = initials($user['name']);
$uid  = (int)$user['id'];

// Ambil riwayat transaksi
$txRes = $conn->query("
    SELECT t.*, p.name AS pkg_name, p.duration_months
    FROM transactions t
    JOIN packages p ON t.package_id = p.id
    WHERE t.user_id = $uid
    ORDER BY t.created_at DESC
");
$transactions = [];
while ($row = $txRes->fetch_assoc()) $transactions[] = $row;

$statusLabel = [
    'paid'    => ['label'=>'Berhasil',  'color'=>'#22c55e', 'icon'=>'fa-check-circle'],
    'pending' => ['label'=>'Menunggu',  'color'=>'#f59e0b', 'icon'=>'fa-clock'],
    'failed'  => ['label'=>'Gagal',     'color'=>'#ef4444', 'icon'=>'fa-times-circle'],
    'expired' => ['label'=>'Kadaluarsa','color'=>'#aaa',    'icon'=>'fa-ban'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Riwayat Pembelian</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/footer.css">
<link rel="stylesheet" href="../assets/css/history.css">

</head>
<body>

<nav class="navbar">
  <div class="nav-wrap">
    <a href="dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i></a>
    <img src="../assets/img/ROXE.png" alt=""><a href="dashboard.php" class="nav-logo"></a>
    <div style="flex:1"></div>
    <div class="dropdown-wrap">
      <div class="avatar" onclick="toggleDD()"><?= $ini ?></div>
      <div class="dropdown" id="dropdown">
        <div class="dd-profile">
          <div class="dd-av"><?= $ini ?></div>
          <div>
            <div class="dd-name"><?= htmlspecialchars($user['name']) ?></div>
            <div class="dd-uname">@<?= htmlspecialchars($user['username']) ?></div>
          </div>
        </div>
        <div class="dd-divider"></div>
        <a href="dashboard.php"><i class="fa fa-house"></i> Dashboard</a>
        <a href="profile.php"><i class="fa fa-user"></i> Profil Saya</a>
        <a href="buy.php"><i class="fa fa-star"></i> Upgrade Premium</a>
        <div class="dd-divider"></div>
        <a href="../auth/logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="history-wrap">
  <div class="page-title"><i class="fa fa-receipt" style="color:var(--accent);margin-right:.5rem"></i>Riwayat Pembelian</div>
  <p class="page-sub">Semua riwayat transaksi paket premium kamu.</p>

  <?php if (count($transactions) > 0): ?>
  <!-- SUMMARY -->
  <?php
    $totalBayar = array_sum(array_column(array_filter($transactions, fn($t)=>$t['status']==='paid'), 'amount'));
    $totalTx    = count(array_filter($transactions, fn($t)=>$t['status']==='paid'));
    $activePkg  = $user['is_premium'] ? date('d M Y', strtotime($user['premium_until'])) : '—';
  ?>
  <div class="summary-box">
    <div><div class="sum-val"><?= $totalTx ?></div><div class="sum-label">Total Pembelian</div></div>
    <div><div class="sum-val"><?= rupiah($totalBayar) ?></div><div class="sum-label">Total Pengeluaran</div></div>
    <div><div class="sum-val" style="font-size:1rem"><?= $activePkg ?></div><div class="sum-label">Premium Aktif Hingga</div></div>
  </div>

  <!-- DAFTAR TRANSAKSI -->
  <?php foreach($transactions as $tx):
    $st = $statusLabel[$tx['status']] ?? $statusLabel['pending'];
    $isCurrentlyActive = $user['is_premium'] && $tx['status']==='paid'
        && $tx['premium_until'] === $user['premium_until'];
  ?>
  <div class="tx-card">
    <div class="tx-icon">⭐</div>
    <div class="tx-main">
      <div class="tx-pkg">Paket <?= htmlspecialchars($tx['pkg_name']) ?></div>
      <div class="tx-meta">
        <span><i class="fa fa-calendar"></i> Dibeli: <?= date('d M Y, H:i', strtotime($tx['created_at'])) ?></span>
        <span><i class="fa fa-credit-card"></i> <?= htmlspecialchars($tx['payment_method']) ?></span>
        <?php if($tx['status']==='paid' && $tx['premium_start']): ?>
        <span><i class="fa fa-play"></i> Mulai: <?= date('d M Y', strtotime($tx['premium_start'])) ?></span>
        <span><i class="fa fa-stop"></i> Sampai: <?= date('d M Y', strtotime($tx['premium_until'])) ?></span>
        <?php endif; ?>
      </div>
      <div>
        <span class="tx-status" style="color:<?= $st['color'] ?>">
          <i class="fa <?= $st['icon'] ?>"></i> <?= $st['label'] ?>
        </span>
        <?php if($isCurrentlyActive): ?>
        <span class="tx-active-badge"><i class="fa fa-crown"></i> Aktif Sekarang</span>
        <?php endif; ?>
      </div>
    </div>
    <div class="tx-right">
      <div class="tx-amount"><?= rupiah($tx['amount']) ?></div>
      <div style="font-size:.75rem;color:var(--muted);margin-top:.25rem"><?= $tx['duration_months'] ?> bulan</div>
    </div>
  </div>
  <?php endforeach; ?>

  <?php else: ?>
  <div class="empty-state">
    <i class="fa fa-receipt"></i>
    <p style="font-size:1.1rem;font-weight:700;color:var(--text);margin-bottom:.5rem">Belum ada transaksi</p>
    <p>Kamu belum pernah membeli paket premium.<br>Yuk <a href="buy.php">upgrade sekarang</a> dan akses semua materi!</p>
  </div>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
<script>
function toggleDD(){document.getElementById('dropdown').classList.toggle('show');}
document.addEventListener('click',e=>{if(!e.target.closest('.dropdown-wrap'))document.getElementById('dropdown').classList.remove('show');});
</script>
</body>
</html>