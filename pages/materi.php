<?php
/**
 * materi.php
 * URL contoh:
 *   materi.php?jenjang=utbk
 *   materi.php?jenjang=sma
 *   materi.php?jenjang=smp
 *   materi.php?jenjang=sd
 *   materi.php?jenjang=utbk&bab=penalaran-umum
 */
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user      = getSessionUser($conn);
$ini       = initials($user['name']);
$isPremium = (bool)$user['is_premium'];

/* ══ KONFIGURASI JENJANG ══ */
$jenjangMap = [
    'utbk' => [
        'label' => 'UTBK',
        'color' => '#9b30d4',
        'grad'  => 'linear-gradient(135deg,#9b30d4,#e040a0)',
        'icon'  => '🎓',
        'desc'  => 'Persiapan UTBK lengkap: TPS, Literasi, dan Penalaran Matematika.',
        'babs'  => [
            'penalaran-umum' => [
                'label'    => 'Penalaran Umum',
                'icon'     => '🧠',
                'desc'     => 'Ilmu yang ngebantu kamu buat lebih logis dan bisa narik validasi.',
                'subbabs'  => ['Penalaran Induktif','Penalaran Deduktif','Silogisme','Analogi'],
            ],
            'pengetahuan-kuantitatif' => [
                'label'   => 'Pengetahuan Kuantitatif',
                'icon'    => '🔢',
                'desc'    => 'Kemampuan numerik dan matematika dasar untuk UTBK.',
                'subbabs' => ['Aritmetika','Aljabar','Geometri','Statistika','Peluang'],
            ],
            'literasi-bahasa-indonesia' => [
                'label'   => 'Literasi Bahasa Indonesia',
                'icon'    => '📖',
                'desc'    => 'Pemahaman bacaan dan analisis teks Bahasa Indonesia.',
                'subbabs' => ['Membaca Pemahaman','Tata Bahasa','Ejaan dan Kosakata'],
            ],
            'literasi-bahasa-inggris' => [
                'label'   => 'Literasi Bahasa Inggris',
                'icon'    => '🌐',
                'desc'    => 'Reading comprehension dan vocabulary dalam Bahasa Inggris.',
                'subbabs' => ['Reading Comprehension','Vocabulary','Grammar'],
            ],
            'basic-learning' => [
                'label'   => 'Basic Learning',
                'icon'    => '💡',
                'desc'    => 'Fondasi belajar efektif dan strategi menghadapi ujian.',
                'subbabs' => ['Strategi Ujian','Manajemen Waktu','Teknik Membaca Cepat'],
            ],
            'literasi-matematis' => [
                'label'   => 'Literasi Matematis',
                'icon'    => '📐',
                'desc'    => 'Kemampuan menerapkan konsep matematika dalam kehidupan nyata.',
                'subbabs' => ['Interpretasi Data','Pemodelan Matematika'],
            ],
        ],
    ],
    'sma' => [
        'label' => 'SMA',
        'color' => '#2563eb',
        'grad'  => 'linear-gradient(135deg,#2563eb,#3b82f6)',
        'icon'  => '🏫',
        'desc'  => 'Materi SMA kelas 10–12 lengkap sesuai kurikulum.',
        'babs'  => [
            'matematika' => [
                'label'   => 'Matematika',
                'icon'    => '🔢',
                'desc'    => 'Materi matematika SMA dari aljabar hingga kalkulus.',
                'subbabs' => ['Aljabar & Fungsi','Trigonometri','Statistika & Peluang','Kalkulus Dasar','Geometri'],
            ],
            'fisika' => [
                'label'   => 'Fisika',
                'icon'    => '⚡',
                'desc'    => 'Mekanika, gelombang, termodinamika, dan fisika modern.',
                'subbabs' => ['Kinematika','Dinamika','Gelombang & Bunyi','Listrik & Magnet','Fisika Modern'],
            ],
            'kimia' => [
                'label'   => 'Kimia',
                'icon'    => '🧪',
                'desc'    => 'Struktur atom, ikatan kimia, reaksi, dan larutan.',
                'subbabs' => ['Struktur Atom','Tabel Periodik','Ikatan Kimia','Laju Reaksi','Larutan'],
            ],
            'biologi' => [
                'label'   => 'Biologi',
                'icon'    => '🧬',
                'desc'    => 'Sel, genetika, ekosistem, dan evolusi.',
                'subbabs' => ['Sel & Jaringan','Sistem Organ','Genetika','Ekosistem','Evolusi'],
            ],
            'bahasa-indonesia' => [
                'label'   => 'Bahasa Indonesia',
                'icon'    => '📝',
                'desc'    => 'Teks, kaidah kebahasaan, dan sastra Indonesia.',
                'subbabs' => ['Teks Argumentasi','Teks Eksposisi','Cerpen & Novel','Puisi'],
            ],
        ],
    ],
    'smp' => [
        'label' => 'SMP',
        'color' => '#0d9488',
        'grad'  => 'linear-gradient(135deg,#0d9488,#059669)',
        'icon'  => '🏫',
        'desc'  => 'Materi SMP kelas 7–9 sesuai kurikulum Merdeka.',
        'babs'  => [
            'matematika' => [
                'label'   => 'Matematika',
                'icon'    => '🔢',
                'desc'    => 'Bilangan, aljabar, geometri, dan statistika SMP.',
                'subbabs' => ['Bilangan Bulat','Pecahan','Aljabar Dasar','Geometri Datar','Statistika Dasar'],
            ],
            'ipa' => [
                'label'   => 'IPA',
                'icon'    => '🔬',
                'desc'    => 'Ilmu Pengetahuan Alam terintegrasi untuk SMP.',
                'subbabs' => ['Zat & Perubahannya','Gerak & Gaya','Listrik','Ekosistem','Genetika Dasar'],
            ],
            'ips' => [
                'label'   => 'IPS',
                'icon'    => '🗺️',
                'desc'    => 'Sejarah, geografi, ekonomi, dan sosiologi untuk SMP.',
                'subbabs' => ['Sejarah Indonesia','Geografi','Ekonomi Dasar','Sosiologi'],
            ],
            'bahasa-indonesia' => [
                'label'   => 'Bahasa Indonesia',
                'icon'    => '📝',
                'desc'    => 'Membaca, menulis, dan kaidah bahasa untuk SMP.',
                'subbabs' => ['Teks Deskripsi','Teks Narasi','Teks Prosedur','Puisi & Pantun'],
            ],
        ],
    ],
    'sd' => [
        'label' => 'SD',
        'color' => '#d97706',
        'grad'  => 'linear-gradient(135deg,#d97706,#ea580c)',
        'icon'  => '🏫',
        'desc'  => 'Materi SD kelas 1–6 yang menyenangkan dan mudah dipahami.',
        'babs'  => [
            'matematika' => [
                'label'   => 'Matematika',
                'icon'    => '🔢',
                'desc'    => 'Berhitung, penjumlahan, pengurangan, perkalian, pembagian.',
                'subbabs' => ['Bilangan','Penjumlahan & Pengurangan','Perkalian & Pembagian','Pecahan Sederhana','Pengukuran'],
            ],
            'bahasa-indonesia' => [
                'label'   => 'Bahasa Indonesia',
                'icon'    => '📝',
                'desc'    => 'Membaca, menulis, berbicara, dan menyimak.',
                'subbabs' => ['Membaca Nyaring','Menulis Cerita','Kosakata','Ejaan'],
            ],
            'ipa' => [
                'label'   => 'IPA',
                'icon'    => '🌱',
                'desc'    => 'Makhluk hidup, benda, dan lingkungan sekitar.',
                'subbabs' => ['Tumbuhan & Hewan','Cuaca & Alam','Materi & Benda','Tubuh Manusia'],
            ],
            'ips' => [
                'label'   => 'IPS',
                'icon'    => '🗺️',
                'desc'    => 'Keluarga, lingkungan, dan kebudayaan Indonesia.',
                'subbabs' => ['Keluarga & Masyarakat','Peta & Wilayah','Sejarah Lokal'],
            ],
        ],
    ],
];

