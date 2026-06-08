<?php
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && $user['password'] === md5($password)) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Prediksi Anemia</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --primary:#6c63ff;--primary-dark:#5a52e0;--primary-light:#8b85ff;
  --accent:#00d4aa;--accent2:#ff6b9d;
  --bg:#0a0a14;--surface:#12121e;--surface2:#1a1a2e;
  --border:rgba(255,255,255,0.08);
  --text:#f0f0ff;--text-muted:#8888aa;
}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;overflow:hidden}
.left-panel{flex:1;position:relative;display:flex;align-items:center;justify-content:center;overflow:hidden}
.left-panel::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 80% at 30% 40%,rgba(108,99,255,0.3),transparent 70%),radial-gradient(ellipse 60% 60% at 80% 80%,rgba(0,212,170,0.2),transparent 60%);pointer-events:none}
.orb{position:absolute;border-radius:50%;filter:blur(60px);opacity:0.6}
.orb-1{width:400px;height:400px;background:rgba(108,99,255,0.4);top:-100px;left:-100px;animation:float 8s ease-in-out infinite}
.orb-2{width:300px;height:300px;background:rgba(0,212,170,0.3);bottom:-80px;right:-60px;animation:float 10s ease-in-out infinite reverse}
.orb-3{width:200px;height:200px;background:rgba(255,107,157,0.25);top:50%;left:50%;transform:translate(-50%,-50%);animation:float 6s ease-in-out infinite}
@keyframes float{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-30px) scale(1.05)}}
.left-content{position:relative;z-index:1;text-align:center;padding:40px}
.brand-logo{width:80px;height:80px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:36px;box-shadow:0 20px 60px rgba(108,99,255,0.5)}
.brand-name{font-family:'Space Grotesk',sans-serif;font-size:36px;font-weight:700;background:linear-gradient(135deg,#fff,var(--primary-light));-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:12px}
.brand-tagline{color:var(--text-muted);font-size:16px;line-height:1.6;max-width:340px;margin:0 auto 48px}
.stats-row{display:flex;gap:24px;justify-content:center}
.stat-card{background:rgba(255,255,255,0.05);backdrop-filter:blur(20px);border:1px solid var(--border);border-radius:16px;padding:20px 24px;text-align:center}
.stat-number{font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:700;background:linear-gradient(135deg,var(--primary-light),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.stat-label{font-size:12px;color:var(--text-muted);margin-top:4px}
.right-panel{width:480px;min-height:100vh;background:var(--surface);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px 40px;position:relative}
.right-panel::before{content:'';position:absolute;top:0;left:0;bottom:0;width:1px;background:linear-gradient(to bottom,transparent,var(--primary),var(--accent),transparent)}
.form-card{width:100%;max-width:380px}
.form-title{font-family:'Space Grotesk',sans-serif;font-size:28px;font-weight:700;margin-bottom:8px}
.form-subtitle{color:var(--text-muted);font-size:14px;margin-bottom:36px}
.form-group{margin-bottom:20px}
.form-label{display:block;font-size:13px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:10px}
.input-wrap{position:relative}
.input-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:18px;pointer-events:none;transition:color 0.3s}
.form-input{width:100%;padding:14px 44px;background:var(--surface2);border:1.5px solid var(--border);border-radius:14px;color:var(--text);font-size:15px;font-family:inherit;outline:none;transition:all 0.3s}
.form-input:focus{border-color:var(--primary);background:rgba(108,99,255,0.08);box-shadow:0 0 0 4px rgba(108,99,255,0.15)}
.form-input:focus + .input-icon,.input-wrap:focus-within .input-icon{color:var(--primary-light)}
.input-icon{left:16px}
.input-icon.right{left:auto;right:16px;cursor:pointer}
.form-input{padding:14px 16px 14px 48px}
.error-alert{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:14px 16px;font-size:14px;color:#fca5a5;margin-bottom:20px;display:flex;align-items:center;gap:10px}
.btn-primary{width:100%;padding:15px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));border:none;border-radius:14px;color:#fff;font-size:16px;font-weight:700;font-family:inherit;cursor:pointer;transition:all 0.3s;position:relative;overflow:hidden;margin-top:8px}
.btn-primary::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--primary-light),var(--primary));opacity:0;transition:opacity 0.3s}
.btn-primary:hover::before{opacity:1}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 16px 40px rgba(108,99,255,0.5)}
.btn-primary:active{transform:translateY(0)}
.btn-primary span{position:relative;z-index:1}
.divider{display:flex;align-items:center;gap:12px;margin:24px 0}
.divider-line{flex:1;height:1px;background:var(--border)}
.divider-text{font-size:12px;color:var(--text-muted)}
.register-link{text-align:center;font-size:14px;color:var(--text-muted)}
.register-link a{color:var(--primary-light);font-weight:600;text-decoration:none;transition:color 0.2s}
.register-link a:hover{color:var(--accent)}
.password-strength{height:3px;border-radius:2px;background:var(--border);margin-top:8px;overflow:hidden}
</style>
</head>
<body>
<div class="left-panel">
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
  <div class="left-content">
    <div class="brand-logo">🩸</div>
    <div class="brand-name">Prediksi Anemia</div>
    <div class="brand-tagline">Sistem Prediksi Risiko Anemia Berbasis Web menggunakan Algoritma K-Nearest Neighbors (KNN)</div>
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-number">96.14%</div>
        <div class="stat-label">Akurasi Model</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">1136</div>
        <div class="stat-label">Data Training</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">286</div>
        <div class="stat-label">Data Testing</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">KNN</div>
        <div class="stat-label">Algoritma</div>
      </div>
    </div>
  </div>
