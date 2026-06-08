<?php
require_once 'config.php';
requireLogin();
$page_title = 'Riwayat Prediksi';
$user = getCurrentUser();
$db = getDB();
$uid = (int)$_SESSION['user_id'];

$filter_hasil = $_GET['hasil'] ?? '';
$filter_risiko = $_GET['risiko'] ?? '';
$page = max(1,(int)($_GET['page']??1));
$per_page = 10;

$where = ["user_id = $uid"];
if($filter_hasil!=='') $where[] = "hasil=".(int)$filter_hasil;
if($filter_risiko) $where[] = "tingkat_risiko='".$db->real_escape_string($filter_risiko)."'";
$where_sql = implode(' AND ',$where);

$total_rows = $db->query("SELECT COUNT(*) c FROM prediksi WHERE $where_sql")->fetch_assoc()['c'];
$total_pages = max(1,ceil($total_rows/$per_page));
$offset = ($page-1)*$per_page;

$data=[];
$res=$db->query("SELECT * FROM prediksi WHERE $where_sql ORDER BY created_at DESC LIMIT $per_page OFFSET $offset");
while($r=$res->fetch_assoc()) $data[]=$r;

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete_id'])){
  $del_id=(int)$_POST['delete_id'];
  $db->query("DELETE FROM prediksi WHERE id=$del_id AND user_id=$uid");
  header('Location: riwayat.php');exit();
}

include 'includes/sidebar.php';
?>