$jenjangSlug = strtolower(trim($_GET['jenjang'] ?? 'utbk'));
if(!isset($jenjangMap[$jenjangSlug])) {
    header('Location: materi.php?jenjang=utbk'); exit;
}
$jenjang  = $jenjangMap[$jenjangSlug];
$activeBab= trim($_GET['bab'] ?? array_key_first($jenjang['babs']));
if(!isset($jenjang['babs'][$activeBab])) {
    $activeBab = array_key_first($jenjang['babs']);
}
$bab = $jenjang['babs'][$activeBab];

/* ══ AMBIL MATERI DARI DB per sub-bab (matching topic name) ══ */
// Untuk setiap subbab, cek apakah ada di tabel materials + cek akses
$subbabData = [];
foreach($bab['subbabs'] as $sb) {
    $sbSafe  = $conn->real_escape_string($sb);
    $matRow  = $conn->query("SELECT * FROM materials WHERE topic='$sbSafe' LIMIT 1");
    $matInfo = $matRow ? $matRow->fetch_assoc() : null;
    $locked  = $matInfo && $matInfo['is_premium'] && !$isPremium;
    $subbabData[] = [
        'name'    => $sb,
        'matInfo' => $matInfo,
        'locked'  => $locked,
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — <?= $jenjang['label'] ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
<style>
/* ─── LAYOUT ─── */
.materi-wrap{display:grid;grid-template-columns:240px 1fr;min-height:calc(100vh - 130px);max-width:1200px;margin:0 auto}

/* ─── SIDEBAR ─── */
.sidebar{background:#111;border-right:1px solid var(--border);padding:1.5rem 0;position:sticky;top:60px;height:calc(100vh - 60px);overflow-y:auto}
.sidebar-head{padding:.5rem 1.25rem 1rem;font-size:.7rem;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.1em}
.bab-item{display:block;padding:.75rem 1.25rem;font-size:.88rem;font-weight:600;color:var(--muted);cursor:pointer;transition:all .2s;border-left:3px solid transparent;text-decoration:none}
.bab-item:hover{color:var(--text);background:#1a1a1a}
.bab-item.active{color:var(--accent);background:#1a1400;border-left-color:var(--accent);font-weight:700}
.bab-item .bab-ico{margin-right:.6rem;font-size:1rem}
/* Subbab dalam sidebar (nested) */
.subbab-list{padding-left:2.5rem;display:none}
.bab-item.active + .subbab-list{display:block}
.subbab-item{display:block;padding:.45rem .5rem;font-size:.8rem;color:var(--muted);transition:color .2s;text-decoration:none}
.subbab-item:hover{color:var(--accent)}

/* ─── CONTENT ─── */
.materi-content{padding:2.5rem 3rem;background:var(--bg)}

/* BREADCRUMB */
.breadcrumb{display:flex;align-items:center;gap:.4rem;font-size:.78rem;color:var(--muted);margin-bottom:1.5rem;flex-wrap:wrap}
.breadcrumb a{color:var(--muted);transition:color .2s}
.breadcrumb a:hover{color:var(--accent)}
.breadcrumb .sep{color:#444}
.breadcrumb .current{color:var(--text);font-weight:700}

/* BAB HEADER */
.bab-hero{background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem 2rem;margin-bottom:2rem;border-left:4px solid <?= $jenjang['color'] ?>}
.bab-hero h1{font-size:1.7rem;font-weight:900;margin-bottom:.4rem}
.bab-hero p{color:var(--muted);font-size:.92rem}
.bab-stats{display:flex;gap:1.5rem;margin-top:1rem;flex-wrap:wrap}
.bab-stat{display:flex;align-items:center;gap:.4rem;font-size:.8rem;color:var(--muted)}
.bab-stat i{color:<?= $jenjang['color'] ?>}

/* SUBBAB CARDS */
.subbab-grid{display:flex;flex-direction:column;gap:1rem}
.subbab-card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:border-color .2s,transform .2s}
.subbab-card:hover{border-color:#555;transform:translateY(-2px)}
.subbab-card.locked{opacity:.8}

/* Subbab header (accordion) */
.subbab-header{display:flex;align-items:center;gap:1rem;padding:1.1rem 1.5rem;cursor:pointer;user-select:none}
.subbab-num{width:36px;height:36px;border-radius:10px;background:<?= $jenjang['color'] ?>;display:flex;align-items:center;justify-content:center;font-size:.82rem;font-weight:900;color:#fff;flex-shrink:0}
.subbab-title{flex:1;font-size:1rem;font-weight:700}
.subbab-tags{display:flex;gap:.4rem;margin-left:auto;align-items:center}
.tag{padding:.2rem .6rem;border-radius:20px;font-size:.65rem;font-weight:800}
.tag-free{background:rgba(34,197,94,.15);color:#22c55e;border:1px solid rgba(34,197,94,.3)}
.tag-premium{background:rgba(245,197,24,.15);color:var(--accent);border:1px solid rgba(245,197,24,.3)}
.tag-locked{background:#222;color:#666;border:1px solid #333}
.subbab-arr{color:var(--muted);font-size:.8rem;transition:transform .3s;margin-left:.5rem}
.subbab-card.open .subbab-arr{transform:rotate(180deg)}

/* Subbab body */
.subbab-body{display:none;padding:0 1.5rem 1.5rem;border-top:1px solid var(--border)}
.subbab-card.open .subbab-body{display:block}
.subbab-body-inner{padding-top:1.25rem;display:flex;flex-direction:column;gap:.75rem}

/* Content items */
.content-item{display:flex;align-items:center;gap:1rem;padding:.9rem 1rem;background:var(--bg3);border-radius:10px;border:1px solid var(--border);transition:all .2s;cursor:pointer;text-decoration:none;color:var(--text)}
.content-item:hover{border-color:<?= $jenjang['color'] ?>;background:var(--bg2)}
.ci-ico{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.ci-video{background:rgba(239,68,68,.15);color:#ef4444}
.ci-text{background:rgba(37,99,235,.15);color:#60a5fa}
.ci-soal{background:rgba(245,197,24,.15);color:var(--accent)}
.ci-info{flex:1}
.ci-info strong{display:block;font-size:.9rem;font-weight:700}
.ci-info span{font-size:.75rem;color:var(--muted)}
.ci-action{font-size:.78rem;font-weight:700;color:<?= $jenjang['color'] ?>;display:flex;align-items:center;gap:.3rem}

/* LOCKED OVERLAY */
.locked-overlay{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.75rem;padding:1.5rem;background:rgba(0,0,0,.4);border-radius:10px;border:1px dashed #333;text-align:center}
.locked-overlay i{font-size:2rem;color:#555}
.locked-overlay p{color:var(--muted);font-size:.85rem}
.locked-overlay a{background:var(--accent);color:#111;padding:.5rem 1.25rem;border-radius:8px;font-weight:700;font-size:.82rem}

/* JENJANG TABS */
.jenjang-tabs{display:flex;gap:.4rem;margin-bottom:1.75rem;flex-wrap:wrap}
.jenjang-tab{padding:.45rem 1.1rem;border-radius:20px;font-size:.82rem;font-weight:700;cursor:pointer;transition:all .2s;text-decoration:none;border:1.5px solid var(--border);color:var(--muted)}
.jenjang-tab:hover{border-color:#555;color:var(--text)}
.jenjang-tab.active{background:<?= $jenjang['color'] ?>;color:#fff;border-color:transparent}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-wrap">
    <img src="../assets/img/ROXE.png" alt="ROXE Logo"><a href="dashboard.php" class="nav-logo"></a>
    <div class="nav-links">
      <a href="dashboard.php">Home</a>
      <a href="practice.php">Practice</a>
      <a href="buy.php">Tryout</a>
    </div>
    <div class="nav-right">
      <div class="search-box">
        <i class="fa fa-search"></i>
        <input type="text" placeholder="Search" id="sInput">
      </div>
      <a href="buy.php" class="btn-buy"><i class="fa fa-cart-shopping"></i> Buy</a>
      <div class="dropdown-wrap">
        <div class="avatar" onclick="toggleDD()">
          <?= htmlspecialchars($ini) ?>
          <?php if($user['is_premium']): ?><span class="avatar-crown">👑</span><?php endif; ?>
        </div>
        <div class="dropdown" id="dropdown">
          <div class="dd-profile">
            <div class="dd-av"><?= htmlspecialchars($ini) ?></div>
            <div>
              <div class="dd-name"><?= htmlspecialchars($user['name']) ?></div>
              <div class="dd-uname">@<?= htmlspecialchars($user['username']) ?></div>
              <?php if($user['is_premium']): ?><span class="badge-premium">PREMIUM</span><?php else: ?><span class="badge-free">FREE</span><?php endif; ?>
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

<!-- SUBNAV (klik langsung ke jenjang) -->
<div class="subnav">
  <div class="subnav-inner">
    <?php foreach(['sd','smp','sma','utbk'] as $j): ?>
    <a href="materi.php?jenjang=<?= $j ?>"
       class="<?= $jenjangSlug===$j?'active':'' ?>">
      <?= strtoupper($j) ?>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if(!$isPremium): ?>
<div class="prem-banner-bar">
  <i class="fa fa-star"></i>
  <span>Beberapa materi dikunci. Upgrade Premium untuk akses penuh!</span>
  <a href="buy.php">Upgrade Sekarang →</a>
</div>
<?php endif; ?>

<div class="materi-wrap">

  <!-- ── SIDEBAR ── -->
  <aside class="sidebar">
    <div class="sidebar-head"><?= $jenjang['label'] ?> — Bab</div>
    <?php foreach($jenjang['babs'] as $slug => $b): ?>
    <a href="materi.php?jenjang=<?= $jenjangSlug ?>&bab=<?= $slug ?>"
       class="bab-item <?= $activeBab===$slug?'active':'' ?>">
      <span class="bab-ico"><?= $b['icon'] ?></span><?= $b['label'] ?>
    </a>
    <?php if($activeBab===$slug): ?>
    <div class="subbab-list">
      <?php foreach($b['subbabs'] as $i => $sb): ?>
      <a href="#subbab-<?= $i ?>" class="subbab-item">· <?= htmlspecialchars($sb) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php endforeach; ?>
  </aside>

  <!-- ── CONTENT AREA ── -->
  <div class="materi-content">

    <!-- JENJANG SWITCHER -->
    <!-- <div class="jenjang-tabs">
      <?php foreach($jenjangMap as $slug => $jn): ?>
      <a href="materi.php?jenjang=<?= $slug ?>"
         class="jenjang-tab <?= $jenjangSlug===$slug?'active':'' ?>">
        <?= $jn['icon'] ?> <?= $jn['label'] ?>
      </a>
      <?php endforeach; ?>
    </div> -->

    <!-- BREADCRUMB -->
    <!-- <div class="breadcrumb">
      <a href="dashboard.php">Home</a>
      <span class="sep">›</span>
      <a href="materi.php?jenjang=<?= $jenjangSlug ?>"><?= $jenjang['label'] ?></a>
      <span class="sep">›</span>
      <span class="current"><?= $bab['label'] ?></span>
    </div> -->

    <!-- BAB HERO -->
    <div class="bab-hero">
      <h1><?= $bab['icon'] ?> <?= $bab['label'] ?></h1>
      <p><?= $bab['desc'] ?></p>
      <div class="bab-stats">
        <span class="bab-stat"><i class="fa fa-book"></i> <?= count($bab['subbabs']) ?> Sub-bab</span>
        <span class="bab-stat">
          <i class="fa fa-lock-open"></i>
          <?= count(array_filter($subbabData, fn($s) => !$s['locked'])) ?> dapat diakses
        </span>
        <?php if(!$isPremium): ?>
        <span class="bab-stat">
          <i class="fa fa-lock"></i>
          <?= count(array_filter($subbabData, fn($s) => $s['locked'])) ?> dikunci
        </span>
        <?php endif; ?>
        <span class="bab-stat"><i class="fa fa-graduation-cap"></i> <?= $jenjang['label'] ?></span>
      </div>
    </div>

    <!-- SUB-BAB ACCORDION CARDS -->
    <div class="subbab-grid">
      <?php foreach($subbabData as $i => $sb): ?>
      <div class="subbab-card <?= $sb['locked']?'locked':'' ?>" id="subbab-<?= $i ?>">

        <!-- Header (klik = toggle) -->
        <div class="subbab-header" onclick="toggleSubbab(this.closest('.subbab-card'))">
          <div class="subbab-num"><?= $i+1 ?></div>
          <div class="subbab-title"><?= htmlspecialchars($sb['name']) ?></div>
          <div class="subbab-tags">
            <?php if($sb['locked']): ?>
              <span class="tag tag-locked"><i class="fa fa-lock"></i> PREMIUM</span>
            <?php elseif($sb['matInfo'] && $sb['matInfo']['is_premium']): ?>
              <span class="tag tag-premium">⭐ PREMIUM</span>
            <?php else: ?>
              <span class="tag tag-free">✓ FREE</span>
            <?php endif; ?>
          </div>
          <i class="fa fa-chevron-down subbab-arr"></i>
        </div>

        <!-- Body -->
        <div class="subbab-body">
          <div class="subbab-body-inner">
            <?php if($sb['locked']): ?>
              <!-- LOCKED -->
              <div class="locked-overlay">
                <i class="fa fa-lock"></i>
                <p>Materi ini hanya untuk pengguna <strong>Premium</strong>.<br>Upgrade untuk membuka akses penuh.</p>
                <a href="buy.php"><i class="fa fa-bolt"></i> Upgrade Premium</a>
              </div>

            <?php else: ?>
              <!-- VIDEO MATERI -->
              <a href="#" class="content-item" onclick="playVideo('<?= htmlspecialchars($sb['name']) ?>', event)">
                <div class="ci-ico ci-video"><i class="fa fa-video"></i></div>
                <div class="ci-info">
                  <strong>Video: <?= htmlspecialchars($sb['name']) ?></strong>
                  <span>Pembahasan materi lengkap · ~15 menit</span>
                </div>
                <div class="ci-action"><i class="fa fa-play"></i> Tonton</div>
              </a>

              <!-- RINGKASAN MATERI -->
              <a href="#" class="content-item" onclick="showRingkasan('<?= htmlspecialchars($sb['name']) ?>', event)">
                <div class="ci-ico ci-text"><i class="fa fa-file-lines"></i></div>
                <div class="ci-info">
                  <strong>Ringkasan: <?= htmlspecialchars($sb['name']) ?></strong>
                  <span>Rangkuman materi & rumus penting</span>
                </div>
                <div class="ci-action"><i class="fa fa-book-open"></i> Baca</div>
              </a>

              <!-- LATIHAN SOAL (link ke soal.php jika ada di DB) -->
              <?php if($sb['matInfo']): ?>
              <a href="soal.php?id=<?= $sb['matInfo']['id'] ?>" class="content-item">
                <div class="ci-ico ci-soal"><i class="fa fa-list-check"></i></div>
                <div class="ci-info">
                  <strong>Latihan Soal: <?= htmlspecialchars($sb['name']) ?></strong>
                  <span>Kerjakan soal latihan untuk sub-bab ini</span>
                </div>
                <div class="ci-action"><i class="fa fa-play"></i> Mulai Latihan</div>
              </a>
              <?php else: ?>
              <div class="content-item" style="opacity:.5;cursor:not-allowed">
                <div class="ci-ico ci-soal"><i class="fa fa-list-check"></i></div>
                <div class="ci-info">
                  <strong>Latihan Soal: <?= htmlspecialchars($sb['name']) ?></strong>
                  <span>Soal belum tersedia — segera hadir</span>
                </div>
                <div class="ci-action" style="color:#555"><i class="fa fa-clock"></i> Segera</div>
              </div>
              <?php endif; ?>

            <?php endif; ?>
          </div>
        </div>

      </div>
      <?php endforeach; ?>
    </div>

  </div><!-- /materi-content -->
</div><!-- /materi-wrap -->

<!-- VIDEO MODAL -->
<div id="videoModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.8);z-index:9999;align-items:center;justify-content:center">
  <div style="background:#1a1a1a;border:1px solid #333;border-radius:16px;padding:1.5rem;max-width:700px;width:90%;position:relative">
    <button onclick="closeModal()" style="position:absolute;top:.75rem;right:.75rem;background:#333;border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:1rem">×</button>
    <h3 id="modalTitle" style="margin-bottom:1rem;font-size:1.1rem"></h3>
    <div style="aspect-ratio:16/9;background:#000;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#555">
      <div style="text-align:center">
        <i class="fa fa-video" style="font-size:3rem;margin-bottom:1rem;display:block;color:#333"></i>
        <p style="font-size:.9rem">Video materi akan ditampilkan di sini.</p>
        <p style="font-size:.78rem;margin-top:.3rem">Upload video ke tabel <code>materials</code> dengan kolom <code>video_url</code>.</p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
/* DROPDOWN */
function toggleDD(){document.getElementById('dropdown').classList.toggle('show');}
document.addEventListener('click',e=>{if(!e.target.closest('.dropdown-wrap'))document.getElementById('dropdown').classList.remove('show');});

/* SUBBAB ACCORDION */
function toggleSubbab(card){
  const isOpen = card.classList.contains('open');
  // tutup semua
  document.querySelectorAll('.subbab-card.open').forEach(c=>c.classList.remove('open'));
  if(!isOpen) card.classList.add('open');
}
// Buka subbab pertama otomatis
document.querySelector('.subbab-card')?.classList.add('open');

/* VIDEO MODAL */
function playVideo(name, e){
  e.preventDefault();
  document.getElementById('modalTitle').textContent = '▶ Video: ' + name;
  const m = document.getElementById('videoModal');
  m.style.display='flex';
}
function closeModal(){document.getElementById('videoModal').style.display='none';}
document.getElementById('videoModal').addEventListener('click',function(e){
  if(e.target===this) closeModal();
});

/* RINGKASAN (placeholder) */
function showRingkasan(name, e){
  e.preventDefault();
  alert('📄 Ringkasan materi "' + name + '" akan segera tersedia.\nFitur ini sedang dalam pengembangan.');
}

/* SEARCH SUBBAB */
document.getElementById('sInput').addEventListener('input',function(){
  const q=this.value.toLowerCase();
  document.querySelectorAll('.subbab-card').forEach(c=>{
    const t=c.querySelector('.subbab-title')?.textContent.toLowerCase()||'';
    c.style.display=t.includes(q)?'':'none';
  });
});
</script>
</body>
</html>