</div>

<div class="right-panel">
  <div class="form-card">
    <div class="form-title">Selamat Datang</div>
    <div class="form-subtitle">Masuk ke sistem prediksi anemia Anda</div>

    <?php if ($error): ?>
    <div class="error-alert"><i class="bi bi-exclamation-circle-fill"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="form-label">Username / Email</label>
        <div class="input-wrap">
          <i class="bi bi-person-fill input-icon"></i>
          <input type="text" name="username" class="form-input" placeholder="Masukkan username atau email" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autocomplete="username">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-wrap">
          <i class="bi bi-lock-fill input-icon"></i>
          <input type="password" name="password" id="passwordInput" class="form-input" placeholder="Masukkan password" required autocomplete="current-password">
          <i class="bi bi-eye-fill input-icon right" id="togglePwd" onclick="togglePassword()"></i>
        </div>
      </div>
      <button type="submit" class="btn-primary"><span>Login <i class="bi bi-arrow-right-circle-fill ms-2"></i></span></button>
    </form>

    <div class="divider">
      <div class="divider-line"></div>
      <div class="divider-text">atau</div>
      <div class="divider-line"></div>
    </div>
    <div class="register-link">Belum punya akun? <a href="register.php">Daftar Sekarang</a></div>
     <div style="
    margin-top:24px;
    width:100%;
    padding:16px;
    background:rgba(108,99,255,0.08);
    border-radius:12px;
    border:1px solid rgba(108,99,255,0.2);
    text-align:center;
    box-sizing:border-box;
    ">
    <div style="
        font-size:12px;
        color:var(--text-muted);
        font-weight:500;
    ">
        © 2026 Prediksi Anemia — Developed by Ilfa Hani. All Rights Reserved.
    </div>
  </div>

<script>
function togglePassword() {
  const inp = document.getElementById('passwordInput');
  const ico = document.getElementById('togglePwd');
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.className = 'bi bi-eye-slash-fill input-icon right';
  } else {
    inp.type = 'password';
    ico.className = 'bi bi-eye-fill input-icon right';
  }
}
</script>
</body>
</html>
