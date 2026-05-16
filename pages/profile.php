<?php
require_once '../config/db.php';
requireLogin();
$user = getSessionUser($conn);
refreshPremiumStatus($conn, $user['id']);
$user = getSessionUser($conn);
$ini  = initials($user['name']);
$uid  = (int)$user['id'];

$success = '';
$error   = '';

/* ══ UPLOAD FOTO ══ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file    = $_FILES['avatar'];
    $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
    $maxSize = 2 * 1024 * 1024;

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload gagal. Coba lagi.';
    } elseif (!in_array($file['type'], $allowed)) {
        $error = 'Format tidak didukung. Gunakan JPG, PNG, atau WEBP.';
    } elseif ($file['size'] > $maxSize) {
        $error = 'Ukuran file maksimal 2MB.';
    } else {
        $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fname = 'avatar_' . $uid . '.' . $ext;
        $dir  = '../assets/uploads/avatars/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $dest = $dir . $fname;

        foreach (glob($dir . 'avatar_' . $uid . '.*') as $old) {
            if ($old !== $dest) unlink($old);
        }

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $dbPath = 'assets/uploads/avatars/' . $fname;
            $safe   = $conn->real_escape_string($dbPath);
            $conn->query("UPDATE users SET avatar_url='$safe' WHERE id=$uid");
            $user    = getSessionUser($conn);
            $success = 'Foto profil berhasil diperbarui!';
        } else {
            $error = 'Gagal menyimpan file. Periksa permission folder.';
        }
    }
}

/* ══ UPDATE PROFIL ══ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $jenjang = trim($_POST['jenjang'] ?? '');
    $bio     = trim($_POST['bio']     ?? '');

    if (strlen($name) < 2) {
        $error = 'Nama minimal 2 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email tidak valid.';
    } else {
        $em  = $conn->real_escape_string($email);
        $chk = $conn->query("SELECT id FROM users WHERE email='$em' AND id<>$uid LIMIT 1");
        if ($chk->num_rows > 0) {
            $error = 'Email sudah digunakan akun lain.';
        } else {
            $nm      = $conn->real_escape_string($name);
            $ph      = $conn->real_escape_string($phone);
            $jn      = $conn->real_escape_string($jenjang);
            $bi      = $conn->real_escape_string($bio);
            $ini_new = initials($name);
            $conn->query("UPDATE users SET name='$nm', email='$em', phone='$ph',
                          jenjang='$jn', bio='$bi', avatar_initials='$ini_new' WHERE id=$uid");
            $_SESSION['name'] = $name;
            $user    = getSessionUser($conn);
            $ini     = initials($user['name']);
            $success = 'Profil berhasil diperbarui!';
        }
    }
}

/* ══ HAPUS FOTO ══ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_avatar'])) {
    $dir = '../assets/uploads/avatars/';
    foreach (glob($dir . 'avatar_' . $uid . '.*') as $old) {
        unlink($old);
    }
    $conn->query("UPDATE users SET avatar_url=NULL WHERE id=$uid");
    $user    = getSessionUser($conn);
    $success = 'Foto profil berhasil dihapus.';
}

/* ══ GANTI PASSWORD ══ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_pass'])) {
    $oldPass = $_POST['old_pass'] ?? '';
    $newPass = $_POST['new_pass'] ?? '';
    $cfmPass = $_POST['cfm_pass'] ?? '';

    if (!password_verify($oldPass, $user['password'])) {
        $error = 'Password lama salah.';
    } elseif (strlen($newPass) < 8) {
        $error = 'Password baru minimal 8 karakter.';
    } elseif ($newPass !== $cfmPass) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $hash = password_hash($newPass, PASSWORD_BCRYPT);
        $conn->query("UPDATE users SET password='$hash' WHERE id=$uid");
        $success = 'Password berhasil diubah!';
    }
}

$avatarUrl  = $user['avatar_url'] ?? null;
$avatarPath = $avatarUrl ? '../' . $avatarUrl : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Profil</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
<style>
/* ══════════════════════════════════════════════
   PROFILE PAGE
══════════════════════════════════════════════ */
.profile-wrap {
  max-width: 1100px;
  margin: 2.5rem auto;
  padding: 0 2rem;
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 2rem;
  align-items: start;
}

/* ── LEFT ── */
.profile-left  { display: flex; flex-direction: column; gap: 1.25rem; }
.profile-card  { background: var(--bg2); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }

.profile-banner {
  height: 80px;
  background: linear-gradient(135deg, #9b30d4, var(--accent));
}

.profile-av-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 0 1.5rem 1.75rem;
  margin-top: -40px;
}

