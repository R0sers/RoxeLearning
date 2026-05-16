<?php
require_once '../config/db.php';

// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['user_id'])) {
    header('Location: ../pages/dashboard.php'); exit;
}

$errors = [];
$success = '';
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'fname'    => trim($_POST['fname']    ?? ''),
        'lname'    => trim($_POST['lname']    ?? ''),
        'email'    => trim($_POST['email']    ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'phone'    => trim($_POST['phone']    ?? ''),
        'jenjang'  => trim($_POST['jenjang']  ?? ''),
    ];
    $pass1 = $_POST['pass1'] ?? '';
    $pass2 = $_POST['pass2'] ?? '';

    // Validasi
    if (strlen($old['fname']) < 2)     $errors['fname']    = 'Nama depan minimal 2 karakter.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format email tidak valid.';
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $old['username'])) $errors['username'] = 'Username: 4–20 karakter, hanya huruf/angka/underscore.';
    if (empty($old['jenjang']))        $errors['jenjang']  = 'Pilih jenjang pendidikan.';
    if (strlen($pass1) < 8)            $errors['pass1']    = 'Password minimal 8 karakter.';
    if ($pass1 !== $pass2)             $errors['pass2']    = 'Konfirmasi password tidak cocok.';
    if (empty($_POST['agree']))        $errors['agree']    = 'Kamu harus menyetujui ketentuan.';

    // Cek duplikat
    if (empty($errors['username'])) {
        $u = $conn->real_escape_string($old['username']);
        $r = $conn->query("SELECT id FROM users WHERE username='$u' LIMIT 1");
        if ($r && $r->num_rows > 0) $errors['username'] = 'Username sudah digunakan.';
    }
    if (empty($errors['email'])) {
        $e = $conn->real_escape_string($old['email']);
        $r = $conn->query("SELECT id FROM users WHERE email='$e' LIMIT 1");
        if ($r && $r->num_rows > 0) $errors['email'] = 'Email sudah terdaftar.';
    }

    if (empty($errors)) {
        $name     = $old['fname'] . ' ' . $old['lname'];
        $hash     = password_hash($pass1, PASSWORD_BCRYPT);
        $ini      = initials($name);
        $uname    = $conn->real_escape_string($old['username']);
        $em       = $conn->real_escape_string($old['email']);
        $nm       = $conn->real_escape_string($name);
        $ph       = $conn->real_escape_string($old['phone']);
        $jn       = $conn->real_escape_string($old['jenjang']);

        $conn->query("INSERT INTO users (name, username, email, password, phone, jenjang, avatar_initials)
                      VALUES ('$nm','$uname','$em','$hash','$ph','$jn','$ini')");

        $_SESSION['user_id']   = $conn->insert_id;
        $_SESSION['username']  = $old['username'];
        $_SESSION['name']      = $name;
        header('Location: ../pages/dashboard.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Daftar</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/register.css">
</head>
<body>
<nav class="navbar"><a href="register.php" class="nav-logo"><img src="../assets/img/ROXE.png" alt="ROXE"></a></nav>

<main>
<div class="card" style="max-width:480px">
  <div class="card-logo"><span>REGISTER</span></div>
  <p class="card-sub">Buat akun baru — gratis!</p>
  <div class="divider"></div>

  <?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <i class="fa fa-circle-exclamation"></i>
    <ul style="margin:0;padding-left:1rem">
      <?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

  <form method="POST" class="form-body">
    <div class="grid2">
      <div class="input-wrap">
        <label>Nama Depan <span class="req">*</span></label>
        <div class="input-group">
          <input type="text" name="fname" value="<?= htmlspecialchars($old['fname'] ?? '') ?>"
            placeholder="Robi" class="<?= isset($errors['fname'])?'err':'' ?>">
          <i class="fa fa-user ico"></i>
        </div>
        <?php if(isset($errors['fname'])): ?><span class="field-msg err"><?= $errors['fname'] ?></span><?php endif; ?>
      </div>
      <div class="input-wrap">
        <label>Nama Belakang</label>
        <div class="input-group">
          <input type="text" name="lname" value="<?= htmlspecialchars($old['lname'] ?? '') ?>" placeholder="Septiandi">
          <i class="fa fa-user ico"></i>
        </div>
      </div>
    </div>

    <div class="input-wrap">
      <label>Email <span class="req">*</span></label>
      <div class="input-group">
        <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>"
          placeholder="email@example.com" class="<?= isset($errors['email'])?'err':'' ?>">
        <i class="fa fa-envelope ico"></i>
      </div>
      <?php if(isset($errors['email'])): ?><span class="field-msg err"><?= $errors['email'] ?></span><?php endif; ?>
    </div>

    <div class="input-wrap">
      <label>Username <span class="req">*</span></label>
      <div class="input-group">
        <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>"
          placeholder="cth: Rose" class="<?= isset($errors['username'])?'err':'' ?>">
        <i class="fa fa-at ico"></i>
      </div>
      <?php if(isset($errors['username'])): ?><span class="field-msg err"><?= $errors['username'] ?></span><?php endif; ?>
      <small class="hint">4–20 karakter: huruf, angka, underscore.</small>
    </div>

    <div class="grid2">
      <div class="input-wrap">
        <label>No. HP <small>(opsional)</small></label>
        <div class="input-group">
          <input type="tel" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx">
          <i class="fa fa-phone ico"></i>
        </div>
      </div>
      <div class="input-wrap">
        <label>Jenjang <span class="req">*</span></label>
        <div class="input-group">
          <select name="jenjang" class="<?= isset($errors['jenjang'])?'err':'' ?>">
            <option value="">-- Pilih --</option>
            <?php foreach(['SD','SMP','SMA','Mahasiswa','Umum'] as $j): ?>
            <option value="<?=$j?>" <?= ($old['jenjang']??'')===$j?'selected':'' ?>><?=$j?></option>
            <?php endforeach; ?>
          </select>
          <i class="fa fa-graduation-cap ico"></i>
        </div>
        <?php if(isset($errors['jenjang'])): ?><span class="field-msg err"><?= $errors['jenjang'] ?></span><?php endif; ?>
      </div>
    </div>

    <div class="input-wrap">
      <label>Password <span class="req">*</span></label>
      <div class="input-group">
        <input type="password" name="pass1" id="pass1" placeholder="Min. 8 karakter"
          class="<?= isset($errors['pass1'])?'err':'' ?>" oninput="strengthCheck(this.value)">
        <i class="fa fa-lock ico"></i>
        <i class="fa fa-eye ico-right" onclick="tp('pass1',this)"></i>
      </div>
      <div class="str-bar"><div class="str-fill" id="strFill"></div></div>
      <div class="str-label" id="strLabel">Masukkan password</div>
      <?php if(isset($errors['pass1'])): ?><span class="field-msg err"><?= $errors['pass1'] ?></span><?php endif; ?>
    </div>

    <div class="input-wrap">
      <label>Konfirmasi Password <span class="req">*</span></label>
      <div class="input-group">
        <input type="password" name="pass2" id="pass2" placeholder="Ulangi password"
          class="<?= isset($errors['pass2'])?'err':'' ?>">
        <i class="fa fa-lock ico"></i>
        <i class="fa fa-eye ico-right" onclick="tp('pass2',this)"></i>
      </div>
      <?php if(isset($errors['pass2'])): ?><span class="field-msg err"><?= $errors['pass2'] ?></span><?php endif; ?>
    </div>

    <label class="terms">
      <input type="checkbox" name="agree" <?= isset($_POST['agree'])?'checked':'' ?>>
      <span>Saya menyetujui <a href="terms.php">Ketentuan Pengguna</a> dan <a href="terms.php">Kebijakan Privasi</a> ROXE.</span>
    </label>
    <?php if(isset($errors['agree'])): ?><span class="field-msg err"><?= $errors['agree'] ?></span><?php endif; ?>

    <button type="submit" class="btn btn-primary">
    Buat Akun
</button>
  </form>

  <div class="divider"></div>
  <p class="bottom-link">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
</div>
</main>

<?php include '../includes/footer.php'; ?>
<script>
function tp(id,ico){const i=document.getElementById(id);i.type=i.type==='password'?'text':'password';ico.className=i.type==='text'?'fa fa-eye-slash ico-right':'fa fa-eye ico-right';}
function strengthCheck(v){
  let s=0;if(v.length>=8)s++;if(/[A-Z]/.test(v))s++;if(/[0-9]/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
  const m=[{w:'0%',bg:'#555',t:'Masukkan password',c:'#aaa'},{w:'25%',bg:'#ef4444',t:'Lemah',c:'#ef4444'},
    {w:'50%',bg:'#f59e0b',t:'Cukup',c:'#f59e0b'},{w:'75%',bg:'#22c55e',t:'Kuat',c:'#22c55e'},
    {w:'100%',bg:'#16a34a',t:'Sangat Kuat ✓',c:'#16a34a'}];
  const f=document.getElementById('strFill'),l=document.getElementById('strLabel');
  f.style.width=m[s].w;f.style.background=m[s].bg;l.textContent=m[s].t;l.style.color=m[s].c;
}
</script>
</body>
</html>