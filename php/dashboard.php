<?php
require_once 'config.php';
requireLogin();
$page_title = 'Dashboard';
$user = getCurrentUser();
$db = getDB();
$uid = (int)$_SESSION['user_id'];

$total  = $db->query("SELECT COUNT(*) c FROM prediksi WHERE user_id=$uid")->fetch_assoc()['c'];
$anemia = $db->query("SELECT COUNT(*) c FROM prediksi WHERE user_id=$uid AND hasil=1")->fetch_assoc()['c'];
$normal = $total - $anemia;
$last   = $db->query("SELECT * FROM prediksi WHERE user_id=$uid ORDER BY created_at DESC LIMIT 1")->fetch_assoc();

$monthly = [];
$res = $db->query("SELECT DATE_FORMAT(created_at,'%b') m, COUNT(*) total, SUM(hasil) anemia FROM prediksi WHERE user_id=$uid AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at,'%Y-%m'),DATE_FORMAT(created_at,'%b') ORDER BY MIN(created_at)");
while($r = $res->fetch_assoc()) $monthly[] = $r;

$recent = [];
$res2 = $db->query("SELECT * FROM prediksi WHERE user_id=$uid ORDER BY created_at DESC LIMIT 5");
while($r = $res2->fetch_assoc()) $recent[] = $r;

include 'includes/sidebar.php';
?>

<style>
.knn-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.last-params{display:grid;grid-template-columns:1fr 1fr;gap:8px}

.dashboard-grid{
  display:grid;
  grid-template-columns:minmax(0,1fr) 340px;
  gap:20px;
  margin-bottom:24px;
}

.two-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
  margin-bottom:24px;
}

.chart-wrap{
  height:300px;
  position:relative;
  width:100%;
}

.donut-wrap{
  height:190px;
  position:relative;
  width:100%;
}

.card{
  min-width:0;
}

.card canvas{
  width:100% !important;
  max-width:100% !important;
}

.table-wrap{
  width:100%;
  overflow-x:auto;
  -webkit-overflow-scrolling:touch;
}

.table-wrap table{
  min-width:850px;
}

@media(max-width:900px){
  .dashboard-grid,
  .two-grid{
    grid-template-columns:1fr;
  }

  .knn-info-grid{
    grid-template-columns:1fr 1fr;
  }

  .content{
    padding:18px;
  }

  .chart-wrap{
    height:280px;
  }
}

@media(max-width:600px){
  .content{
    padding:14px !important;
  }

  .stat-grid{
    grid-template-columns:1fr !important;
    gap:14px !important;
  }

  .stat-card,
  .card{
    padding:16px !important;
    border-radius:16px !important;
  }

  .card-header{
    flex-direction:column;
    align-items:flex-start !important;
    gap:10px;
  }

  .card-title{
    font-size:15px !important;
    line-height:1.4;
  }

  .knn-info-grid,
  .last-params{
    grid-template-columns:1fr;
  }

  .chart-wrap{
    height:250px !important;
  }

  .donut-wrap{
    height:180px !important;
  }

  .topbar{
    padding:0 14px !important;
    gap:10px !important;
  }

  .page-title{
    font-size:16px !important;
  }

  .page-breadcrumb{
    font-size:11px !important;
  }

  .topbar-right{
    gap:6px !important;
  }

  .topbar-right .btn-primary{
    display:none !important;
  }

  .badge{
    font-size:10px !important;
    padding:4px 8px !important;
  }
}

@media(max-width:380px){
  .content{
    padding:10px !important;
  }

  .stat-value{
    font-size:26px !important;
  }

  .chart-wrap{
    height:230px !important;
  }

  .donut-wrap{
    height:165px !important;
  }
}
</style>

