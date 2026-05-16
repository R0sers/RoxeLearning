<?php
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user      = getSessionUser($conn);
$isPremium = (bool)$user['is_premium'];

// Hanya premium yang boleh akses
if (!$isPremium) {
    header('Location: buy.php?locked=tryout'); exit;
}

$tryoutId = (int)($_GET['id'] ?? 0);
if (!$tryoutId) { header('Location: tryout.php'); exit; }

// Ambil semua soal (user sudah pasti premium, semua materi boleh diakses)
$qRes = $conn->query("
    SELECT q.*, m.subject, m.topic
    FROM questions q
    JOIN materials m ON q.material_id = m.id
    ORDER BY m.subject, RAND()
    LIMIT 40
");

$questions = [];
while ($q = $qRes->fetch_assoc()) $questions[] = $q;

if (empty($questions)) {
    header('Location: tryout.php?msg=no_soal'); exit;
}

$soalJson  = json_encode($questions, JSON_UNESCAPED_UNICODE);
$totalSoal = count($questions);
$timeLimit = $totalSoal * 90; // detik
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Tryout <?= $tryoutId ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root{
  --bg:       #0a0a0a;
  --bg2:      #111111;
  --bg3:      #1a1a1a;
  --surface:  #1e1e1e;
  --surface2: #252525;
  --surface3: #2e2e2e;
  --border:   #2a2a2a;
  --border2:  #333;
  --text:     #f0f0f0;
  --muted:    #777;
  --dim:      #444;
  --white:    #ffffff;
  --radius:   12px;
  --font:     'Inter', sans-serif;
}

body{
  font-family:var(--font);
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
  -webkit-font-smoothing:antialiased;
}

/* ── HEADER ── */
.hdr{
  position:sticky;top:0;z-index:50;
  height:56px;
  background:var(--bg2);
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;
  padding:0 24px;gap:16px;
}
.hdr-back{
  width:34px;height:34px;
  border-radius:8px;
  background:var(--surface);
  border:1px solid var(--border2);
  display:grid;place-items:center;
  color:var(--muted);font-size:13px;
  text-decoration:none;
  transition:all .2s;
  flex-shrink:0;
}
.hdr-back:hover{color:var(--white);border-color:#555}
.hdr-title{
  flex:1;
  font-size:14px;font-weight:700;
  color:var(--text);
  letter-spacing:-.01em;
}
.hdr-title span{color:var(--muted);font-weight:500}

/* ── TOPBAR ── */
.topbar{
  display:flex;align-items:center;gap:16px;
  padding:10px 24px;
  background:var(--bg2);
  border-bottom:1px solid var(--border);
}
.prog-wrap{flex:1;display:flex;align-items:center;gap:12px}
.prog-label{
  font-size:11px;font-weight:700;
  color:var(--muted);
  text-transform:uppercase;letter-spacing:.08em;
  white-space:nowrap;flex-shrink:0;
}
.prog-label b{color:var(--white)}
.prog-track{
  flex:1;height:4px;
  background:var(--surface3);
  border-radius:99px;overflow:hidden;
}
.prog-fill{
  height:100%;
  background:#ffffff;
  border-radius:99px;
  transition:width .4s ease;
}
.timer{
  display:flex;align-items:center;gap:8px;
  background:var(--surface);
  border:1px solid var(--border2);
  border-radius:8px;padding:6px 14px;
  flex-shrink:0;
}
.timer i{font-size:12px;color:var(--muted)}
#timerTxt{
  font-size:13px;font-weight:700;
  color:var(--text);letter-spacing:.05em;
  font-variant-numeric:tabular-nums;
  transition:color .3s;
}
.btn-quit{
  background:transparent;
  border:1px solid var(--border2);
  color:var(--muted);
  font-family:var(--font);font-size:12px;font-weight:600;
  padding:6px 14px;border-radius:8px;
  cursor:pointer;flex-shrink:0;
  transition:all .2s;
}
.btn-quit:hover{color:var(--white);border-color:#555}

/* ── BODY ── */
.body{
  max-width:760px;margin:0 auto;
  padding:32px 24px;
  display:flex;flex-direction:column;gap:20px;
}

.soal-tag{
  display:inline-flex;align-items:center;gap:8px;
  font-size:11px;font-weight:600;color:var(--muted);
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:99px;padding:4px 12px;
  width:fit-content;
}
.soal-tag i{font-size:10px}

.q-card{
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:var(--radius);
  padding:28px 32px;
  font-size:16px;font-weight:500;
  line-height:1.8;color:var(--text);
  animation:fadeUp .3s ease;
}
.q-num{
  display:inline-flex;align-items:center;justify-content:center;
  min-width:26px;height:26px;padding:0 7px;
  background:var(--white);color:#000;
  font-size:11px;font-weight:900;
  border-radius:6px;margin-right:10px;
  vertical-align:middle;
}

.opts{display:flex;flex-direction:column;gap:10px}
.opt{
  display:flex;align-items:flex-start;gap:14px;
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:10px;padding:16px 20px;
  color:var(--text);
  font-family:var(--font);font-size:15px;font-weight:500;
  cursor:pointer;text-align:left;
  transition:all .18s ease;
  line-height:1.5;width:100%;
}
.opt:hover:not(.selected){
  border-color:#555;
  background:var(--surface2);
}
.opt.selected{
  border-color:var(--white);
  background:var(--surface2);
  box-shadow:0 0 0 1px rgba(255,255,255,.12);
}
.opt-ltr{
  display:inline-flex;align-items:center;justify-content:center;
  width:24px;height:24px;min-width:24px;
  border:1px solid var(--border2);
  border-radius:6px;
  font-size:11px;font-weight:800;color:var(--muted);
  transition:all .18s;margin-top:1px;
  flex-shrink:0;
}
.opt.selected .opt-ltr{
  background:var(--white);color:#000;border-color:var(--white);
}

/* ── FOOTER ── */
.footer{
  position:sticky;bottom:0;z-index:40;
  display:flex;align-items:center;justify-content:space-between;
  padding:12px 24px;
  background:var(--bg2);
  border-top:1px solid var(--border);
  gap:12px;
}
.btn-flag{
  display:flex;align-items:center;gap:7px;
  background:transparent;
  border:1px solid #2a1a1a;
  color:#555;
  font-family:var(--font);font-size:12px;font-weight:600;
  padding:8px 16px;border-radius:8px;cursor:pointer;
  transition:all .2s;
}
.btn-flag:hover{border-color:#4a2020;color:#f87171}
.nav-btns{display:flex;gap:8px}
.nav-btns button{
  height:38px;min-width:38px;padding:0 18px;
  border-radius:8px;
  border:1px solid var(--border2);
  background:var(--surface2);
  color:var(--muted);
  font-family:var(--font);font-size:13px;font-weight:700;
  cursor:pointer;
  display:flex;align-items:center;gap:7px;
  transition:all .2s;
}
.nav-btns button:disabled{opacity:.2;cursor:not-allowed}
.nav-btns button:not(:disabled):hover{color:var(--white);border-color:#555}
#nextBtn{
  background:var(--white);color:#000;
  border-color:transparent;
  padding:0 24px;
  box-shadow:0 2px 16px rgba(255,255,255,.1);
}
#nextBtn:not(:disabled):hover{background:#e0e0e0;transform:translateY(-1px)}

/* ── RESULT OVERLAY ── */
.overlay{
  position:fixed;inset:0;
  background:rgba(0,0,0,.85);
  backdrop-filter:blur(12px);
  -webkit-backdrop-filter:blur(12px);
  z-index:200;
  display:flex;align-items:center;justify-content:center;
  padding:24px;
  opacity:0;pointer-events:none;
  transition:opacity .3s ease;
}
.overlay.show{opacity:1;pointer-events:all}
.overlay.show .r-card{transform:translateY(0) scale(1);opacity:1}

.r-card{
  background:var(--surface);
  border:1px solid var(--border2);
  border-top:2px solid var(--white);
  border-radius:16px;
  padding:40px 44px;
  width:100%;max-width:520px;
  max-height:88vh;overflow-y:auto;
  transform:translateY(16px) scale(.98);
  opacity:0;
  transition:all .35s ease;
}
.r-emoji{font-size:52px;text-align:center;margin-bottom:14px;animation:bounce .6s ease}
.r-score{
  font-size:52px;font-weight:900;text-align:center;
  color:var(--white);line-height:1;
}
.r-pct{text-align:center;font-size:15px;font-weight:600;color:var(--muted);margin:8px 0 6px}
.r-msg{
  text-align:center;font-size:13px;font-weight:600;
  color:var(--text);
  background:var(--surface2);border:1px solid var(--border2);
  border-radius:10px;padding:12px 18px;margin:12px 0 22px;
}
.r-review{
  display:flex;flex-direction:column;gap:7px;
  margin-bottom:24px;
  max-height:260px;overflow-y:auto;
  padding-right:4px;
}
.rv-title{
  font-size:10px;font-weight:700;
  color:var(--dim);text-transform:uppercase;letter-spacing:.1em;
  margin-bottom:4px;
}
.rv-item{
  display:flex;align-items:center;gap:10px;
  padding:9px 13px;border-radius:8px;
  font-size:12px;font-weight:600;
}
.rv-item.ok  {background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);color:#aaa}
.rv-item.ok i{color:#6ee7b7}
.rv-item.bad {background:rgba(255,80,80,.05);border:1px solid rgba(255,80,80,.12);color:#999}
.rv-item.bad i{color:#fca5a5}

.r-btns{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.r-btns button{
  padding:13px 18px;border:none;border-radius:9px;
  font-family:var(--font);font-size:13px;font-weight:800;
  cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:7px;
  transition:all .2s;
}
.r-btns button:first-child{background:var(--white);color:#000}
.r-btns button:first-child:hover{background:#e0e0e0;transform:translateY(-1px)}
.btn-back-try{
  background:var(--surface2) !important;
  border:1px solid var(--border2) !important;
  color:var(--muted) !important;
}
.btn-back-try:hover{color:var(--white) !important}

/* ── ANIMATIONS ── */
@keyframes fadeUp{
  from{opacity:0;transform:translateY(10px)}
  to  {opacity:1;transform:translateY(0)}
}
@keyframes bounce{
  0%,100%{transform:translateY(0)}
  35%    {transform:translateY(-14px)}
  65%    {transform:translateY(-6px)}
}

/* scrollbar */
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--surface3);border-radius:4px}

/* ── RESPONSIVE ── */
@media(max-width:640px){
  .body{padding:20px 16px}
  .q-card{padding:20px;font-size:15px}
  .topbar,.footer{padding:8px 16px}
  .r-card{padding:28px 20px}
  .r-btns{grid-template-columns:1fr}
  .hdr{padding:0 16px}
}
</style>
</head>
<body>

<!-- HEADER -->
<div class="hdr">
  <a href="tryout.php" class="hdr-back"><i class="fa fa-arrow-left"></i></a>
  <div class="hdr-title">
    Tryout UTBK <?= $tryoutId ?>
    <span>&nbsp;·&nbsp; Simulasi Penuh</span>
  </div>
</div>

<!-- TOPBAR -->
<div class="topbar">
  <div class="prog-wrap">
    <div class="prog-label">
      Soal <b id="curNum">1</b> / <b><?= $totalSoal ?></b>
    </div>
    <div class="prog-track">
      <div class="prog-fill" id="progFill" style="width:0%"></div>
    </div>
  </div>
  <div class="timer">
    <i class="fa fa-clock" id="timerIco"></i>
    <span id="timerTxt">00:00</span>
  </div>
  <button class="btn-quit"
    onclick="if(confirm('Keluar dari tryout? Progress akan hilang.')) window.location.href='tryout.php'">
    Keluar
  </button>
</div>

<!-- BODY -->
<div class="body">
  <div class="soal-tag">
    <i class="fa fa-tag"></i>
    <span id="tagTxt"></span>
  </div>
  <div class="q-card" id="qCard"></div>
  <div class="opts"   id="opts"></div>
</div>

<!-- FOOTER -->
<div class="footer">
  <button class="btn-flag" onclick="alert('Laporan terkirim. Terima kasih!')">
    <i class="fa fa-flag"></i> Laporkan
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

<!-- RESULT OVERLAY -->
<div class="overlay" id="overlay">
  <div class="r-card">
    <div class="r-emoji"  id="rEmoji">🎉</div>
    <div class="r-score"  id="rScore"></div>
    <div class="r-pct"    id="rPct"></div>
    <div class="r-msg"    id="rMsg"></div>
    <div class="r-review" id="rReview"></div>
    <div class="r-btns">
      <button onclick="restart()"><i class="fa fa-redo"></i> Ulangi</button>
      <button class="btn-back-try"
        onclick="window.location.href='tryout.php'">← Kembali</button>
    </div>
  </div>
</div>

<script>
const SOAL   = <?= $soalJson ?>;
const TOTAL  = SOAL.length;
let cur      = 0;
let answers  = new Array(TOTAL).fill(null);
let timeLeft = <?= $timeLimit ?>;
let timerInt;

/* ── RENDER ── */
function render(){
  const s = SOAL[cur];

  document.getElementById('curNum').textContent   = cur + 1;
  document.getElementById('progFill').style.width = ((cur + 1) / TOTAL * 100) + '%';

  // tag mapel · topik
  const tag = (s.subject || '') + (s.topic ? ' · ' + s.topic : '');
  document.getElementById('tagTxt').textContent = tag;

  // soal
  document.getElementById('qCard').innerHTML =
    `<span class="q-num">${cur + 1}</span>${s.question_text}`;

  // opsi
  const letters = ['A','B','C','D'];
  const keys    = ['option_a','option_b','option_c','option_d'];
  let html = '';
  keys.forEach((k, i) => {
    const sel = answers[cur] === letters[i];
    html += `<button class="opt${sel ? ' selected' : ''}" onclick="pick('${letters[i]}')">
      <span class="opt-ltr">${letters[i]}</span>
      <span>${s[k]}</span>
    </button>`;
  });
  document.getElementById('opts').innerHTML = html;

  document.getElementById('prevBtn').disabled = (cur === 0);
  document.getElementById('nextBtn').innerHTML = cur === TOTAL - 1
    ? '<i class="fa fa-check"></i> Selesai'
    : '<i class="fa fa-chevron-right"></i>';
}

function pick(opt){ answers[cur] = opt; render(); }
function nextQ(){ if(cur === TOTAL - 1){ finish(); return; } cur++; render(); }
function prevQ(){ if(cur > 0){ cur--; render(); } }

/* ── TIMER ── */
function startTimer(){
  clearInterval(timerInt);
  tick();
  timerInt = setInterval(() => {
    timeLeft--;
    tick();
    if(timeLeft <= 0){ clearInterval(timerInt); finish(); }
  }, 1000);
}

function tick(){
  const m    = String(Math.floor(timeLeft / 60)).padStart(2, '0');
  const s    = String(timeLeft % 60).padStart(2, '0');
  const warn = timeLeft < 60;
  document.getElementById('timerTxt').textContent = m + ':' + s;
  document.getElementById('timerTxt').style.color = warn ? '#ef4444' : '';
  document.getElementById('timerIco').style.color = warn ? '#ef4444' : '';
}

/* ── FINISH ── */
function finish(){
  clearInterval(timerInt);
  let score = 0;
  SOAL.forEach((q, i) => { if(answers[i] === q.correct_option) score++; });
  const pct = Math.round(score / TOTAL * 100);

  document.getElementById('rScore').textContent = score + '/' + TOTAL;
  document.getElementById('rPct').textContent   = pct + '% Benar';
  document.getElementById('rEmoji').textContent = pct >= 80 ? '🏆' : pct >= 60 ? '🎉' : '💪';
  document.getElementById('rMsg').textContent   =
    pct >= 80 ? 'Luar biasa! Kamu siap UTBK!' :
    pct >= 60 ? 'Bagus! Masih ada ruang untuk berkembang.' :
                'Jangan menyerah — latihan lagi ya!';

  let rev = '<div class="rv-title">Review Jawaban</div>';
  SOAL.forEach((q, i) => {
    const u  = answers[i] || '—';
    const c  = q.correct_option;
    const ok = u === c;
    rev += `<div class="rv-item ${ok ? 'ok' : 'bad'}">
      <i class="fa ${ok ? 'fa-check-circle' : 'fa-times-circle'}"></i>
      <span>Soal ${i + 1} <em style="opacity:.6">[${q.subject}]</em>: Kamu <b>${u}</b> — Benar <b>${c}</b></span>
    </div>`;
  });
  document.getElementById('rReview').innerHTML = rev;
  document.getElementById('overlay').classList.add('show');
}

/* ── RESTART ── */
function restart(){
  cur      = 0;
  answers  = new Array(TOTAL).fill(null);
  timeLeft = <?= $timeLimit ?>;
  document.getElementById('overlay').classList.remove('show');
  render();
  startTimer();
}

/* ── INIT ── */
render();
startTimer();
</script>
</body>
</html>