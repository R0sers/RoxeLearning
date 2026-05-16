<?php
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user      = getSessionUser($conn);
$ini       = initials($user['name']);
$isPremium = (bool)$user['is_premium'];

// Ambil semua materi, grup per subject
$matRes  = $conn->query("SELECT * FROM materials ORDER BY subject, sort_order");
$subjects = [];
while ($m = $matRes->fetch_assoc()) {
    $subjects[$m['subject']][] = $m;
}

$subjectMeta = [
    'Matematika' => ['ico'=>'<img src="../assets/img/Math Red.png" alt="Math">',    'color'=>'linear-gradient(135deg,#9b30d4,#e040a0)', 'key'=>'math'],
    'Logika'     => ['ico'=>'<img src="../assets/img/Logic.png" alt="Logic">',      'color'=>'linear-gradient(135deg,#2563eb,#3b82f6)',  'key'=>'logic'],
    'Literasi'   => ['ico'=>'<img src="../assets/img/Literasi.png" alt="Literasi">','color'=>'linear-gradient(135deg,#f59e0b,#f97316)',  'key'=>'lit'],
    'Sains'      => ['ico'=>'<img src="../assets/img/Sains.png" alt="Sains">',      'color'=>'linear-gradient(135deg,#14b8a6,#059669)',  'key'=>'sci'],
];

