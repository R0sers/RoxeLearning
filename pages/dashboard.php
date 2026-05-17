<?php
require_once '../config/db.php';   // naik 1 level jika dashboard.php ada di subfolder
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user = getSessionUser($conn);
$ini  = initials($user['name']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-wrap">
    <img src="../assets/img/ROXE.png" alt=""><a  href="dashboard.php" class="nav-logo"></a>

    <div class="nav-links">
      <a href="dashboard.php" class="active">Home</a>
      <a href="practice.php">Practice</a>
      <a href="tryout.php">Tryout</a>
    </div>

    <div class="nav-right">
      <div class="search-box">
        <i class="fa fa-search"></i>
        <input type="text" placeholder="Search" id="searchInput">
      </div>

      <a href="buy.php" class="btn-buy">
        <i class="fa fa-cart-shopping"></i> Buy
      </a>

      <!-- AVATAR + DROPDOWN -->
      <div class="dropdown-wrap">
        <div class="avatar" id="avatarBtn" onclick="toggleDD()">
          <?= htmlspecialchars($ini) ?>
          <?php if($user['is_premium']): ?>
          <span class="avatar-crown" title="Premium">👑</span>
          <?php endif; ?>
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
    <a href="materi.php?jenjang=sd" >SD</a>
    <a href="materi.php?jenjang=smp">SMP</a>
    <a href="materi.php?jenjang=sma">SMA</a>
    <a href="materi.php?jenjang=utbk">UTBK</a>
  </div> 
</div>

<!-- PREMIUM BANNER BAR -->
<?php if (!$user['is_premium']): ?>
<div class="prem-banner-bar">
  <i class="fa fa-star"></i>
  <span>Akses semua materi premium tanpa batas!</span>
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

<!-- HERO -->
<section class="hero">
  <div class="hero-wrap">

    <div class="hero-text">

     <!-- <?php if ($user['is_premium']): ?>
      <div class="user-stat-row">
        <div class="stat-chip">
          <i class="fa fa-crown" style="color:var(--accent)"></i> Premium Aktif
        </div>
        <div class="stat-chip">
          <i class="fa fa-calendar"></i> s/d <?= date('d M Y', strtotime($user['premium_until'])) ?>
        </div>
      </div>
      <?php else: ?>
      <div class="user-stat-row">
        <div class="stat-chip free-chip"><i class="fa fa-user"></i> Akun Gratis</div>
        <a href="buy.php" class="stat-chip upgrade-chip">
          <i class="fa fa-bolt"></i> Upgrade Premium
        </a>
      </div>
      <?php endif; ?> -->
      <h1>Halo, <u><?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>!</u> </h1>
      <p>Semangat belajar hari ini! Otak yang cerdas, kognitif yang gokil dan adaptif skill. Kamu juga harus punya.</p>

     
    </div>

    <!-- CAROUSEL -->
    <div class="carousel-wrap">
      <div class="carousel">
        <div class="slide active">
          <img src="../assets/img/5unpad.png" alt="Slide 1">
        </div>
        <div class="slide">
          <img src="../assets/img/2geof.jpg" alt="Slide 2">
        </div>
        <div class="slide">
          <img src="../assets/img/1unpas.png" alt="Slide 3">
        </div>
        <div class="slide">
          <img src="../assets/img/gpipb1.png" alt="Slide 3">
        </div>
        <div class="slide">
          <img src="../assets/img/3kedokteran.jpg" alt="Slide 3">
        </div>
      </div>
      <button class="c-prev" onclick="go(cur-1)"><i class="fa fa-chevron-left"></i></button>
      <button class="c-next" onclick="go(cur+1)"><i class="fa fa-chevron-right"></i></button>
      <div class="c-dots" id="cDots"></div>
    </div>

  </div>
</section>

<!-- ACCORDION + QUICK LINKS -->
<?php
/**
 * Ganti section ACCORDION + QUICK LINKS di dashboard.php
 * dengan versi ini yang menampilkan sub-bab dan link ke materi.php
 */
?>

<!-- ACCORDION + QUICK LINKS -->
<section class="content-sec">
  <div class="content-grid">

    <!-- ── ACCORDION kiri: UTBK + Basic Skills + Ujian Mandiri ── -->
    <div class="acc-col">

      <!-- UTBK -->
      <div class="acc-item">
        <button class="acc-btn" aria-expanded="false">
          <img src="../assets/img/UTBK.png" alt="UTBK" class="acc-ico">
          <span>UTBK</span>
          <i class="fa fa-chevron-down acc-arr"></i>
        </button>
        <div class="acc-body">
          <div class="acc-body-inner">
            <p style="margin-bottom:.6rem;font-size:.82rem">Persiapan UTBK lengkap: TPS, Literasi, dan Penalaran.</p>
            <div style="display:flex;flex-direction:column;gap:.3rem">
              <?php
              $utbkBabs = [
                'penalaran-umum'              => 'Penalaran Umum',
                'pengetahuan-kuantitatif'     => 'Pengetahuan Kuantitatif',
                'literasi-bahasa-indonesia'   => 'Literasi Bahasa Indonesia',
                'literasi-bahasa-inggris'     => 'Literasi Bahasa Inggris',
                'basic-learning'              => 'Basic Learning',
                'literasi-matematis'          => 'Literasi Matematis',
              ];
              foreach($utbkBabs as $slug => $label): ?>
              <a href="materi.php?jenjang=utbk&bab=<?= $slug ?>"
                 style="display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:var(--muted);padding:.25rem 0;transition:color .2s;text-decoration:none"
                 onmouseover="this.style.color='var(--accent)'"
                 onmouseout="this.style.color='var(--muted)'">
                <i class="fa fa-folder" style="color:var(--accent);font-size:.75rem"></i>
                <?= $label ?>
              </a>
              <?php endforeach; ?>
            </div>
            <a href="materi.php?jenjang=utbk" style="display:inline-block;margin-top:.75rem;font-size:.78rem;font-weight:700;color:var(--accent)">
              Lihat semua materi UTBK →
            </a>
          </div>
        </div>
      </div>

      <!-- Basic Skill -->
      <div class="acc-item">
        <button class="acc-btn" aria-expanded="false">
          <img src="../assets/img/BASICSKILL.png" alt="Basic Skill" class="acc-ico">
          <span>Basic Skill</span>
          <i class="fa fa-chevron-down acc-arr"></i>
        </button>
        <div class="acc-body">
          <div class="acc-body-inner">
            <p style="margin-bottom:.6rem;font-size:.82rem">Kemampuan dasar: logika, numerasi, verbal, dan literasi.</p>
            <div style="display:flex;flex-direction:column;gap:.3rem">
              <?php foreach(['Logika Dasar','Numerasi','Verbal','Literasi Dasar'] as $sb): ?>
              <span style="display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:var(--muted)">
                <i class="fa fa-circle-dot" style="color:var(--accent);font-size:.6rem"></i><?= $sb ?>
              </span>
              <?php endforeach; ?>
            </div>
            <a href="practice.php" style="display:inline-block;margin-top:.75rem;font-size:.78rem;font-weight:700;color:var(--accent)">
              Latihan sekarang →
            </a>
          </div>
        </div>
      </div>

      <!-- Ujian Mandiri -->
      <div class="acc-item">
        <button class="acc-btn" aria-expanded="false">
          <img src="../assets/img/UTBK.png" alt="Ujian Mandiri" class="acc-ico">
          <span>Ujian Mandiri</span>
          <i class="fa fa-chevron-down acc-arr"></i>
        </button>
        <div class="acc-body">
          <div class="acc-body-inner">
            <p style="margin-bottom:.6rem;font-size:.82rem">Soal ujian mandiri berbagai universitas, diupdate tiap tahun.</p>
            <div style="display:flex;flex-direction:column;gap:.3rem">
              <?php foreach(['UI','UGM','ITB','UNPAD','UNDIP'] as $uni): ?>
              <span style="display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:var(--muted)">
                <i class="fa fa-university" style="color:var(--accent);font-size:.7rem"></i> <?= $uni ?>
              </span>
              <?php endforeach; ?>
            </div>
            <a href="practice.php" style="display:inline-block;margin-top:.75rem;font-size:.78rem;font-weight:700;color:var(--accent)">
              Mulai latihan →
            </a>
          </div>
        </div>
      </div>

    </div><!-- /acc-col -->

    <!-- ── QUICK LINKS kanan: SD, SMP, SMA, UTBK ── -->
    <div class="ql-col">

      <a href="materi.php?jenjang=sma" class="ql-item">
        <img src="../assets/img/SMA.png" alt="SMA" class="ql-ico">
        <div style="flex:1">
          <div style="font-size:.95rem;font-weight:700">Materi SMA</div>
          <div style="font-size:.72rem;color:var(--muted);font-weight:500;margin-top:.1rem">Matematika, Fisika, Kimia, Biologi</div>
        </div>
        <i class="fa fa-chevron-right ql-arr"></i>
      </a>

      <a href="materi.php?jenjang=smp" class="ql-item">
        <img src="../assets/img/SMP.png" alt="SMP" class="ql-ico">
        <div style="flex:1">
          <div style="font-size:.95rem;font-weight:700">Materi SMP</div>
          <div style="font-size:.72rem;color:var(--muted);font-weight:500;margin-top:.1rem">Matematika, IPA, IPS, Bahasa Indonesia</div>
        </div>
        <i class="fa fa-chevron-right ql-arr"></i>
      </a>

      <a href="materi.php?jenjang=sd" class="ql-item">
        <img src="../assets/img/SD.png" alt="SD" class="ql-ico">
        <div style="flex:1">
          <div style="font-size:.95rem;font-weight:700">Materi SD</div>
          <div style="font-size:.72rem;color:var(--muted);font-weight:500;margin-top:.1rem">Matematika, IPA, IPS, Bahasa Indonesia</div>
        </div>
        <i class="fa fa-chevron-right ql-arr"></i>
      </a>

    </div><!-- /ql-col -->

  </div>
</section>

<!-- VIDEO SECTION -->
<section class="vid-sec">
  <h2>Materi Video &amp; Latihan Soal</h2>
  <p class="vid-sub">Pembahasan materi yang bukan cuman bikin lo hafal, tapi paham konsep dasar.</p>
  <div class="vid-grid">
    <?php
    $videos = [
      ['id'=>'oWnwhCDzv7E','title'=>'Filsafat == Ilmu dari Segala Ilmu??!!',  'desc'=>'Filsafat itu sering disangka ribet dan gak nyambung sama kehidupan sehari-hari, padahal justru sebaliknya!'],
      ['id'=>'Ll0FkTB9udo','title'=>'Bahasa Gak Segampang ITU??!!','desc'=>'Bahasa gacuma ngomong'],
      ['id'=>'eQv10AP5BG0','title'=>'Matematika adalah Kebenaran!!',        'desc'=>'Matematika itu bukan monster, tapi indah'],
    ];
    foreach($videos as $v): ?>
    <a href="https://www.youtube.com/watch?v=<?= $v['id'] ?>" target="_blank" class="vid-card">
      <div class="vid-thumb">
  <img src="https://img.youtube.com/vi/<?= $v['id'] ?>/hqdefault.jpg"
       alt="<?= htmlspecialchars($v['title']) ?>">
  <div class="play-overlay">
    <div class="play-btn"><i class="fa fa-play"></i></div>
  </div>
  <div class="vid-badge"></div>
</div>
      <div class="vid-info">
        <h3><?= htmlspecialchars($v['title']) ?></h3>
        <p><?= htmlspecialchars($v['desc']) ?></p>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- FOOTER -->
<?php include __DIR__ . '/../includes/footer.php'; ?>

<!-- SCRIPTS -->
<script>
// ── CAROUSEL ──
const slides = document.querySelectorAll('.slide');
const dotsEl = document.getElementById('cDots');
let cur = 0, timer;
slides.forEach((_,i) => {
  const d = document.createElement('button');
  d.className = 'dot' + (i===0 ? ' active' : '');
  d.setAttribute('aria-label','Slide '+(i+1));
  d.onclick = () => go(i);
  dotsEl.appendChild(d);
});
function go(n){
  slides[cur].classList.remove('active');
  dotsEl.children[cur].classList.remove('active');
  cur = (n + slides.length) % slides.length;
  slides[cur].classList.add('active');
  dotsEl.children[cur].classList.add('active');
  reset();
}
function reset(){ clearInterval(timer); timer = setInterval(() => go(cur+1), 4000); }
reset();

// ── ACCORDION ──
document.querySelectorAll('.acc-btn').forEach(btn => {
  btn.addEventListener('click', function(){
    const body = this.nextElementSibling;
    const open = this.getAttribute('aria-expanded') === 'true';
    document.querySelectorAll('.acc-btn').forEach(b => {
      b.setAttribute('aria-expanded','false');
      b.nextElementSibling.classList.remove('open');
    });
    if(!open){
      this.setAttribute('aria-expanded','true');
      body.classList.add('open');
    }
  });
});

// ── DROPDOWN AVATAR ──
function toggleDD(){
  document.getElementById('dropdown').classList.toggle('show');
}
document.addEventListener('click', e => {
  if (!e.target.closest('.dropdown-wrap'))
    document.getElementById('dropdown').classList.remove('show');
});


// ── SEARCH VIDEO ──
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