.profile-av {
  width: 80px; height: 80px;
  border-radius: 50%;
  border: 3px solid var(--bg2);
  overflow: hidden;
  background: linear-gradient(135deg, var(--accent), #f97316);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.6rem;
  font-weight: 900;
  color: #111;
  flex-shrink: 0;
  position: relative;
  cursor: pointer;
}
.profile-av img { width: 100%; height: 100%; object-fit: cover; }

.av-overlay {
  position: absolute; inset: 0;
  background: rgba(0,0,0,.55);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: .2s;
  color: #fff;
  font-size: .8rem;
  flex-direction: column;
  gap: .2rem;
}
.profile-av:hover .av-overlay { opacity: 1; }

.profile-name  { font-size: 1.15rem; font-weight: 800; margin: .85rem 0 .2rem; text-align: center; }
.profile-uname { color: var(--muted); font-size: .82rem; text-align: center; }

.profile-badges {
  display: flex;
  gap: .4rem;
  justify-content: center;
  flex-wrap: wrap;
  margin: .6rem 0 0;
}

.profile-bio {
  font-size: .82rem;
  color: var(--muted);
  text-align: center;
  margin-top: .6rem;
  line-height: 1.6;
}

/* ── RIGHT ── */
.profile-right { display: flex; flex-direction: column; gap: 1.25rem; }

.panel {
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
}
.panel-header {
  padding: 1rem 1.5rem;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: .6rem;
  font-weight: 800;
  font-size: .95rem;
}
.panel-header i { color: var(--accent); }
.panel-body { padding: 1.5rem; }

/* ── FORM ── */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.field { display: flex; flex-direction: column; gap: .3rem; }
.field.full { grid-column: 1 / -1; }
.field label { font-size: .78rem; color: var(--muted); font-weight: 600; }

.field input,
.field select,
.field textarea {
  background: var(--bg3);
  border: 1.5px solid var(--border);
  color: var(--text);
  padding: .65rem .9rem;
  border-radius: 8px;
  font-size: .88rem;
  outline: none;
  transition: border-color .2s;
  font-family: inherit;
  resize: vertical;
}
.field input:focus,
.field select:focus,
.field textarea:focus { border-color: var(--accent); }
.field textarea { min-height: 80px; }
.field select option { background: var(--bg3); }

.btn-save {
  background: var(--accent);
  color: #111;
  border: none;
  padding: .65rem 1.75rem;
  border-radius: 8px;
  font-size: .88rem;
  font-weight: 800;
  cursor: pointer;
  transition: background .2s;
}
.btn-save:hover { background: var(--accent2); }

.btn-row {
  display: flex;
  justify-content: flex-end;
  margin-top: 1rem;
}

/* ── ALERTS ── */
.alert {
  padding: .75rem 1rem;
  border-radius: 8px;
  font-size: .85rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: .6rem;
  margin-bottom: 1rem;
}
.alert-success { background: #052e16; border: 1px solid #14532d; color: #86efac; }
.alert-error   { background: #2a0a0a; border: 1px solid #7f1d1d; color: #fca5a5; }

/* ── PREMIUM STATUS ── */
.prem-status {
  display: flex;
  align-items: center;
  gap: 1rem;
  background: var(--bg3);
  border-radius: 10px;
  padding: 1rem;
  border: 1px solid var(--border);
}
.prem-ico {
  width: 48px; height: 48px;
  border-radius: 12px;
  background: linear-gradient(135deg, var(--accent), #f97316);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.4rem;
  flex-shrink: 0;
}
.prem-info { flex: 1; }
.prem-info strong { display: block; font-size: .92rem; font-weight: 800; }
.prem-info span   { font-size: .78rem; color: var(--muted); }
.prem-action a {
  background: var(--accent);
  color: #111;
  padding: .4rem 1rem;
  border-radius: 20px;
  font-size: .78rem;
  font-weight: 800;
  white-space: nowrap;
  text-decoration: none;
}

.btn-delete-av {
  display: flex;
  align-items: center;
  gap: .4rem;
  background: transparent;
  border: 1.5px solid rgba(239,68,68,.35);
  color: #f87171;
  font-family: inherit;
  font-size: .75rem;
  font-weight: 700;
  padding: .35rem .9rem;
  border-radius: 999px;
  cursor: pointer;
  transition: all .2s;
}
.btn-delete-av:hover {
  background: rgba(239,68,68,.12);
  border-color: #ef4444;
}

/* ── PASSWORD FIELDS ── */
.pass-field {
  position: relative;
}
.pass-field input {
  width: 100%;
  padding-right: 2.5rem;
}
.pass-field .toggle-eye {
  position: absolute;
  right: .75rem;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  color: var(--muted);
  transition: color .2s;
}
.pass-field .toggle-eye:hover { color: var(--text); }

/* ── RESPONSIVE ── */
@media (max-width: 900px) {
  .profile-wrap  { grid-template-columns: 1fr; }
  .form-grid     { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-wrap">
    <img src="../assets/img/ROXE.png" alt="ROXE Logo">
    <a href="dashboard.php" class="nav-logo"></a>
    <div class="nav-links">
      <a href="dashboard.php">Home</a>
      <a href="practice.php">Practice</a>
      <a href="buy.php">Tryout</a>
    </div>
    <div class="nav-right">
      <div class="search-box">
        <i class="fa fa-search"></i>
        <input type="text" placeholder="Search">
      </div>
      <a href="buy.php" class="btn-buy"><i class="fa fa-cart-shopping"></i> Buy</a>
      <div class="dropdown-wrap">
        <div class="avatar" onclick="toggleDD()">
          <?php if ($avatarPath && file_exists($avatarPath)): ?>
            <img src="../<?= htmlspecialchars($user['avatar_url']) ?>" alt="av"
              style="width:100%;height:100%;object-fit:cover;border-radius:50%">
          <?php else: ?>
            <?= htmlspecialchars($ini) ?>
          <?php endif; ?>
          <?php if ($user['is_premium']): ?>
            <span class="avatar-crown">👑</span>
          <?php endif; ?>
        </div>
        <div class="dropdown" id="dropdown">
          <div class="dd-profile">
            <div class="dd-av"><?= htmlspecialchars($ini) ?></div>
            <div>
              <div class="dd-name"><?= htmlspecialchars($user['name']) ?></div>
              <div class="dd-uname">@<?= htmlspecialchars($user['username']) ?></div>
              <?php if ($user['is_premium']): ?>
                <span class="badge-premium">PREMIUM</span>
              <?php else: ?>
                <span class="badge-free">FREE</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="dd-divider"></div>
          <a href="profile.php" style="color:var(--accent)"><i class="fa fa-user"></i> Profil Saya</a>
          <a href="history.php"><i class="fa fa-receipt"></i> Riwayat Pembelian</a>
          <a href="buy.php"><i class="fa fa-star"></i> Upgrade Premium</a>
          <div class="dd-divider"></div>
          <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- ALERTS -->
<?php if ($success || $error): ?>
<div style="max-width:1100px;margin:1.5rem auto;padding:0 2rem">
  <?php if ($success): ?>
    <div class="alert alert-success"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- PROFILE WRAP -->
<div class="profile-wrap">

  <!-- ════ LEFT ════ -->
  <div class="profile-left">

    <!-- Profile Card -->
    <div class="profile-card">
      <div class="profile-banner"></div>
      <div class="profile-av-wrap">

        <!-- Upload Foto -->
        <form method="POST" enctype="multipart/form-data" id="avatarForm">
          <div class="profile-av" onclick="document.getElementById('avatarInput').click()" title="Klik untuk ganti foto">
            <?php if (!empty($user['avatar_url']) && file_exists('../' . $user['avatar_url'])): ?>
              <img src="../<?= htmlspecialchars($user['avatar_url']) ?>?v=<?= time() ?>" alt="avatar">
            <?php else: ?>
              <?= htmlspecialchars($ini) ?>
            <?php endif; ?>
            <div class="av-overlay">
              <i class="fa fa-camera"></i>
              <span style="font-size:.65rem">Ganti Foto</span>
            </div>
          </div>
          <input type="file" name="avatar" id="avatarInput" accept="image/*"
            onchange="document.getElementById('avatarForm').submit()" style="display:none">
        </form>

        <!-- Tombol Hapus Foto (hanya muncul jika ada foto) -->
        <?php if (!empty($user['avatar_url']) && file_exists('../' . $user['avatar_url'])): ?>
        <form method="POST" id="deleteAvatarForm" style="margin-top:.5rem">
          <input type="hidden" name="delete_avatar" value="1">
          <button type="button" class="btn-delete-av" onclick="confirmDeleteAvatar()">
            <i class="fa fa-trash"></i> Hapus Foto
          </button>
        </form>
        <?php endif; ?>

        <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
        <div class="profile-uname">@<?= htmlspecialchars($user['username']) ?></div>

        <div class="profile-badges">
          <?php if ($user['is_premium']): ?>
            <span class="badge-premium">👑 PREMIUM</span>
          <?php else: ?>
            <span class="badge-free">FREE</span>
          <?php endif; ?>
          <?php if (!empty($user['jenjang'])): ?>
            <span class="badge-free" style="background:#2a2a2a;color:#aaa">
              <?= htmlspecialchars($user['jenjang']) ?>
            </span>
          <?php endif; ?>
        </div>

        <?php if (!empty($user['bio'])): ?>
          <p class="profile-bio"><?= nl2br(htmlspecialchars($user['bio'])) ?></p>
        <?php endif; ?>

      </div>
    </div>

    <!-- Status Langganan -->
    <div class="panel">
      <div class="panel-header"><i class="fa fa-crown"></i> Status Langganan</div>
      <div class="panel-body" style="padding:1rem">
        <?php if ($user['is_premium']): ?>
          <div class="prem-status">
            <div class="prem-ico">👑</div>
            <div class="prem-info">
              <strong>Premium Aktif</strong>
              <span>Hingga <?= date('d M Y', strtotime($user['premium_until'])) ?></span>
            </div>
            <div class="prem-action"><a href="history.php">Riwayat</a></div>
          </div>
        <?php else: ?>
          <div class="prem-status">
            <div class="prem-ico" style="background:#2a2a2a">🔒</div>
            <div class="prem-info">
              <strong>Akun Gratis</strong>
              <span>Upgrade untuk akses semua materi</span>
            </div>
            <div class="prem-action"><a href="buy.php">Upgrade</a></div>
          </div>
        <?php endif; ?>
        <p style="font-size:.75rem;color:var(--muted);margin-top:.75rem">
          Member sejak <?= date('d M Y', strtotime($user['created_at'])) ?>
        </p>
      </div>
    </div>

  </div><!-- /profile-left -->

  <!-- ════ RIGHT ════ -->
  <div class="profile-right">

    <!-- Edit Profil -->
    <div class="panel">
      <div class="panel-header"><i class="fa fa-pen"></i> Edit Profil</div>
      <div class="panel-body">
        <form method="POST">
          <input type="hidden" name="update_profile" value="1">
          <div class="form-grid">
            <div class="field">
              <label>Nama Lengkap</label>
              <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="field">
              <label>Username</label>
              <input type="text" value="@<?= htmlspecialchars($user['username']) ?>" disabled
                style="opacity:.5;cursor:not-allowed">
            </div>
            <div class="field">
              <label>Email</label>
              <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="field">
              <label>No. HP</label>
              <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                placeholder="08xxxxxxxxxx">
            </div>
            <div class="field">
              <label>Jenjang Pendidikan</label>
              <select name="jenjang">
                <?php foreach (['SD','SMP','SMA','Mahasiswa','Umum'] as $j): ?>
                  <option value="<?= $j ?>" <?= ($user['jenjang'] ?? '') === $j ? 'selected' : '' ?>>
                    <?= $j ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field full">
              <label>Bio / Deskripsi Singkat</label>
              <textarea name="bio" placeholder="Ceritakan sedikit tentang dirimu..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
            </div>
          </div>
          <div class="btn-row">
            <button type="submit" class="btn-save"><i class="fa fa-check"></i> Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Ganti Password -->
    <div class="panel">
      <div class="panel-header"><i class="fa fa-lock"></i> Ganti Password</div>
      <div class="panel-body">
        <form method="POST">
          <input type="hidden" name="change_pass" value="1">
          <div class="form-grid">
            <div class="field full">
              <label>Password Lama</label>
              <div class="pass-field">
                <input type="password" name="old_pass" id="op" placeholder="Masukkan password lama">
                <i class="fa fa-eye toggle-eye" onclick="tp('op',this)"></i>
              </div>
            </div>
            <div class="field">
              <label>Password Baru</label>
              <div class="pass-field">
                <input type="password" name="new_pass" id="np" placeholder="Min. 8 karakter">
                <i class="fa fa-eye toggle-eye" onclick="tp('np',this)"></i>
              </div>
            </div>
            <div class="field">
              <label>Konfirmasi Password Baru</label>
              <div class="pass-field">
                <input type="password" name="cfm_pass" id="cp" placeholder="Ulangi password baru">
                <i class="fa fa-eye toggle-eye" onclick="tp('cp',this)"></i>
              </div>
            </div>
          </div>
          <div class="btn-row">
            <button type="submit" class="btn-save"><i class="fa fa-key"></i> Ubah Password</button>
          </div>
        </form>
      </div>
    </div>

  </div><!-- /profile-right -->
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
function confirmDeleteAvatar() {
  if (confirm('Hapus foto profil? Foto akan diganti dengan inisial nama kamu.')) {
    document.getElementById('deleteAvatarForm').submit();
  }
}
function toggleDD() {
  document.getElementById('dropdown').classList.toggle('show');
}
document.addEventListener('click', e => {
  if (!e.target.closest('.dropdown-wrap'))
    document.getElementById('dropdown').classList.remove('show');
});
function tp(id, ico) {
  const i = document.getElementById(id);
  i.type = i.type === 'password' ? 'text' : 'password';
  ico.className = i.type === 'text' ? 'fa fa-eye-slash toggle-eye' : 'fa fa-eye toggle-eye';
}
</script>
</body>
</html>