// Warna solid per subject (untuk tombol GAS)
$subjectColor = [
    'Matematika' => '#9b30d4',
    'Logika'     => '#2563eb',
    'Literasi'   => '#f59e0b',
    'Sains'      => '#14b8a6',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Practice</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/practice.css">
<link rel="stylesheet" href="../assets/css/footer.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>
<body style="background:var(--dark)">

<div class="phone-frame">

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-wrap">
    <img src="../assets/img/ROXE.png" alt=""><a href="dashboard.php" class="nav-logo"></a>
    <div class="nav-links">
      <a href="dashboard.php">Home</a>
      <a href="practice.php" class="active">Practice</a>
      <a href="tryout.php" >Tryout</a>
    </div>
    <div class="nav-right">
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

  <!-- ══════════════════════════════════════
       VIEW 1: HOME — klik materi = soal random
  ══════════════════════════════════════ -->
  <div class="phone-body" id="viewHome">

    <div class="prac-header">
      <div class="prac-title-row">
        <span class="prac-logo">ROX<span>E</span></span>
      </div>
    </div>

    <!-- User card -->
    <div class="user-card">
      <div class="user-av"><?= htmlspecialchars($ini) ?></div>
      <div class="user-info">
        <div class="user-name">
          <?= htmlspecialchars($user['name']) ?>
          <?php if($isPremium): ?>
            <span class="badge-premium">PREMIUM</span>
          <?php else: ?>
            <span class="badge-free">FREE</span>
          <?php endif; ?>
        </div>
        <div class="user-meta">
          <?php if($isPremium): ?>
            <span><i class="fa fa-crown" style="color:#f5c518"></i> Premium Aktif</span>
            <span><i class="fa fa-calendar"></i> s/d <?= date('d M Y', strtotime($user['premium_until'])) ?></span>
          <?php else: ?>
            <span><i class="fa fa-lock"></i> Beberapa materi terkunci</span>
            <a href="buy.php">Upgrade →</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="sec-label">MAIN PRACTICE</div>

    <!-- Subject cards — klik langsung random soal -->
    <div class="subjects">
      <?php foreach($subjectMeta as $subName => $meta):
        if(!isset($subjects[$subName])) continue;
        $topics        = $subjects[$subName];
        $freeCount     = count(array_filter($topics, fn($t) => !$t['is_premium']));
        $premiumCount  = count(array_filter($topics, fn($t) =>  $t['is_premium']));
        $accessible    = $isPremium ? count($topics) : $freeCount;
        // Kumpulkan id materi yang bisa diakses
        $accessIds = array_column(
            array_filter($topics, fn($t) => $isPremium || !$t['is_premium']),
            'id'
        );
        $idsJson = json_encode($accessIds);
      ?>
      <div class="subj-card" style="background:<?= $meta['color'] ?>"
           onclick='startRandom(<?= $idsJson ?>, "<?= addslashes($subName) ?>")'>
        <div class="subj-ico"><?= $meta['ico'] ?></div>
        <div class="subj-info">
          <div class="subj-name"><?= $subName ?></div>
          <div class="subj-count"><?= $accessible ?>/<?= count($topics) ?> materi · Klik untuk latihan acak</div>
        </div>
        <?php if(!$isPremium && $premiumCount > 0): ?>
          <span class="lock-badge"><i class="fa fa-lock"></i></span>
        <?php endif; ?>
        <i class="fa fa-play subj-arr"></i>
      </div>
      <?php endforeach; ?>
    </div>

  </div><!-- /viewHome -->


  <!-- ══════════════════════════════════════
       VIEW 2: PRACTICE — pilih sub-bab spesifik
  ══════════════════════════════════════ -->
  <div class="phone-body" id="viewPractice" style="display:none">

    <div class="prac-header">
      <div class="prac-title-row">
        <span class="prac-logo">ROX<span>E</span></span>
      </div>
    </div>

    <div class="user-card">
      <div class="user-av"><?= htmlspecialchars($ini) ?></div>
      <div class="user-info">
        <div class="user-name">
          <?= htmlspecialchars($user['name']) ?>
          <?php if($isPremium): ?>
            <span class="badge-premium">PREMIUM</span>
          <?php else: ?>
            <span class="badge-free">FREE</span>
          <?php endif; ?>
        </div>
        <div class="user-meta">
          <?php if($isPremium): ?>
            <span><i class="fa fa-crown" style="color:#f5c518"></i> Premium Aktif</span>
          <?php else: ?>
            <span><i class="fa fa-lock"></i> Beberapa materi terkunci</span>
            <a href="buy.php">Upgrade →</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="sec-label">MAIN PRACTICE</div>

    <!-- Accordion subjects + sub-bab -->
    <div class="subjects">
      <?php foreach($subjectMeta as $subName => $meta):
        if(!isset($subjects[$subName])) continue;
        $topics       = $subjects[$subName];
        $freeCount    = count(array_filter($topics, fn($t) => !$t['is_premium']));
        $premiumCount = count(array_filter($topics, fn($t) =>  $t['is_premium']));
        $accessible   = $isPremium ? count($topics) : $freeCount;
        $clr          = $subjectColor[$subName] ?? '#9b30d4';
      ?>

      <!-- Subject header — accordion toggle -->
      <div class="subj-card subj-card-acc" style="background:<?= $meta['color'] ?>"
           onclick="toggleTopics('topics-<?= $meta['key'] ?>', '<?= $meta['key'] ?>')">
        <div class="subj-ico"><?= $meta['ico'] ?></div>
        <div class="subj-info">
          <div class="subj-name"><?= $subName ?></div>
          <div class="subj-count"><?= $accessible ?>/<?= count($topics) ?> materi tersedia</div>
        </div>
        <i class="fa fa-chevron-down subj-arr" id="arr-<?= $meta['key'] ?>"></i>
      </div>

      <!-- Sub-bab dropdown -->
      <div class="topics-drop" id="topics-<?= $meta['key'] ?>">
        <?php foreach($topics as $topic):
          $locked = $topic['is_premium'] && !$isPremium;
        ?>
        <div class="topic-row <?= $locked ? 'locked' : '' ?>">
          <div class="topic-info">
            <span class="topic-name"><?= htmlspecialchars($topic['topic']) ?></span>
            <span class="<?= $topic['is_premium'] ? 'premium-tag' : 'free-tag' ?>">
              <?= $topic['is_premium'] ? 'PREMIUM' : 'FREE' ?>
            </span>
          </div>
          <?php if($locked): ?>
            <a href="buy.php" class="gas-btn locked-btn"><i class="fa fa-lock"></i> Unlock</a>
          <?php else: ?>
            <a href="soal.php?id=<?= $topic['id'] ?>" class="gas-btn"
               style="background:<?= $clr ?>">GAS!</a>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <?php if(!$isPremium && $premiumCount > 0): ?>
        <div class="upgrade-prompt">
          <i class="fa fa-crown"></i>
          <span><?= $premiumCount ?> materi premium terkunci.</span>
          <a href="buy.php">Upgrade →</a>
        </div>
        <?php endif; ?>
      </div>

      <?php endforeach; ?>
    </div>

  </div><!-- /viewPractice -->


  <!-- ── BOTTOM NAV ── -->
  <div class="bottom-nav">
    <button class="bnav-item active" id="btnHome" onclick="switchView('home')">
      <i class="fa fa-house"></i>
      <span>Home</span>
    </button>
    <button class="bnav-item" id="btnPractice" onclick="switchView('practice')">
      <i class="fa fa-list"></i>
      <span>Practice</span>
    </button>
  </div>


</div><!-- /phone-frame -->

<!-- LOADING OVERLAY untuk soal random -->
<div id="loadingOverlay" style="
  display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);
  z-index:9999;align-items:center;justify-content:center;flex-direction:column;gap:1rem;">
  <div style="width:48px;height:48px;border:4px solid #333;border-top-color:#f5c518;
    border-radius:50%;animation:spin .7s linear infinite"></div>
  <p style="color:#fff;font-weight:700;font-size:1rem">Menyiapkan soal acak...</p>
