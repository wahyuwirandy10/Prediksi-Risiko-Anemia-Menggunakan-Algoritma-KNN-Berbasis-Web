<?php
require_once 'config.php';
requireLogin();
$page_title = 'Profil Saya';
$user = getCurrentUser();
$db = getDB();
$uid = (int)$_SESSION['user_id'];

$success=''; $error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action=$_POST['action']??'';

  if($action==='update_profile'){
    $nama=sanitize($_POST['nama']??'');
    $email=sanitize($_POST['email']??'');
    $umur=(int)($_POST['umur']??0);
    $avatarName = $user['avatar'] ?? null;

    if(empty($nama)||empty($email)||$umur<1){
      $error='Semua field wajib diisi.';
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
      $error='Format email tidak valid.';
    }
    else{
      if(!empty($_FILES['avatar']['name'])){
        $allowed=['jpg','jpeg','png','webp'];
        $ext=strtolower(pathinfo($_FILES['avatar']['name'],PATHINFO_EXTENSION));

        if(!in_array($ext,$allowed)){
          $error='Format foto harus JPG, JPEG, PNG, atau WEBP.';
        } 
        elseif($_FILES['avatar']['size'] > 2 * 1024 * 1024){
          $error='Ukuran foto maksimal 2MB.';
        } 
        else {
          $uploadDir=__DIR__.'/uploads/avatars/';

          if(!is_dir($uploadDir)){
            mkdir($uploadDir,0777,true);
          }

          $avatarName='user_'.$uid.'_'.time().'.'.$ext;
          $targetPath=$uploadDir.$avatarName;

          if(move_uploaded_file($_FILES['avatar']['tmp_name'],$targetPath)){
            if(!empty($user['avatar']) && file_exists($uploadDir.$user['avatar'])){
              unlink($uploadDir.$user['avatar']);
            }
          } else {
            $error='Gagal upload foto profil.';
          }
        }
      }

      if(!$error){
        $stmt=$db->prepare("SELECT id FROM users WHERE email=? AND id!=?");
        $stmt->bind_param('si',$email,$uid);
        $stmt->execute();

        if($stmt->get_result()->num_rows>0){
          $error='Email sudah digunakan.';
        } else {
          $stmt=$db->prepare("UPDATE users SET nama=?,email=?,umur=?,avatar=? WHERE id=?");
          $stmt->bind_param('ssisi',$nama,$email,$umur,$avatarName,$uid);

          if($stmt->execute()){
            $_SESSION['user_name']=$nama;
            $success='Profil berhasil diperbarui!';
            $user=getCurrentUser();
          } else {
            $error='Gagal memperbarui profil.';
          }
        }
      }
    }

  } elseif($action==='update_password'){
    $old=$_POST['old_password']??''; 
    $new=$_POST['new_password']??''; 
    $confirm=$_POST['confirm_password']??'';

    if(md5($old)!==$user['password']){
      $error='Password lama salah.';
    }
    elseif(strlen($new)<6){
      $error='Password baru minimal 6 karakter.';
    }
    elseif($new!==$confirm){
      $error='Konfirmasi tidak cocok.';
    }
    else{
      $db->query("UPDATE users SET password='".md5($new)."' WHERE id=$uid");
      $success='Password berhasil diubah!';
    }
  }
}

$total=$db->query("SELECT COUNT(*) c FROM prediksi WHERE user_id=$uid")->fetch_assoc()['c'];
$anemia=$db->query("SELECT COUNT(*) c FROM prediksi WHERE user_id=$uid AND hasil=1")->fetch_assoc()['c'];
$normal=$total-$anemia;
$last_pred=$db->query("SELECT created_at FROM prediksi WHERE user_id=$uid ORDER BY created_at DESC LIMIT 1")->fetch_assoc();

include 'includes/sidebar.php';

$avatarPath = !empty($user['avatar']) ? 'uploads/avatars/'.$user['avatar'] : '';
?>

<style>
.profile-grid{display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start}
.profile-card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:22px;text-align:center}