<div class="stat-grid">
  <div class="stat-card" style="--card-color:var(--primary)">
    <div class="stat-icon" style="background:rgba(108,99,255,0.15)">🔬</div>
    <div class="stat-value" style="background:linear-gradient(135deg,var(--primary-light),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent"><?= $total ?></div>
    <div class="stat-label">Total Prediksi</div>
    <div class="stat-trend trend-up"><i class="bi bi-arrow-up-right"></i> Semua waktu</div>
  </div>

  <div class="stat-card" style="--card-color:var(--danger)">
    <div class="stat-icon" style="background:rgba(239,68,68,0.12)">⚠️</div>
    <div class="stat-value" style="color:#fca5a5"><?= $anemia ?></div>
    <div class="stat-label">Terdeteksi Anemia</div>
    <div class="stat-trend trend-down"><i class="bi bi-dash-circle"></i> <?= $total>0?round($anemia/$total*100,1):0 ?>% dari total</div>
  </div>

  <div class="stat-card" style="--card-color:var(--success)">
    <div class="stat-icon" style="background:rgba(34,197,94,0.12)">✅</div>
    <div class="stat-value" style="color:#86efac"><?= $normal ?></div>
    <div class="stat-label">Hasil Normal</div>
    <div class="stat-trend trend-up"><i class="bi bi-check-circle"></i> <?= $total>0?round($normal/$total*100,1):0 ?>% dari total</div>
  </div>

  <div class="stat-card" style="--card-color:var(--accent)">
    <div class="stat-icon" style="background:rgba(0,212,170,0.12)">🎯</div>
    <div class="stat-value" style="color:var(--accent)">96.14%</div>
    <div class="stat-label">Akurasi KNN</div>
    <div class="stat-trend trend-up"><i class="bi bi-cpu"></i> K=5, N=1421</div>
  </div>
</div>

<div class="dashboard-grid">
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="bi bi-bar-chart-fill" style="color:var(--primary)"></i> Statistik 6 Bulan</div>
      <span class="badge badge-primary">Grafik</span>
    </div>
    <div class="chart-wrap">
      <canvas id="barChart"></canvas>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="bi bi-pie-chart-fill" style="color:var(--accent2)"></i> Distribusi</div>
    </div>

    <?php if($total>0): ?>
    <div class="donut-wrap">
      <canvas id="donutChart"></canvas>
    </div>
    <div style="display:flex;gap:16px;justify-content:center;margin-top:14px;flex-wrap:wrap">
      <div style="display:flex;align-items:center;gap:6px;font-size:13px">
        <div style="width:10px;height:10px;border-radius:3px;background:#ef4444"></div>Anemia (<?= $anemia ?>)
      </div>
      <div style="display:flex;align-items:center;gap:6px;font-size:13px">
        <div style="width:10px;height:10px;border-radius:3px;background:#22c55e"></div>Normal (<?= $normal ?>)
      </div>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:40px;color:var(--text-muted)">
      <i class="bi bi-bar-chart" style="font-size:36px;display:block;margin-bottom:10px"></i>Belum ada data
    </div>
    <?php endif; ?>
  </div>
</div>

