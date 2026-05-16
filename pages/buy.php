<?php
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user = getSessionUser($conn);
$ini  = initials($user['name']);

$success = '';
$error   = '';

// ── Proses pembelian ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pkg_id = (int)($_POST['package_id'] ?? 0);
    $method = trim($_POST['payment_method'] ?? '');

    $pkgRes = $conn->query("SELECT * FROM packages WHERE id=$pkg_id AND is_active=1 LIMIT 1");
    if ($pkgRes && $pkgRes->num_rows > 0 && $method) {
        $pkg = $pkgRes->fetch_assoc();

        // Hitung tanggal premium
        $startDt = new DateTime();
        $untilDt = clone $startDt;
        $untilDt->modify("+{$pkg['duration_months']} months");
        $start = $startDt->format('Y-m-d H:i:s');
        $until = $untilDt->format('Y-m-d H:i:s');

        $uid    = $user['id'];
        $amount = $pkg['sale_price'];
        $pm     = $conn->real_escape_string($method);

        // Insert transaksi
        $conn->query("INSERT INTO transactions
            (user_id, package_id, payment_method, amount, status, premium_start, premium_until, paid_at)
            VALUES ($uid, $pkg_id, '$pm', $amount, 'paid', '$start', '$until', NOW())");

        // Update user jadi premium (extend jika masih aktif)
        $curUntil = $user['premium_until'];
        if ($user['is_premium'] && $curUntil && $curUntil > $start) {
            // Extend dari tanggal premium saat ini
            $extBase = new DateTime($curUntil);
            $extBase->modify("+{$pkg['duration_months']} months");
            $newUntil = $extBase->format('Y-m-d H:i:s');
        } else {
            $newUntil = $until;
        }
        $conn->query("UPDATE users SET is_premium=1, premium_until='$newUntil' WHERE id=$uid");

        $success = "Pembelian berhasil! Paket <strong>{$pkg['name']}</strong> aktif hingga <strong>"
                 . date('d M Y', strtotime($newUntil)) . "</strong>.";
        $user = getSessionUser($conn);
    } else {
        $error = 'Pilih paket dan metode pembayaran dengan benar.';
    }
}

// Ambil paket
$packages = $conn->query("SELECT * FROM packages WHERE is_active=1 ORDER BY duration_months");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Get Premium</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/buy.css">
<link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>


<nav class="navbar">
  <div class="nav-wrap">
    <a href="dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i></a>
    <img src="../assets/img/ROXE.png" alt=""><a  href="dashboard.php" class="nav-logo"></a>
    <div style="flex:1"></div>
    <a href="profile.php" class="avatar"><?= $ini ?></a>
  </div>
</nav>