.avatar-box{position:relative;width:96px;height:96px;margin:0 auto 14px}
.avatar-ring{
  width:96px;
  height:96px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--primary),var(--accent2));
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:36px;
  font-weight:700;
  color:#fff;
  overflow:hidden;
  box-shadow:0 0 0 4px rgba(108,99,255,0.2);
}
.avatar-ring img{width:100%;height:100%;object-fit:cover}
.avatar-edit-btn{
  position:absolute;
  right:-5px;
  bottom:2px;
  width:38px;
  height:38px;
  border-radius:50%;
  background:var(--surface2);
  border:2px solid rgba(255,255,255,0.65);
  color:#fff;
  display:flex;
  align-items:center;
  justify-content:center;
  cursor:pointer;
  font-size:16px;
  box-shadow:0 4px 14px rgba(0,0,0,0.4);
  transition:all .2s;
}
.avatar-edit-btn:hover{background:var(--surface3);transform:scale(1.04)}
.hidden-avatar-input{display:none}

.profile-name{font-family:'Space Grotesk',sans-serif;font-size:20px;font-weight:700;margin-bottom:3px}
.profile-username{color:var(--text-muted);font-size:13px;margin-bottom:16px}
.pstats{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin:16px 0}
.pstat{background:var(--surface2);border-radius:10px;padding:10px 6px}
.pstat-val{font-family:'Space Grotesk',sans-serif;font-size:20px;font-weight:700}
.pstat-key{font-size:10px;color:var(--text-muted)}
.info-row{display:flex;align-items:center;justify-content:space-between;padding:11px 0;border-bottom:1px solid var(--border);font-size:13px;gap:10px}
.info-row:last-child{border-bottom:none}
.info-key{color:var(--text-muted);display:flex;align-items:center;gap:7px;flex-shrink:0}
.info-val{font-weight:600;word-break:break-all;text-align:right}
.tab-nav{display:flex;gap:4px;background:var(--surface2);padding:4px;border-radius:12px;margin-bottom:20px}
.tab-btn{flex:1;padding:9px;border:none;background:transparent;color:var(--text-muted);font-size:13px;font-weight:500;font-family:inherit;border-radius:8px;cursor:pointer;transition:all 0.2s;-webkit-tap-highlight-color:transparent}
.tab-btn.active{background:var(--surface);color:var(--text);font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,0.3)}
.tab-pane{display:none}
.tab-pane.active{display:block}
@media(max-width:700px){
  .profile-grid{grid-template-columns:1fr}
}
</style>