<div class="two-grid">
  <div class="card" style="background:linear-gradient(135deg,rgba(108,99,255,0.1),rgba(0,212,170,0.05));border-color:rgba(108,99,255,0.2)">
    <div class="card-title" style="margin-bottom:16px"><i class="bi bi-cpu-fill" style="color:var(--primary)"></i> Informasi Model KNN</div>

    <div class="knn-info-grid">
      <?php
      $infos=[
        ['Algoritma','K-Nearest Neighbors','bi-diagram-3','var(--primary)'],
        ['Nilai K','5 (Tetangga)','bi-hash','var(--accent)'],
        ['Akurasi Test','96.14%','bi-trophy-fill','#eab308'],
        ['Total Dataset','1421 Data','bi-database-fill','#3b82f6'],
        ['Fitur Input','5 Parameter','bi-list-check','#ec4899'],
        ['Kelas Output','2 Kelas','bi-toggle2-on','#8b5cf6'],
      ];
      foreach($infos as $i):
      ?>
      <div style="background:var(--surface2);border-radius:10px;padding:12px;border:1px solid var(--border)">
        <div style="display:flex;align-items:center;gap:6px;margin-bottom:5px">
          <i class="bi <?= $i[2] ?>" style="color:<?= $i[3] ?>;font-size:13px"></i>
          <span style="font-size:10px;color:var(--text-muted);font-weight:600"><?= $i[0] ?></span>
        </div>
        <div style="font-family:'Space Grotesk',sans-serif;font-size:13px;font-weight:700"><?= $i[1] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-title" style="margin-bottom:16px"><i class="bi bi-clock-history" style="color:var(--accent)"></i> Prediksi Terakhir</div>

    <?php if($last): ?>
    <div style="text-align:center;margin-bottom:16px">
      <div style="width:70px;height:70px;border-radius:50%;border:3px solid <?= $last['hasil']?'#ef4444':'#22c55e' ?>;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:28px;background:<?= $last['hasil']?'rgba(239,68,68,0.1)':'rgba(34,197,94,0.1)' ?>">
        <?= $last['hasil']?'⚠️':'✅' ?>
      </div>
      <div style="font-family:'Space Grotesk',sans-serif;font-size:20px;font-weight:700;color:<?= $last['hasil']?'#fca5a5':'#86efac' ?>">
        <?= htmlspecialchars($last['hasil_label']) ?>
      </div>
      <div style="font-size:12px;color:var(--text-muted);margin-top:3px"><?= date('d M Y, H:i',strtotime($last['created_at'])) ?></div>
    </div>

    <div class="last-params">
      <?php
      $params=[
        ['Hemoglobin',$last['hemoglobin'],'g/dL'],
        ['MCH',$last['mch'],'pg'],
        ['MCHC',$last['mchc'],'g/dL'],
        ['MCV',$last['mcv'],'fL']
      ];
      foreach($params as $p):
      ?>
      <div style="background:var(--surface2);border-radius:10px;padding:10px;border:1px solid var(--border)">
        <div style="font-size:10px;color:var(--text-muted)"><?= $p[0] ?></div>
        <div style="font-weight:700;font-size:14px;margin-top:3px"><?= $p[1] ?> <span style="font-size:10px;color:var(--text-muted)"><?= $p[2] ?></span></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:30px;color:var(--text-muted)">
      <i class="bi bi-clipboard-x" style="font-size:36px;display:block;margin-bottom:10px"></i>
      Belum ada prediksi<br>
      <a href="prediksi.php" class="btn btn-primary btn-sm" style="margin-top:14px;display:inline-flex">Mulai Prediksi</a>
    </div>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-table" style="color:var(--accent3)"></i> Riwayat Terbaru</div>
    <a href="riwayat.php" class="btn btn-outline btn-sm">Semua <i class="bi bi-arrow-right"></i></a>
  </div>

  <?php if(empty($recent)): ?>
  <div style="text-align:center;padding:28px;color:var(--text-muted);font-size:14px">
    Belum ada riwayat. <a href="prediksi.php" style="color:var(--primary-light)">Mulai prediksi!</a>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Gender</th>
          <th>Hemoglobin</th>
          <th>MCH</th>
          <th>MCHC</th>
          <th>MCV</th>
          <th>Risiko</th>
          <th>Hasil</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($recent as $r): ?>
        <tr>
          <td style="color:var(--text-muted);font-size:12px;white-space:nowrap"><?= date('d/m/Y H:i',strtotime($r['created_at'])) ?></td>
          <td style="white-space:nowrap"><?= $r['gender']?'Laki-laki':'Perempuan' ?></td>
          <td><strong><?= $r['hemoglobin'] ?></strong> <span style="color:var(--text-muted);font-size:11px">g/dL</span></td>
          <td><?= $r['mch'] ?> <span style="color:var(--text-muted);font-size:11px">pg</span></td>
          <td><?= $r['mchc'] ?> <span style="color:var(--text-muted);font-size:11px">g/dL</span></td>
          <td><?= $r['mcv'] ?> <span style="color:var(--text-muted);font-size:11px">fL</span></td>
          <td>
            <span class="badge <?= in_array($r['tingkat_risiko'],['Sangat Rendah','Rendah'])?'badge-success':($r['tingkat_risiko']==='Sedang'?'badge-warning':'badge-danger') ?>">
              <?= $r['tingkat_risiko'] ?>
            </span>
          </td>
          <td>
            <span class="badge <?= $r['hasil']?'badge-danger':'badge-success' ?>">
              <?= $r['hasil']?'Anemia':'Normal' ?>
            </span>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

</div></div>

<script>
const monthlyData = <?= json_encode($monthly) ?>;
const labels = monthlyData.length ? monthlyData.map(d=>d.m) : ['Belum Ada'];
const normalData = monthlyData.length ? monthlyData.map(d=>parseInt(d.total)-parseInt(d.anemia)) : [0];
const anemiaData = monthlyData.length ? monthlyData.map(d=>parseInt(d.anemia)) : [0];

const allValues = [...normalData, ...anemiaData];
const maxValue = Math.max(...allValues, 1);
const yMax = maxValue <= 5 ? maxValue + 1 : Math.ceil(maxValue * 1.25);

const barCanvas = document.getElementById('barChart');
const ctxBar = barCanvas.getContext('2d');

