<?php
require_once '../config/db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ../pages/dashboard.php'); exit;
}

$error = '';
$oldUsername = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $oldUsername = $username;

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
      $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows > 0) {
    $user = $res->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Refresh status premium
                refreshPremiumStatus($conn, $user['id']);
                // Ambil ulang data terbaru
                $res2 = $conn->query("SELECT * FROM users WHERE id={$user['id']} LIMIT 1");
                $user = $res2->fetch_assoc();

                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['name']     = $user['name'];

                // Remember me
                if (!empty($_POST['remember'])) {
                    setcookie('roxe_remember', $username, time() + (30 * 86400), '/');
                }

                header('Location: ../pages/dashboard.php'); exit;
            } else {
                $error = 'Username atau password salah.';
            }
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

// Remember me cookie
$rememberedUser = $_COOKIE['roxe_remember'] ?? '';
if (empty($oldUsername) && $rememberedUser) $oldUsername = $rememberedUser;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ROXE — Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/register.css">
<link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
<nav class="navbar"><a href="login.php" class="nav-logo"><img src="../assets/img/ROXE.png" alt="ROXE"></a></nav>

<main>
<div class="card">
  <div class="card-logo"><span>LOGIN</span></div>
  <p class="card-sub">Masuk ke akun kamu</p>
  <div class="divider"></div>

  <?php if ($error): ?>
  <div class="alert alert-error">
    <i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <form method="POST" class="form-body">
    <div class="input-wrap">
      <label>Username</label>
      <div class="input-group">
        <input type="text" name="username" value="<?= htmlspecialchars($oldUsername) ?>"
          placeholder="Masukkan username" autocomplete="username" required>
        <i class="fa fa-user ico"></i>
      </div>
    </div>

    <div class="input-wrap">
      <label>Password</label>
      <div class="input-group">
        <input type="password" name="password" id="passInput"
          placeholder="Masukkan password" autocomplete="current-password" required>
        <i class="fa fa-lock ico"></i>
        <i class="fa fa-eye ico-right" onclick="tp('passInput',this)"></i>
      </div>
    </div>

    <div class="row-util">
      <!-- <label class="remember">
        <input type="checkbox" name="remember" <?= $rememberedUser?'checked':'' ?>> Ingat saya
      </label> -->
      <a href="#" class="forgot" onclick="alert('Hubungi admin ROXE via Discord/Instagram.')">Lupa password?</a>
    </div>

    <button type="submit" class="btn-login">
        Masuk
    </button>

  <div class="divider"></div>
  <p class="bottom-link">Belum punya akun? <a href="register.php"><u>Daftar di sini</u></a></p>
</div>
</main>

<?php include '../includes/footer.php'; ?>
<script>
function tp(id,ico){const i=document.getElementById(id);i.type=i.type==='password'?'text':'password';ico.className=i.type==='text'?'fa fa-eye-slash ico-right':'fa fa-eye ico-right';}
</script>
</body>
</html>