<div class="profile-grid">
  <div>
    <div class="profile-card" style="margin-bottom:16px">

      <form method="POST" enctype="multipart/form-data" id="avatarForm">
        <input type="hidden" name="action" value="update_profile">
        <input type="hidden" name="nama" value="<?= htmlspecialchars($user['nama']) ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($user['email']) ?>">
        <input type="hidden" name="umur" value="<?= $user['umur'] ?>">

        <div class="avatar-box">
          <div class="avatar-ring">
            <?php if($avatarPath && file_exists(__DIR__.'/'.$avatarPath)): ?>
              <img src="<?= htmlspecialchars($avatarPath) ?>?v=<?= time() ?>" alt="Foto Profil">
            <?php else: ?>
              <?= strtoupper(substr($user['nama'],0,1)) ?>
            <?php endif; ?>
          </div>

          <label for="avatarUpload" class="avatar-edit-btn" title="Ubah Foto">
            <i class="bi bi-pencil"></i>
          </label>

          <input 
            type="file" 
            name="avatar" 
            id="avatarUpload" 
            class="hidden-avatar-input" 
            accept="image/png,image/jpeg,image/jpg,image/webp"
            onchange="document.getElementById('avatarForm').submit();"
          >
        </div>
      </form>

      <div class="profile-name"><?= htmlspecialchars($user['nama']) ?></div>
      <div class="profile-username">@<?= htmlspecialchars($user['username']) ?></div>
      <span class="badge badge-primary"><i class="bi bi-shield-check-fill"></i> <?= ucfirst($user['role']) ?></span>

      <div class="pstats">
        <div class="pstat"><div class="pstat-val"><?= $total ?></div><div class="pstat-key">Total</div></div>
        <div class="pstat"><div class="pstat-val" style="color:#fca5a5"><?= $anemia ?></div><div class="pstat-key">Anemia</div></div>
        <div class="pstat"><div class="pstat-val" style="color:#86efac"><?= $normal ?></div><div class="pstat-key">Normal</div></div>
      </div>
    </div>

    <div class="profile-card">
      <div style="text-align:left">
        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px">Informasi Akun</div>
        <div class="info-row"><div class="info-key"><i class="bi bi-person-fill"></i> Nama</div><div class="info-val"><?= htmlspecialchars($user['nama']) ?></div></div>
        <div class="info-row"><div class="info-key"><i class="bi bi-at"></i> Username</div><div class="info-val"><?= htmlspecialchars($user['username']) ?></div></div>
        <div class="info-row"><div class="info-key"><i class="bi bi-envelope-fill"></i> Email</div><div class="info-val" style="font-size:12px"><?= htmlspecialchars($user['email']) ?></div></div>
        <div class="info-row"><div class="info-key"><i class="bi bi-calendar3"></i> Umur</div><div class="info-val"><?= $user['umur'] ?> thn</div></div>
        <div class="info-row"><div class="info-key"><i class="bi bi-clock-fill"></i> Bergabung</div><div class="info-val" style="font-size:12px"><?= date('d M Y',strtotime($user['created_at'])) ?></div></div>
        <?php if($last_pred): ?>
        <div class="info-row"><div class="info-key"><i class="bi bi-cpu-fill"></i> Terakhir</div><div class="info-val" style="font-size:12px"><?= date('d M Y',strtotime($last_pred['created_at'])) ?></div></div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div>
    <div class="card">
      <?php if($success): ?>
      <div class="alert alert-success" style="margin-bottom:14px"><i class="bi bi-check-circle-fill"></i><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <?php if($error): ?>
      <div class="alert alert-error" style="margin-bottom:14px"><i class="bi bi-x-circle-fill"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="tab-nav">
        <button class="tab-btn active" onclick="switchTab('profile',this)"><i class="bi bi-person-fill"></i> Edit Profil</button>
        <button class="tab-btn" onclick="switchTab('password',this)"><i class="bi bi-lock-fill"></i> Password</button>
      </div>

      <div class="tab-pane active" id="tab-profile">
        <div class="card-title" style="margin-bottom:18px"><i class="bi bi-pencil-fill" style="color:var(--primary)"></i> Edit Profil</div>

        <form method="POST">
          <input type="hidden" name="action" value="update_profile">

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="form-group" style="grid-column:1/-1">
              <label class="form-label">Nama Lengkap</label>
              <div class="input-wrap"><i class="bi bi-person-fill fi"></i><input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required></div>
            </div>

            <div class="form-group">
              <label class="form-label">Username</label>
              <div class="input-wrap"><i class="bi bi-at fi"></i><input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled style="opacity:0.5"></div>
            </div>

            <div class="form-group">
              <label class="form-label">Umur</label>
              <div class="input-wrap"><i class="bi bi-calendar3 fi"></i><input type="number" name="umur" class="form-control" value="<?= $user['umur'] ?>" min="1" max="120" inputmode="numeric" required></div>
            </div>

            <div class="form-group" style="grid-column:1/-1">
              <label class="form-label">Email</label>
              <div class="input-wrap"><i class="bi bi-envelope-fill fi"></i><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required inputmode="email"></div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save-fill"></i> Simpan Perubahan</button>
        </form>
      </div>

      <div class="tab-pane" id="tab-password">
        <div class="card-title" style="margin-bottom:18px"><i class="bi bi-shield-lock-fill" style="color:var(--accent2)"></i> Ubah Password</div>

        <form method="POST" style="max-width:400px">
          <input type="hidden" name="action" value="update_password">

          <div class="form-group">
            <label class="form-label">Password Lama</label>
            <div class="input-wrap"><i class="bi bi-lock-fill fi"></i><input type="password" name="old_password" class="form-control" placeholder="Password lama" required autocomplete="current-password"></div>
          </div>

          <div class="form-group">
            <label class="form-label">Password Baru</label>
            <div class="input-wrap"><i class="bi bi-shield-lock-fill fi"></i><input type="password" name="new_password" class="form-control" placeholder="Min. 6 karakter" required autocomplete="new-password"></div>
          </div>

          <div class="form-group">
            <label class="form-label">Konfirmasi</label>
            <div class="input-wrap"><i class="bi bi-check-circle-fill fi"></i><input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password baru" required autocomplete="new-password"></div>
          </div>

          <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-key-fill"></i> Ubah Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function switchTab(id,btn){
  document.querySelectorAll('.tab-pane').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  document.getElementById('tab-'+id).classList.add('active');
  btn.classList.add('active');
}
</script>

</div></div>
</body></html>