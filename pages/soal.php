<?php
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user      = getSessionUser($conn);
$ini       = initials($user['name']);
$isPremium = (bool)$user['is_premium'];

/* ══════════════════════════════════════════
   MODE DETECTION
   ?random=1&ids=1,2,3&subject=Matematika  → soal acak dari banyak materi
   ?id=5                                   → soal spesifik 1 materi
══════════════════════════════════════════ */
$isRandom  = isset($_GET['random']) && $_GET['random'] == '1';
$questions = [];
$material  = null;
$subjectName = '';
$topicLabel  = '';

if ($isRandom) {
    /* ── MODE RANDOM ── */
    $subjectName = trim($_GET['subject'] ?? 'Latihan');
    $rawIds      = $_GET['ids'] ?? '';

    // Sanitasi: ambil hanya angka, pisah koma
    $ids = array_filter(array_map('intval', explode(',', $rawIds)));

    if (empty($ids)) {
        header('Location: practice.php'); exit;
    }

    $idList = implode(',', $ids);

    // Verifikasi bahwa semua material_id ini memang boleh diakses user
    $checkRes = $conn->query("SELECT id, is_premium FROM materials WHERE id IN ($idList)");
    $allowedIds = [];
    while ($row = $checkRes->fetch_assoc()) {
        if (!$row['is_premium'] || $isPremium) {
            $allowedIds[] = $row['id'];
        }
    }

    if (empty($allowedIds)) {
        header('Location: buy.php?locked=1'); exit;
    }

    $allowedList = implode(',', $allowedIds);

    // Ambil soal dari semua materi yang diizinkan, acak, limit 10
    $qRes = $conn->query("
        SELECT q.*, m.subject, m.topic
        FROM questions q
        JOIN materials m ON q.material_id = m.id
        WHERE q.material_id IN ($allowedList)
        ORDER BY RAND()
        LIMIT 10
    ");

    $matIdForSave = 0; // random tidak simpan per-materi
    $topicLabel   = 'Latihan Acak – ' . $subjectName;

    while ($q = $qRes->fetch_assoc()) {
        $questions[] = $q;
    }

    if (empty($questions)) {
        header('Location: practice.php?msg=no_soal'); exit;
    }

} else {
    /* ── MODE SPESIFIK ── */
    $matId = (int)($_GET['id'] ?? 0);
    if (!$matId) { header('Location: practice.php'); exit; }

    $matRes = $conn->query("SELECT * FROM materials WHERE id=$matId LIMIT 1");
    if (!$matRes || $matRes->num_rows === 0) { header('Location: practice.php'); exit; }
    $material = $matRes->fetch_assoc();

    // Cek akses premium
    if ($material['is_premium'] && !$isPremium) {
        header('Location: buy.php?locked=1'); exit;
    }

    $subjectName  = $material['subject'];
    $topicLabel   = $material['topic'];
    $matIdForSave = $matId;

    $qRes = $conn->query("SELECT * FROM questions WHERE material_id=$matId ORDER BY sort_order");
    while ($q = $qRes->fetch_assoc()) $questions[] = $q;

    if (empty($questions)) {
        header('Location: practice.php?msg=no_soal'); exit;
    }
}

$soalJson  = json_encode($questions, JSON_UNESCAPED_UNICODE);
$totalSoal = count($questions);
$timeLimit = $totalSoal * 100; // detik per soal

// Icon per subject
$subjectImg = [
    'Matematika' => '../assets/img/Math Red.png',
    'Logika'     => '../assets/img/Logic.png',
    'Penalaran'  => '../assets/img/Logic.png',
    'Literasi'   => '../assets/img/Literasi.png',
    'Sains'      => '../assets/img/Sains.png',
];
$img = $subjectImg[$subjectName] ?? '../assets/img/default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — <?= htmlspecialchars($topicLabel) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/soal.css">
</head>
<!-- data-subject = CSS variable theming per mapel -->
<body data-subject="<?= htmlspecialchars($subjectName) ?>">
<div class="phone-frame">

  <!-- ── HEADER ── -->
  <div class="soal-header">
    <a href="practice.php" class="back-btn-w"><i class="fa fa-arrow-left"></i></a>

    <div class="soal-header-title">
      <span class="mapel-wrap">
        <img src="<?= htmlspecialchars($img) ?>"
             alt="<?= htmlspecialchars($subjectName) ?>"
             class="mapel-img">
        <?= htmlspecialchars($subjectName) ?>
      </span>
      <span class="soal-topic">
        <?php if($isRandom): ?>
          <i class="fa fa-shuffle"></i> Acak
        <?php else: ?>
          · <?= htmlspecialchars($topicLabel) ?>
        <?php endif; ?>
      </span>
    </div>

    <div style="width:38px"></div>
  </div>

  <!-- ── MODE BADGE ── -->
  <?php if($isRandom): ?>
  <div class="mode-badge random-badge">
    <i class="fa fa-shuffle"></i>
    Soal Acak dari semua sub-bab <?= htmlspecialchars($subjectName) ?>
  </div>
  <?php else: ?>
  <div class="mode-badge specific-badge">
    <i class="fa fa-bullseye"></i>
    Sub-bab: <strong><?= htmlspecialchars($topicLabel) ?></strong>
  </div>
  <?php endif; ?>

  <!-- ── TOPBAR: progress + timer ── -->
  <div class="soal-topbar">
    <div class="soal-progress-wrap">
      <span class="prog-label">
        Soal <span id="curNum">1</span>/<span id="totNum"><?= $totalSoal ?></span>
      </span>
      <div class="prog-bar"><div class="prog-fill" id="progFill"></div></div>
    </div>

    <div class="timer-box">
      <i class="fa fa-clock" id="timerIco"></i>
      <span id="timerTxt">00:00</span>
    </div>

    <button class="kembali-btn"
      onclick="if(confirm('Kembali ke practice? Progress akan hilang.')) window.location.href='practice.php'">
      Kembali
    </button>
  </div>

  <!-- ── SOAL BODY ── -->
  <div class="soal-body">
    <!-- Info topik per soal (mode random) -->
    <?php if($isRandom): ?>
    <div class="soal-topic-info" id="soalTopicInfo"></div>
    <?php endif; ?>

    <div class="soal-question" id="soalQ"></div>
    <div class="soal-opts"     id="soalOpts"></div>
  </div>

  <!-- ── FOOTER NAV ── -->
  <div class="soal-footer">
    <button class="report-btn" onclick="alert('Laporan terkirim. Terima kasih!')">
      <i class="fa fa-flag"></i> Laporkan Soal
    </button>
    <div class="nav-btns">
      <button id="prevBtn" onclick="prevQ()" disabled>
        <i class="fa fa-chevron-left"></i>
      </button>
      <button id="nextBtn" onclick="nextQ()">
        <i class="fa fa-chevron-right"></i>
      </button>
    </div>
  </div>

  <!-- ── RESULT OVERLAY ── -->
  <div class="result-overlay" id="resultOverlay">
    <div class="result-card">
      <div class="result-emoji" id="resEmoji">🎉</div>
      <div class="result-score" id="resScore"></div>
      <div class="result-pct"   id="resPct"></div>
      <div class="result-msg"   id="resMsg"></div>
      <div class="result-review" id="resultReview"></div>
      <div class="result-btns">
        <button onclick="restart()"><i class="fa fa-redo"></i> Ulangi</button>
        <button onclick="window.location.href='practice.php'" class="btn-back-prac">
          ← Kembali ke Practice
        </button>
      </div>
    </div>
  </div>

</div><!-- /phone-frame -->

<style>
/* Mode badge */
.mode-badge{
  display:flex;align-items:center;gap:.5rem;
  padding:.5rem 40px;font-size:.8rem;font-weight:700;
}
.random-badge{background:rgba(245,197,24,.12);color:#f5c518;border-bottom:1px solid rgba(245,197,24,.2)}
.specific-badge{background:var(--clr-soft);color:var(--clr-main);border-bottom:1px solid var(--clr-border)}
/* Info topik per soal (mode random) */
.soal-topic-info{
  font-size:.78rem;font-weight:700;color:var(--text-muted);
  background:var(--surface2);border:1px solid var(--clr-border);
  border-radius:8px;padding:.4rem .9rem;
  display:flex;align-items:center;gap:.5rem;
}
@media(max-width:768px){.mode-badge{padding:.5rem 16px}}
</style>

<script>
const SOAL     = <?= $soalJson ?>;
const MAT_ID   = <?= $matIdForSave ?>;
const IS_RANDOM= <?= $isRandom ? 'true' : 'false' ?>;
const TOTAL    = SOAL.length;
let cur        = 0;
let answers    = new Array(TOTAL).fill(null);
let timeLeft   = <?= $timeLimit ?>;
let timerInt;

/* ── RENDER SOAL ── */
function render(){
  const s = SOAL[cur];

  document.getElementById('curNum').textContent   = cur + 1;
  document.getElementById('progFill').style.width = ((cur+1)/TOTAL*100) + '%';

  // Info topik (hanya mode random)
  const topicInfo = document.getElementById('soalTopicInfo');
  if(topicInfo && s.topic){
    topicInfo.innerHTML =
      `<i class="fa fa-tag"></i> Sub-bab: <strong>${s.topic}</strong>`;
  }

  document.getElementById('soalQ').innerHTML =
    `<strong>${cur+1}.</strong> ${s.question_text}`;

  const opts    = ['A','B','C','D'];
  const optKeys = ['option_a','option_b','option_c','option_d'];
  let html = '';
  optKeys.forEach((k, i) => {
    const sel = answers[cur] === opts[i];
    html += `<button class="opt-btn${sel?' selected':''}" onclick="pick('${opts[i]}')">
      <span class="opt-letter">${opts[i]}</span>
      <span>${s[k]}</span>
    </button>`;
  });
  document.getElementById('soalOpts').innerHTML = html;

  document.getElementById('prevBtn').disabled = cur === 0;
  document.getElementById('nextBtn').innerHTML = cur === TOTAL-1
    ? '<i class="fa fa-check"></i> Selesai'
    : '<i class="fa fa-chevron-right"></i>';
}

function pick(opt){ answers[cur] = opt; render(); }
function nextQ(){ if(cur===TOTAL-1){finish();return;} cur++; render(); }
function prevQ(){ if(cur>0){cur--;render();} }

/* ── TIMER ── */
function startTimer(){
  clearInterval(timerInt);
  updateTimerDisplay();
  timerInt = setInterval(()=>{
    timeLeft--;
    updateTimerDisplay();
    if(timeLeft<=0){clearInterval(timerInt);finish();}
  },1000);
}
function updateTimerDisplay(){
  const m  = String(Math.floor(timeLeft/60)).padStart(2,'0');
  const s  = String(timeLeft%60).padStart(2,'0');
  const el = document.getElementById('timerTxt');
  const ic = document.getElementById('timerIco');
  el.textContent = m+':'+s;
  const warn = timeLeft < 30;
  el.style.color = warn ? '#ef4444' : '';
  ic.style.color = warn ? '#ef4444' : '';
}

/* ── FINISH ── */
function finish(){
  clearInterval(timerInt);
  let score = 0;
  SOAL.forEach((q,i)=>{ if(answers[i]===q.correct_option) score++; });
  const pct = Math.round(score/TOTAL*100);

  document.getElementById('resScore').textContent = score+'/'+TOTAL;
  document.getElementById('resPct').textContent   = pct+'% Benar';
  document.getElementById('resEmoji').textContent = pct>=80?'🏆':pct>=50?'🎉':'💪';
  document.getElementById('resMsg').textContent   =
    pct>=80 ? 'Luar biasa! Pertahankan!' :
    pct>=50 ? 'Bagus! Terus semangat belajar!' :
              'Jangan menyerah! Coba lagi ya!';

  // Review jawaban
  let rev = '<div class="review-title">Pembahasan Jawaban:</div>';
  SOAL.forEach((q,i)=>{
    const userAns = answers[i]||'—';
    const correct = q.correct_option;
    const ok      = userAns===correct;
    const topicStr= IS_RANDOM && q.topic ? ` <em style="opacity:.7">[${q.topic}]</em>` : '';
    rev += `<div class="review-item ${ok?'ok':'wrong'}">
      <i class="fa ${ok?'fa-check-circle':'fa-times-circle'}"></i>
      <span>Soal ${i+1}${topicStr}: Kamu <strong>${userAns}</strong> — Benar <strong>${correct}</strong></span>
    </div>`;
  });
  document.getElementById('resultReview').innerHTML = rev;
  document.getElementById('resultOverlay').classList.add('show');

  // Simpan skor (hanya mode spesifik, karena random tidak punya 1 material_id)
  if(!IS_RANDOM && MAT_ID > 0){
    fetch('save_score.php',{
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:`material_id=${MAT_ID}&score=${score}&total=${TOTAL}`
    });
  }
}

/* ── RESTART ── */
function restart(){
  cur=0; answers=new Array(TOTAL).fill(null);
  timeLeft=<?= $timeLimit ?>;
  document.getElementById('resultOverlay').classList.remove('show');
  render(); startTimer();
}

/* ── INIT ── */
render();
startTimer();
</script>
</body>
</html>