<style>
.filter-bar{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:14px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.filter-select{padding:9px 12px;background:var(--surface2);border:1.5px solid var(--border);border-radius:10px;color:var(--text);font-size:13px;font-family:inherit;outline:none;cursor:pointer;-webkit-appearance:none;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238888aa' d='M6 8L1 3h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;padding-right:28px}
.filter-select:focus{border-color:var(--primary)}
.filter-select option{background:#1a1a2e}
.history-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;margin-bottom:10px;transition:all 0.2s;overflow:hidden}
.history-card:active{background:var(--surface2)}
/* Desktop layout */
.hc-inner{padding:16px 20px;display:grid;grid-template-columns:48px 1fr auto auto;align-items:center;gap:16px}
.hc-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.hc-result{font-family:'Space Grotesk',sans-serif;font-size:15px;font-weight:700}
.hc-date{font-size:12px;color:var(--text-muted);margin-top:2px;line-height:1.5}
.hc-params{display:flex;gap:14px;flex-shrink:0}
.hc-param{text-align:center;min-width:40px}
.hc-param-val{font-family:'Space Grotesk',sans-serif;font-size:14px;font-weight:700}
.hc-param-key{font-size:10px;color:var(--text-muted);text-transform:uppercase}
.hc-actions{display:flex;gap:8px;flex-shrink:0}
/* Mobile layout */
@media(max-width:700px){
  .hc-inner{grid-template-columns:44px 1fr auto;grid-template-rows:auto auto;gap:10px 12px;padding:14px 16px}
  .hc-params{grid-column:1/-1;gap:8px;overflow-x:auto;padding-bottom:2px}
  .hc-actions{grid-row:1;grid-column:3}
  .hc-param{min-width:36px}
  .hc-param-val{font-size:13px}
}
@media(max-width:480px){
  .hc-params{display:grid;grid-template-columns:repeat(5,1fr)}
  .hc-param{min-width:0}
}
.pagination{display:flex;gap:6px;justify-content:center;margin-top:18px;flex-wrap:wrap}
.page-btn{min-width:36px;height:36px;border-radius:10px;background:var(--surface);border:1px solid var(--border);color:var(--text-muted);display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:13px;font-weight:600;transition:all 0.2s;padding:0 8px}
.page-btn:active,.page-btn.active{background:var(--primary);color:#fff;border-color:var(--primary)}
.empty-state{text-align:center;padding:50px 20px;color:var(--text-muted)}

/* Modal */
#detailModal{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.75);backdrop-filter:blur(8px);z-index:200;align-items:flex-end;justify-content:center}
#detailModal.show{display:flex}
.modal-box{background:var(--surface);border:1px solid var(--border);border-radius:20px 20px 0 0;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;padding:24px;padding-bottom:calc(24px + env(safe-area-inset-bottom));position:relative;animation:slideUp 0.3s ease}
@keyframes slideUp{from{transform:translateY(100%)}to{transform:translateY(0)}}
@media(min-width:600px){
  #detailModal{align-items:center}
  .modal-box{border-radius:20px;max-height:85vh}
}
.modal-close{position:absolute;top:14px;right:14px;background:var(--surface2);border:1px solid var(--border);border-radius:8px;width:32px;height:32px;color:var(--text);cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center}
</style>

<!-- Filters -->
<div class="filter-bar">
  <form method="GET" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;align-items:center">
    <select name="hasil" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Hasil</option>
      <option value="0" <?= $filter_hasil==='0'?'selected':'' ?>>Normal</option>
      <option value="1" <?= $filter_hasil==='1'?'selected':'' ?>>Anemia</option>
    </select>
    <select name="risiko" class="filter-select" onchange="this.form.submit()">
      <option value="">Semua Risiko</option>
      <?php foreach(['Sangat Rendah','Rendah','Sedang','Tinggi','Sangat Tinggi'] as $rv): ?>
      <option value="<?= $rv ?>" <?= $filter_risiko===$rv?'selected':'' ?>><?= $rv ?></option>
      <?php endforeach; ?>
    </select>
    <?php if($filter_hasil||$filter_risiko): ?>
    <a href="riwayat.php" class="btn btn-outline btn-sm">Reset</a>
    <?php endif; ?>
    <span style="margin-left:auto;font-size:12px;color:var(--text-muted)"><?= $total_rows ?> data</span>
  </form>
</div>

<?php if(empty($data)): ?>
<div class="empty-state">
  <i class="bi bi-clipboard-x" style="font-size:50px;display:block;margin-bottom:14px;opacity:0.25"></i>
  <div style="font-family:'Space Grotesk',sans-serif;font-size:18px;font-weight:600;margin-bottom:6px">Belum Ada Data</div>
  <div style="font-size:13px;margin-bottom:20px">Belum ada prediksi dengan filter ini.</div>
  <a href="prediksi.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Prediksi Sekarang</a>
</div>
<?php else: ?>

<?php foreach($data as $row):
  $isAnemia=$row['hasil']==1;
  $cc=$isAnemia?'#ef4444':'#22c55e';
  $bg=$isAnemia?'rgba(239,68,68,0.1)':'rgba(34,197,94,0.1)';
  $icon=$isAnemia?'⚠️':'✅';
  $rc=['Sangat Rendah'=>'badge-success','Rendah'=>'badge-success','Sedang'=>'badge-warning','Tinggi'=>'badge-danger','Sangat Tinggi'=>'badge-danger'];
?>
<div class="history-card">
  <div class="hc-inner">
    <div class="hc-icon" style="background:<?= $bg ?>"><?= $icon ?></div>
    <div>
      <div class="hc-result" style="color:<?= $cc ?>"><?= htmlspecialchars($row['hasil_label']) ?></div>
      <div class="hc-date">
        <?= date('d M Y, H:i',strtotime($row['created_at'])) ?> ·
        <?= $row['gender']?'Laki-laki':'Perempuan' ?> ·
        <span class="badge <?= $rc[$row['tingkat_risiko']]??'badge-info' ?>" style="font-size:10px"><?= $row['tingkat_risiko'] ?></span>
      </div>
    </div>
    <div class="hc-actions">
      <button onclick='showDetail(<?= htmlspecialchars(json_encode($row)) ?>)' class="btn btn-outline btn-sm"><i class="bi bi-eye-fill"></i></button>
      <form method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
        <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
      </form>
    </div>
    <div class="hc-params">
      <?php foreach([['Hgb',$row['hemoglobin'],'g/dL'],['MCH',$row['mch'],'pg'],['MCHC',$row['mchc'],'g/dL'],['MCV',$row['mcv'],'fL'],['Prob.',$row['probabilitas_anemia'].'%','']] as $p): ?>
      <div class="hc-param">
        <div class="hc-param-val" <?= $p[0]==='Prob.'?'style="color:#ef4444"':'' ?>><?= $p[1] ?></div>
        <div class="hc-param-key"><?= $p[0] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php if($total_pages>1): ?>
<div class="pagination">
  <?php if($page>1): ?><a href="?page=<?= $page-1 ?>&hasil=<?= $filter_hasil ?>&risiko=<?= urlencode($filter_risiko) ?>" class="page-btn"><i class="bi bi-chevron-left"></i></a><?php endif; ?>
  <?php for($i=max(1,$page-2);$i<=min($total_pages,$page+2);$i++): ?>
  <a href="?page=<?= $i ?>&hasil=<?= $filter_hasil ?>&risiko=<?= urlencode($filter_risiko) ?>" class="page-btn <?= $i==$page?'active':'' ?>"><?= $i ?></a>
  <?php endfor; ?>
  <?php if($page<$total_pages): ?><a href="?page=<?= $page+1 ?>&hasil=<?= $filter_hasil ?>&risiko=<?= urlencode($filter_risiko) ?>" class="page-btn"><i class="bi bi-chevron-right"></i></a><?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Detail Modal (bottom sheet on mobile) -->
<div id="detailModal" onclick="if(event.target===this)closeModal()">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <div id="detailContent"></div>
  </div>
</div>

<script>
function closeModal(){document.getElementById('detailModal').classList.remove('show')}

function showDetail(row){
  const isAnemia=row.hasil==1;
  const color=isAnemia?'#ef4444':'#22c55e';
  const icon=isAnemia?'⚠️':'✅';
  const interps=row.interpretasi?row.interpretasi.split('|').filter(Boolean):[];
  const interpHTML=interps.length>0
    ?interps.map(i=>`<div style="padding:8px 11px;background:rgba(239,68,68,0.08);border-radius:8px;font-size:13px;color:#fca5a5;margin-bottom:5px;border-left:3px solid #ef4444"><i class="bi bi-exclamation-circle"></i> ${i}</div>`).join('')
    :'<div style="padding:8px 11px;background:rgba(34,197,94,0.08);border-radius:8px;font-size:13px;color:#86efac;border-left:3px solid #22c55e"><i class="bi bi-check-circle"></i> Semua parameter normal</div>';

  document.getElementById('detailContent').innerHTML=`
    <div style="text-align:center;margin-bottom:20px">
      <div style="font-size:44px;margin-bottom:8px">${icon}</div>
      <div style="font-family:'Space Grotesk',sans-serif;font-size:20px;font-weight:800;color:${color}">${row.hasil_label}</div>
      <div style="font-size:12px;color:var(--text-muted);margin-top:3px">${new Date(row.created_at).toLocaleString('id-ID')}</div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px">
      <div style="background:var(--surface2);border-radius:11px;padding:12px;text-align:center"><div style="font-size:10px;color:var(--text-muted)">Gender</div><div style="font-weight:700;margin-top:4px;font-size:14px">${row.gender==1?'👨 Laki-laki':'👩 Perempuan'}</div></div>
      <div style="background:var(--surface2);border-radius:11px;padding:12px;text-align:center"><div style="font-size:10px;color:var(--text-muted)">Tingkat Risiko</div><div style="font-weight:700;margin-top:4px;color:${color};font-size:14px">${row.tingkat_risiko}</div></div>
      <div style="background:var(--surface2);border-radius:11px;padding:12px;text-align:center"><div style="font-size:10px;color:var(--text-muted)">Hemoglobin</div><div style="font-weight:700;font-size:17px;margin-top:3px">${row.hemoglobin}<small style="font-size:11px;color:var(--text-muted)"> g/dL</small></div></div>
      <div style="background:var(--surface2);border-radius:11px;padding:12px;text-align:center"><div style="font-size:10px;color:var(--text-muted)">MCH</div><div style="font-weight:700;font-size:17px;margin-top:3px">${row.mch}<small style="font-size:11px;color:var(--text-muted)"> pg</small></div></div>
      <div style="background:var(--surface2);border-radius:11px;padding:12px;text-align:center"><div style="font-size:10px;color:var(--text-muted)">MCHC</div><div style="font-weight:700;font-size:17px;margin-top:3px">${row.mchc}<small style="font-size:11px;color:var(--text-muted)"> g/dL</small></div></div>
      <div style="background:var(--surface2);border-radius:11px;padding:12px;text-align:center"><div style="font-size:10px;color:var(--text-muted)">MCV</div><div style="font-weight:700;font-size:17px;margin-top:3px">${row.mcv}<small style="font-size:11px;color:var(--text-muted)"> fL</small></div></div>
    </div>
    <div style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:5px"><span>Prob. Anemia</span><strong style="color:#ef4444">${row.probabilitas_anemia}%</strong></div>
      <div style="background:var(--surface2);height:8px;border-radius:4px;overflow:hidden"><div style="height:100%;width:${row.probabilitas_anemia}%;background:linear-gradient(90deg,#f97316,#ef4444);border-radius:4px"></div></div>
    </div>
    <div style="margin-bottom:12px;font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px">Interpretasi Klinis</div>
    ${interpHTML}`;
  document.getElementById('detailModal').classList.add('show');
}
</script>

</div></div>
</body></html>