const normalGradient = ctxBar.createLinearGradient(0, 0, 0, 300);
normalGradient.addColorStop(0, 'rgba(34,197,94,1)');
normalGradient.addColorStop(0.55, 'rgba(34,197,94,0.75)');
normalGradient.addColorStop(1, 'rgba(34,197,94,0.28)');

const anemiaGradient = ctxBar.createLinearGradient(0, 0, 0, 300);
anemiaGradient.addColorStop(0, 'rgba(239,68,68,1)');
anemiaGradient.addColorStop(0.55, 'rgba(239,68,68,0.75)');
anemiaGradient.addColorStop(1, 'rgba(239,68,68,0.28)');

new Chart(barCanvas, {
  type:'bar',
  data:{
    labels:labels,
    datasets:[
      {
        label:'Normal',
        data:normalData,
        backgroundColor:normalGradient,
        borderColor:'rgba(34,197,94,1)',
        borderWidth:1,
        borderRadius:12,
        borderSkipped:false,
        categoryPercentage:0.55,
        barPercentage:0.65,
        minBarLength:10
      },
      {
        label:'Anemia',
        data:anemiaData,
        backgroundColor:anemiaGradient,
        borderColor:'rgba(239,68,68,1)',
        borderWidth:1,
        borderRadius:12,
        borderSkipped:false,
        categoryPercentage:0.55,
        barPercentage:0.65,
        minBarLength:10
      }
    ]
  },
  options:{
    responsive:true,
    maintainAspectRatio:false,
    interaction:{mode:'index',intersect:false},
    animation:{duration:1000,easing:'easeOutQuart'},
    plugins:{
      legend:{
        position:'top',
        align:'end',
        labels:{
          color:'#c7c7e8',
          font:{size:12,weight:'600'},
          boxWidth:12,
          boxHeight:12,
          useBorderRadius:true,
          borderRadius:4
        }
      },
      tooltip:{
        backgroundColor:'rgba(18,18,30,0.96)',
        titleColor:'#ffffff',
        bodyColor:'#c7c7e8',
        borderColor:'rgba(255,255,255,0.12)',
        borderWidth:1,
        padding:12,
        cornerRadius:12,
        displayColors:true,
        callbacks:{
          title:function(items){return 'Bulan ' + items[0].label},
          label:function(context){return context.dataset.label + ': ' + context.parsed.y + ' prediksi'}
        }
      }
    },
    scales:{
      x:{
        ticks:{color:'#aaaad0',font:{size:12,weight:'600'}},
        grid:{display:false},
        border:{display:false}
      },
      y:{
        beginAtZero:true,
        suggestedMax:yMax,
        max:yMax,
        ticks:{color:'#8888aa',font:{size:11},precision:0,stepSize:1},
        grid:{color:'rgba(255,255,255,0.06)'},
        border:{display:false}
      }
    }
  }
});

<?php if($total>0): ?>
const donutCanvas = document.getElementById('donutChart');
const ctxDonut = donutCanvas.getContext('2d');

const anemiaDonutGradient = ctxDonut.createLinearGradient(0, 0, 0, 190);
anemiaDonutGradient.addColorStop(0, 'rgba(239,68,68,0.95)');
anemiaDonutGradient.addColorStop(1, 'rgba(239,68,68,0.45)');

const normalDonutGradient = ctxDonut.createLinearGradient(0, 0, 0, 190);
normalDonutGradient.addColorStop(0, 'rgba(34,197,94,0.95)');
normalDonutGradient.addColorStop(1, 'rgba(34,197,94,0.45)');

new Chart(donutCanvas, {
  type:'doughnut',
  data:{
    labels:['Anemia','Normal'],
    datasets:[{
      data:[<?= $anemia ?>,<?= $normal ?>],
      backgroundColor:[anemiaDonutGradient,normalDonutGradient],
      borderColor:['#ef4444','#22c55e'],
      borderWidth:2,
      hoverOffset:8
    }]
  },
  options:{
    responsive:true,
    maintainAspectRatio:false,
    cutout:'68%',
    animation:{duration:900,easing:'easeOutQuart'},
    plugins:{
      legend:{display:false},
      tooltip:{
        backgroundColor:'rgba(18,18,30,0.96)',
        titleColor:'#ffffff',
        bodyColor:'#c7c7e8',
        borderColor:'rgba(255,255,255,0.12)',
        borderWidth:1,
        padding:12,
        cornerRadius:12
      }
    }
  }
});
<?php endif; ?>
</script>
</body>
</html>