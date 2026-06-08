<?php
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $umur = (int)($_POST['umur'] ?? 0);

    if (empty($nama) || empty($username) || empty($email) || empty($password) || $umur <= 0) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif ($umur < 1 || $umur > 120) {
        $error = 'Umur tidak valid.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Username atau email sudah terdaftar.';
        } else {
            $hashed = md5($password);
            $stmt = $db->prepare("INSERT INTO users (nama, username, email, password, umur) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssi', $nama, $username, $email, $hashed, $umur);

            if ($stmt->execute()) {
                $success = 'Registrasi berhasil! Silakan login.';
            } else {
                $error = 'Terjadi kesalahan. Coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar — AnemiaPredict</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

:root{
  --primary:#6c63ff;
  --primary-dark:#5a52e0;
  --primary-light:#8b85ff;
  --accent:#00d4aa;
  --bg:#0a0a14;
  --surface:#12121e;
  --surface2:#1a1a2e;
  --border:rgba(255,255,255,0.08);
  --text:#f0f0ff;
  --text-muted:#8888aa;
}

body{
  font-family:'Plus Jakarta Sans',sans-serif;
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:20px;
  overflow-x:hidden;
}

body::before{
  content:'';
  position:fixed;
  inset:0;
  background:
    radial-gradient(ellipse 60% 80% at 20% 20%,rgba(108,99,255,0.2),transparent 60%),
    radial-gradient(ellipse 60% 60% at 80% 80%,rgba(0,212,170,0.15),transparent 60%);
  pointer-events:none;
}

.container{
  width:100%;
  max-width:940px;
  background:var(--surface);
  border-radius:28px;
  overflow:hidden;
  border:1px solid var(--border);
  box-shadow:0 40px 100px rgba(0,0,0,0.5);
  display:flex;
  position:relative;
  z-index:1;
}

.side-panel{
  width:280px;
  background:linear-gradient(160deg,var(--primary),var(--primary-dark) 50%,#1a0a3e);
  padding:48px 32px;
  display:flex;
  flex-direction:column;
  justify-content:center;
  position:relative;
  overflow:hidden;
  flex-shrink:0;
}

.side-panel::before{
  content:'';
  position:absolute;
  top:-60px;
  right:-60px;
  width:200px;
  height:200px;
  background:rgba(255,255,255,0.08);
  border-radius:50%;
}

.side-panel::after{
  content:'';
  position:absolute;
  bottom:-40px;
  left:-40px;
  width:160px;
  height:160px;
  background:rgba(0,212,170,0.2);
  border-radius:50%;
}

.side-brand{
  position:relative;
  z-index:1;
}

.side-logo{
  width:64px;
  height:64px;
  background:rgba(255,255,255,0.15);
  backdrop-filter:blur(10px);
  border-radius:18px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:28px;
  margin-bottom:24px;
  border:1px solid rgba(255,255,255,0.2);
}

.side-title{
  font-family:'Space Grotesk',sans-serif;
  font-size:24px;
  font-weight:700;
  margin-bottom:12px;
}

.side-desc{
  font-size:14px;
  opacity:0.75;
  line-height:1.6;
  margin-bottom:40px;
}

.feature-item{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:16px;
  font-size:14px;
  opacity:0.85;
}

.feature-icon{
  width:32px;
  height:32px;
  background:rgba(255,255,255,0.12);
  border-radius:8px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:14px;
  flex-shrink:0;
}

.form-panel{
  flex:1;
  padding:48px 40px;
}

.form-title{
  font-family:'Space Grotesk',sans-serif;
  font-size:26px;
  font-weight:700;
  margin-bottom:6px;
}

.form-sub{
  color:var(--text-muted);
  font-size:14px;
  margin-bottom:32px;
}

.form-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:16px;
}

.form-grid .full{
  grid-column:1/-1;
}

.label{
  display:block;
  font-size:12px;
  font-weight:700;
  color:var(--text-muted);
  text-transform:uppercase;
  letter-spacing:0.5px;
  margin-bottom:8px;
}

.input-wrap{
  position:relative;
}

.input-icon{
  position:absolute;
  left:14px;
  top:50%;
  transform:translateY(-50%);
  color:var(--text-muted);
  font-size:16px;
  pointer-events:none;
  z-index:1;
}

.form-input{
  width:100%;
  padding:12px 14px 12px 42px;
  background:var(--surface2);
  border:1.5px solid var(--border);
  border-radius:12px;
  color:var(--text);
  font-size:14px;
  font-family:inherit;
  outline:none;
  transition:all 0.3s;
}

.form-input:focus{
  border-color:var(--primary);
  background:rgba(108,99,255,0.06);
  box-shadow:0 0 0 3px rgba(108,99,255,0.12);
}

.input-wrap:focus-within .input-icon{
  color:var(--primary-light);
}

.error-alert,
.success-alert{
  border-radius:12px;
  padding:12px 16px;
  font-size:13px;
  margin-bottom:20px;
  display:flex;
  align-items:center;
  gap:8px;
}

.error-alert{
  background:rgba(239,68,68,0.1);
  border:1px solid rgba(239,68,68,0.3);
  color:#fca5a5;
}

.success-alert{
  background:rgba(34,197,94,0.1);
  border:1px solid rgba(34,197,94,0.3);
  color:#86efac;
}

.btn-primary{
  width:100%;
  padding:14px;
  background:linear-gradient(135deg,var(--primary),var(--primary-dark));
  border:none;
  border-radius:12px;
  color:#fff;
  font-size:15px;
  font-weight:700;
  font-family:inherit;
  cursor:pointer;
  transition:all 0.3s;
  margin-top:16px;
}

.btn-primary:hover{
  transform:translateY(-2px);
  box-shadow:0 12px 30px rgba(108,99,255,0.5);
}

.login-link{
  text-align:center;
  font-size:14px;
  color:var(--text-muted);
  margin-top:20px;
}

.login-link a{
  color:var(--primary-light);
  font-weight:600;
  text-decoration:none;
}

.strength-bar{
  height:3px;
  background:var(--border);
  border-radius:2px;
  margin-top:6px;
  overflow:hidden;
}

.strength-fill{
  height:100%;
  border-radius:2px;
  transition:all 0.3s;
  width:0;
}

/* RESPONSIVE HP */
@media(max-width:768px){
  body{
    padding:16px;
    align-items:flex-start;
  }

  .container{
    max-width:100%;
    width:100%;
    flex-direction:column;
    border-radius:22px;
  }

  .side-panel{
    width:100%;
    padding:28px 24px;
    min-height:auto;
  }

  .side-logo{
    width:54px;
    height:54px;
    font-size:24px;
    margin-bottom:16px;
  }

  .side-title{
    font-size:24px;
  }

  .side-desc{
    margin-bottom:22px;
  }

  .feature-item{
    font-size:14px;
    margin-bottom:12px;
  }

  .form-panel{
    width:100%;
    padding:28px 24px;
  }

  .form-title{
    font-size:24px;
  }

  .form-grid{
    grid-template-columns:1fr;
    gap:16px;
  }

  .form-grid .full{
    grid-column:auto;
  }
}

@media(max-width:420px){
  body{
    padding:10px;
  }

  .container{
    border-radius:18px;
  }

  .side-panel{
    padding:24px 20px;
  }

  .form-panel{
    padding:24px 20px;
  }

  .side-title{
    font-size:22px;
  }

  .form-title{
    font-size:22px;
  }

  .form-input{
    font-size:14px;
  }
}
</style>
</head>

<body>
<div class="container">
  <div class="side-panel">
    <div class="side-brand">
      <div class="side-logo">🩸</div>
      <div class="side-title">Prediksi Anemia</div>
      <div class="side-desc">Bergabunglah dan mulai prediksi risiko anemia secara akurat.</div>

      <div class="feature-item"><div class="feature-icon">🧠</div>Algoritma KNN Terlatih</div>
      <div class="feature-item"><div class="feature-icon">📊</div>Akurasi 96.14%</div>
      <div class="feature-item"><div class="feature-icon">📱</div>Hasil Instan & Detail</div>
      <div class="feature-item"><div class="feature-icon">🔒</div>Data Aman & Terenkripsi</div>
    </div>
  </div>

  <div class="form-panel">
    <div class="form-title">Buat Akun Baru</div>
    <div class="form-sub">Isi data diri Anda untuk mendaftar</div>

    <?php if ($error): ?>
      <div class="error-alert">
        <i class="bi bi-x-circle-fill"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success-alert">
        <i class="bi bi-check-circle-fill"></i>
        <?= htmlspecialchars($success) ?>
        <a href="login.php" style="color:#86efac;font-weight:700;margin-left:4px">Login sekarang →</a>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-grid">
        <div class="form-group full">
          <label class="label">Nama Lengkap</label>
          <div class="input-wrap">
            <i class="bi bi-person-fill input-icon"></i>
            <input type="text" name="nama" class="form-input" placeholder="Nama lengkap Anda" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label class="label">Username</label>
          <div class="input-wrap">
            <i class="bi bi-at input-icon"></i>
            <input type="text" name="username" class="form-input" placeholder="Username unik" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label class="label">Umur</label>
          <div class="input-wrap">
            <i class="bi bi-calendar-fill input-icon"></i>
            <input type="number" name="umur" class="form-input" placeholder="Umur" min="1" max="120" value="<?= htmlspecialchars($_POST['umur'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-group full">
          <label class="label">Email</label>
          <div class="input-wrap">
            <i class="bi bi-envelope-fill input-icon"></i>
            <input type="email" name="email" class="form-input" placeholder="email@domain.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label class="label">Password</label>
          <div class="input-wrap">
            <i class="bi bi-lock-fill input-icon"></i>
            <input type="password" name="password" id="pwd" class="form-input" placeholder="Min. 6 karakter" required oninput="checkStrength(this.value)">
          </div>
          <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
        </div>

        <div class="form-group">
          <label class="label">Konfirmasi Password</label>
          <div class="input-wrap">
            <i class="bi bi-shield-lock-fill input-icon"></i>
            <input type="password" name="confirm_password" class="form-input" placeholder="Ulangi password" required>
          </div>
        </div>
      </div>

      <button type="submit" class="btn-primary">
        Daftar Sekarang <i class="bi bi-arrow-right-circle-fill"></i>
      </button>
    </form>

    <div class="login-link">
      Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
  </div>
</div>

<script>
function checkStrength(val) {
  const fill = document.getElementById('strengthFill');
  let score = 0;

  if (val.length >= 6) score++;
  if (val.length >= 10) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  const colors = ['#ef4444','#f97316','#eab308','#22c55e','#16a34a'];

  fill.style.width = (score * 20) + '%';
  fill.style.background = colors[score - 1] || 'transparent';
}
</script>
</body>
</html>