</div>
<style>@keyframes spin{to{transform:rotate(360deg)}}</style>


<?php include '../includes/footer.php'; ?>
<script>
/* ──────────────────────────────────────────
   SWITCH VIEW: Home ↔ Practice
────────────────────────────────────────── */
function switchView(view){
  const home     = document.getElementById('viewHome');
  const practice = document.getElementById('viewPractice');
  const btnH     = document.getElementById('btnHome');
  const btnP     = document.getElementById('btnPractice');
  const title    = document.getElementById('pageTitle');

  if(view === 'home'){
    home.style.display     = '';
    practice.style.display = 'none';
    btnH.classList.add('active');
    btnP.classList.remove('active');
    title.textContent = ' PRACTICE';
  } else {
    home.style.display     = 'none';
    practice.style.display = '';
    btnH.classList.remove('active');
    btnP.classList.add('active');
    title.textContent = ' PRACTICE';
  }
}

/* ──────────────────────────────────────────
   ACCORDION (view Practice)
────────────────────────────────────────── */
function toggleTopics(id, key){
  const el  = document.getElementById(id);
  const arr = document.getElementById('arr-' + key);
  const open = el.classList.toggle('open');
  arr.style.transform = open ? 'rotate(180deg)' : 'rotate(0)';
  // tutup yang lain
  document.querySelectorAll('.topics-drop').forEach(d => {
    if(d.id !== id && d.classList.contains('open')){
      d.classList.remove('open');
      const k = d.id.split('-')[1];
      const a = document.getElementById('arr-' + k);
      if(a) a.style.transform = 'rotate(0)';
    }
  });
}

/* ──────────────────────────────────────────
   START RANDOM (view Home)
   Kirim array id materi ke soal.php?random=1&ids=1,2,3
────────────────────────────────────────── */
function startRandom(ids, subject){
  if(!ids || ids.length === 0){
    alert('Tidak ada materi yang bisa diakses untuk ' + subject + '.\nUpgrade ke Premium untuk akses penuh!');
    return;
  }
  document.getElementById('loadingOverlay').style.display = 'flex';
  const idsStr = ids.join(',');
  setTimeout(() => {
    window.location.href = 'soal.php?random=1&ids=' + encodeURIComponent(idsStr) + '&subject=' + encodeURIComponent(subject);
  }, 600);
}
</script>
</body>
</html>