<main style="padding:2rem 1.5rem">
<div style="max-width:1000px;margin:0 auto;display:flex;flex-direction:column;gap:1.5rem">

  <?php if($success): ?>
  <div class="alert alert-success"><i class="fa fa-circle-check"></i> <span><?= $success ?></span>
    <a href="history.php" style="margin-left:auto;color:inherit;font-weight:700;text-decoration:underline">Lihat Riwayat →</a>
  </div>
  <?php endif; ?>
  <?php if($error): ?>
  <div class="alert alert-error"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- STATUS SAAT INI -->
  <?php if($user['is_premium']): ?>
  <div class="current-status premium">
    <i class="fa fa-crown"></i>
    <div>
      <strong>Kamu sudah Premium!</strong>
      <span>Aktif hingga <?= date('d M Y', strtotime($user['premium_until'])) ?></span>
    </div>
    <a href="history.php" class="btn-outline-sm">Riwayat Pembelian</a>
  </div>
  <?php else: ?>
  <div class="current-status free">
    <i class="fa fa-user"></i>
    <div><strong>Akun Gratis</strong><span>Upgrade untuk akses semua materi!</span></div>
  </div>
  <?php endif; ?>

  <!-- BANNER -->
  <div class="prem-banner">
    <div class="prem-features">
      <h3>Paket Premium dapat mengakses :</h3>
      <div class="feat-item"><i class="fa fa-check-circle"></i> Semua materi dari SD, SMP sampai SMA</div>
      <div class="feat-item"><i class="fa fa-check-circle"></i> Quota Practice Infinity</div>
      <div class="feat-item"><i class="fa fa-check-circle"></i> Tanya Mentor Langsung</div>
      <div class="feat-item"><i class="fa fa-check-circle"></i> Akses Soal Tanpa Batas</div>
    </div>
    <div class="prem-title"><div class="get">GET</div><div class="premium">PREMIUM</div></div>
  </div>

  <!-- FORM BELI -->
  <form method="POST" id="buyForm">
    <div class="content-grid">

      <!-- PAKET -->
      <div class="paket-col">
        <?php while($pkg = $packages->fetch_assoc()): ?>
        <label class="paket-item">
          <input type="radio" name="package_id" value="<?= $pkg['id'] ?>"
            data-price="<?= $pkg['sale_price'] ?>"
            data-months="<?= $pkg['duration_months'] ?>"
            data-name="<?= htmlspecialchars($pkg['name']) ?>"
            onchange="updateOrder(this)"
            <?= $pkg['duration_months']===1?'checked':'' ?>>
          <div class="paket-radio-ui"></div>
          <div class="paket-info">
            <div class="paket-dur"><?= htmlspecialchars($pkg['name']) ?></div>
            <div class="paket-prices">
              <span class="paket-old"><?= rupiah($pkg['original_price']) ?></span>
              <span class="paket-new"><?= rupiah($pkg['sale_price']) ?></span>
            </div>
          </div>
          <?php if($pkg['badge']): ?>
          <span class="paket-badge"><?= htmlspecialchars($pkg['badge']) ?></span>
          <?php endif; ?>
        </label>
        <?php endwhile; ?>
      </div>

      <!-- PAYMENT -->
      <div class="payment-col">
        <div class="pay-title">Pilih Metode Pembayaran</div>

        <div class="pay-section">
          <h4>Transfer QRIS</h4>
          <div class="pay-methods">
            <label class="pay-method">
              <input type="radio" name="payment_method" value="QRIS" onchange="updateMethod(this)" checked>
              <img src="../assets/img/qris.jpg" alt="" class="bank-logo"><span style="font-size:1rem;font-weight:900;color:var(--accent)"></span>
            </label>
          </div>
        </div>

  <div class="pay-section">
  <h4>Transfer Bank</h4>

  <div class="pay-methods">

    <?php 
    $banks = [
      'BCA'  => '../assets/img/bca.png',
      'BRI'  => '../assets/img/Logo_BRI.png',
      'Jago' => '../assets/img/Logo-jago.svg.png'
    ];

    foreach($banks as $bank => $logo): 
    ?>

    <label class="pay-method">
      <input 
        type="radio" 
        name="payment_method" 
        value="<?= $bank ?>" 
        onchange="updateMethod(this)"
      >

      <img src="<?= $logo ?>" alt="<?= $bank ?>" class="bank-logo">

    </label>

    <?php endforeach; ?>

  </div>
</div>

        <div class="order-summary">
          <div class="order-row"><span style="color:var(--muted)">Paket</span><span id="ordName">1 Bulan</span></div>
          <div class="order-row"><span style="color:var(--muted)">Metode</span><span id="ordMethod">QRIS</span></div>
          <div class="order-row"><span style="color:var(--muted)">Aktif Sampai</span><span id="ordExp">—</span></div>
          <div class="order-row total"><span>Total</span><span id="ordTotal"><?= rupiah(100000) ?></span></div>
        </div>

        <button type="submit" class="btn-beli">BELI SEKARANG</button>
        <a href="history.php" class="btn-history"><i class="fa fa-receipt"></i> Lihat Riwayat Pembelian</a>
      </div>

    </div>
  </form>
</div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script>
function rupiah(n){return'Rp'+n.toLocaleString('id-ID');}
function updateOrder(radio){
  const price=parseInt(radio.dataset.price);
  const months=parseInt(radio.dataset.months);
  const name=radio.dataset.name;
  document.getElementById('ordName').textContent=name;
  document.getElementById('ordTotal').textContent=rupiah(price);
  const d=new Date();d.setMonth(d.getMonth()+months);
  const mn=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  document.getElementById('ordExp').textContent=d.getDate()+' '+mn[d.getMonth()]+' '+d.getFullYear();
}
function updateMethod(radio){document.getElementById('ordMethod').textContent=radio.value;}
// Init
const first=document.querySelector('input[name="package_id"]');
if(first) updateOrder(first);
// Highlight selected
document.querySelectorAll('.paket-item input').forEach(r=>{
  r.addEventListener('change',()=>{
    document.querySelectorAll('.paket-item').forEach(l=>l.classList.remove('selected'));
    r.closest('.paket-item').classList.add('selected');
  });
});
document.querySelectorAll('.pay-method input').forEach(r=>{
  r.addEventListener('change',()=>{
    document.querySelectorAll('.pay-method').forEach(l=>l.classList.remove('active'));
    r.closest('.pay-method').classList.add('active');
  });
});
document.querySelector('.paket-item input:checked')?.closest('.paket-item').classList.add('selected');
document.querySelector('.pay-method input:checked')?.closest('.pay-method').classList.add('active');
</script>
</body>
</html>