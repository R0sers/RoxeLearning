<?php
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user = getSessionUser($conn);
$ini  = initials($user['name']);

$tryouts = [
    ['id'=>6,'name'=>'Tryout UTBK 6','start'=>'08/04/2026','end'=>'21/09/2026','status'=>'open',  'subjects'=>['Matematika','Logika','Literasi','Sains'],'total_q'=>80],
    ['id'=>5,'name'=>'Tryout UTBK 5','start'=>'08/04/2025','end'=>'21/09/2025','status'=>'closed','subjects'=>['Matematika','Logika','Literasi','Sains'],'total_q'=>80],
    ['id'=>4,'name'=>'Tryout UTBK 4','start'=>'08/04/2024','end'=>'21/09/2024','status'=>'closed','subjects'=>['Matematika','Logika','Literasi'],        'total_q'=>60],
    ['id'=>3,'name'=>'Tryout UTBK 3','start'=>'08/04/2024','end'=>'21/09/2024','status'=>'closed','subjects'=>['Matematika','Logika'],                   'total_q'=>40],
    ['id'=>2,'name'=>'Tryout UTBK 2','start'=>'08/04/2023','end'=>'21/09/2023','status'=>'closed','subjects'=>['Matematika','Literasi'],                 'total_q'=>40],
    ['id'=>1,'name'=>'Tryout UTBK 1','start'=>'08/04/2022','end'=>'21/09/2022','status'=>'closed','subjects'=>['Matematika'],                            'total_q'=>20],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Tryout</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
<style>
.try-wrap   { max-width:1200px; margin:0 auto; padding:2rem 1.5rem 4rem; }
.try-title  { font-size:1.5rem; font-weight:900; margin-bottom:.3rem; }
.try-sub    { color:var(--muted); font-size:.88rem; margin-bottom:1.5rem; }

/* tabel list */
.try-list   { display:flex; flex-direction:column; gap:.6rem; }

.try-row {
  display:flex;
  align-items:center;
  gap:1rem;
  background:var(--bg2);
  border:1px solid var(--border);
  border-radius:var(--radius);
  padding:.85rem 1.2rem;
  transition:border-color var(--tr);
}
.try-row:hover { border-color:#444; }
.try-row.open  { border-left:3px solid var(--accent); }
.try-row.closed{ opacity:.6; }

.try-num {
  font-size:1.3rem;
  font-weight:900;
  font-style:italic;
  color:#444;
  width:40px;
  flex-shrink:0;
  text-align:center;
}
.try-row.open .try-num { color:var(--accent); }

.try-info   { flex:1; }
.try-name   { font-size:.95rem; font-weight:700; color:var(--text); }
.try-date   { font-size:.75rem; color:var(--muted); margin-top:.1rem; }
.try-meta   { font-size:.73rem; color:var(--muted); margin-top:.2rem; }
.try-meta span { margin-right:.8rem; }
.try-meta i { margin-right:.25rem; font-size:.65rem; }

.try-status {
  font-size:.68rem;
  font-weight:800;
  letter-spacing:.07em;
  text-transform:uppercase;
  padding:.25rem .7rem;
  border-radius:20px;
  flex-shrink:0;
}
.try-status.open   { background:rgba(245,197,24,.15); color:var(--accent); border:1px solid rgba(245,197,24,.3); }
.try-status.closed { background:var(--bg3); color:#555; border:1px solid var(--border); }

.btn-gaskeun {
  display:inline-flex;
  align-items:center;
  gap:.4rem;
  padding:.42rem 1rem;
  border-radius:8px;
  background:var(--accent);
  color:#111;
  font-family:inherit;
  font-size:.82rem;
  font-weight:800;
  border:none;
  cursor:pointer;
  text-decoration:none;
  flex-shrink:0;
  transition:background var(--tr);
}
.btn-gaskeun:hover { background:var(--accent2); }

.btn-closed {
  display:inline-flex;
  align-items:center;
  gap:.4rem;
  padding:.42rem .9rem;
  border-radius:8px;
  border:1px solid var(--border);
  color:#555;
  font-size:.8rem;
  font-weight:700;
  cursor:not-allowed;
  flex-shrink:0;
}

@media(max-width:640px){
  .nav-links,.search-box{ display:none; }
  .try-meta { display:none; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-wrap">
    <img src="../assets/img/ROXE.png" alt=""><a href="dashboard.php" class="nav-logo"></a>
    <div class="nav-links">
      <a href="dashboard.php">Home</a>
      <a href="practice.php">Practice</a>
      <a href="tryout.php" class="active">Tryout</a>
    </div>
    <div class="nav-right">
      <div class="search-box">
        <i class="fa fa-search"></i>
        <input type="text" placeholder="Search" id="searchInput">
      </div>
      <a href="buy.php" class="btn-buy"><i class="fa fa-cart-shopping"></i> Buy</a>
      <div class="dropdown-wrap">
        <div class="avatar" id="avatarBtn" onclick="toggleDD()">
          <?= htmlspecialchars($ini) ?>
          <?php if($user['is_premium']): ?><span class="avatar-crown">👑</span><?php endif; ?>
        </div>
        <div class="dropdown" id="dropdown">
          <div class="dd-profile">
            <div class="dd-av"><?= htmlspecialchars($ini) ?></div>
            <div>
              <div class="dd-name"><?= htmlspecialchars($user['name']) ?></div>
              <div class="dd-uname">@<?= htmlspecialchars($user['username']) ?></div>
              <?php if($user['is_premium']): ?>
                <span class="badge-premium">PREMIUM</span>
              <?php else: ?>
                <span class="badge-free">FREE</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="dd-divider"></div>
          <a href="profile.php"><i class="fa fa-user"></i> Profil Saya</a>
          <a href="history.php"><i class="fa fa-receipt"></i> Riwayat Pembelian</a>
          <a href="buy.php"><i class="fa fa-star"></i> Upgrade Premium</a>
          <div class="dd-divider"></div>
          <a href="../auth/logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- SUBNAV -->
<div class="subnav">
  <div class="subnav-inner">
    <a href="materi.php?jenjang=sd">SD</a>
    <a href="materi.php?jenjang=smp">SMP</a>
    <a href="materi.php?jenjang=sma">SMA</a>
    <a href="materi.php?jenjang=utbk">UTBK</a>
  </div>
</div>

<!-- PREMIUM BANNER -->
<?php if(!$user['is_premium']): ?>
<div class="prem-banner-bar">
  <i class="fa fa-star"></i>
  <span>Akses semua tryout premium tanpa batas!</span>
  <a href="buy.php">Upgrade Sekarang →</a>
</div>
<?php else: ?>
<div class="prem-banner-bar premium-active">
  <i class="fa fa-crown"></i>
  <span>Kamu adalah pengguna <strong>PREMIUM</strong> — aktif hingga
    <strong><?= date('d M Y', strtotime($user['premium_until'])) ?></strong>
  </span>
</div>
<?php endif; ?>

<!-- KONTEN -->
<div class="try-wrap">
  <h1 class="try-title">Siapin Diri Kamu dengan Banyak Latihan!!!</h1>
  <p class="try-sub">Pilih tryout di bawah dan mulai simulasi UTBK.</p>

  <div class="try-list">
    <?php foreach($tryouts as $t): ?>
    <div class="try-row <?= $t['status'] ?>">
      <div class="try-num"><?= $t['id'] ?></div>

      <div class="try-info">
        <div class="try-name"><?= htmlspecialchars($t['name']) ?></div>
        <div class="try-date"><?= $t['start'] ?> &ndash; <?= $t['end'] ?></div>
        <!-- <div class="try-meta">
          <span><i class="fa fa-list-ol"></i><?= $t['total_q'] ?> soal</span>
          <span><i class="fa fa-layer-group"></i><?= count($t['subjects']) ?> mapel</span>
          <span><i class="fa fa-clock"></i><?= round($t['total_q']*100/60) ?> menit</span>
        </div> -->
      </div>

      <div class="try-status <?= $t['status'] ?>">
        <?= $t['status']==='open' ? 'Aktif' : 'Selesai' ?>
      </div>

      <?php if($t['status']==='open'): ?>
        <a href="tryout_detail.php?id=<?= $t['id'] ?>" class="btn-gaskeun">
  GASKEUN! <i class="fa fa-arrow-right"></i>
</a>
      <?php else: ?>
        <span class="btn-closed"><i class="fa fa-lock"></i> Closed</span>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
function toggleDD(){
  document.getElementById('dropdown').classList.toggle('show');
}
document.addEventListener('click', e => {
  if(!e.target.closest('.dropdown-wrap'))
    document.getElementById('dropdown').classList.remove('show');
});

// ── SEARCH WITH HIGHLIGHT ──
function escapeRegex(s){ return s.replace(/[.*+?^${}()|[\]\\]/g,'\\$&'); }

function highlightNode(node, regex){
  if(node.nodeType === 3){
    const m = node.nodeValue.match(regex);
    if(!m) return;
    const wrap = document.createElement('span');
    wrap.innerHTML = node.nodeValue.replace(regex, '<mark class="search-hl">$&</mark>');
    node.parentNode.replaceChild(wrap, node);
  } else if(node.nodeType === 1 && !['MARK','SCRIPT','STYLE'].includes(node.tagName)){
    [...node.childNodes].forEach(c => highlightNode(c, regex));
  }
}

function clearHighlights(el){
  el.querySelectorAll('mark.search-hl').forEach(m => {
    m.replaceWith(document.createTextNode(m.textContent));
  });
  el.normalize();
}

const searchTargets = [
  ...document.querySelectorAll('.vid-card'),
  ...document.querySelectorAll('.ql-item'),
  ...document.querySelectorAll('.acc-item'),
];

document.getElementById('searchInput').addEventListener('input', function(){
  const q = this.value.trim();
  searchTargets.forEach(el => {
    clearHighlights(el);
    if(q.length < 1) return;
    highlightNode(el, new RegExp(escapeRegex(q),'gi'));
  });
});
</script>
</body>
</html>