<?php
require_once 'config.php';
requireLogin();
$page_title = 'Prediksi Anemia';
$user = getCurrentUser();
include 'includes/sidebar.php';
?>

<style>
.pred-grid{display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start}
.pred-form-card{background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:24px}
.pred-title{font-family:'Space Grotesk',sans-serif;font-size:20px;font-weight:700;margin-bottom:6px}
.pred-desc{font-size:13px;color:var(--text-muted);line-height:1.6;margin-bottom:24px}
.input-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px}
.param-card{background:var(--surface2);border:1.5px solid var(--border);border-radius:14px;padding:16px;transition:border-color 0.3s}
.param-card:focus-within{border-color:var(--primary);background:rgba(108,99,255,0.04)}
.param-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px}
.param-name{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted)}
.param-unit{font-size:10px;color:var(--text-muted);background:var(--surface);border:1px solid var(--border);padding:2px 7px;border-radius:20px}
.param-input{width:100%;background:transparent;border:none;outline:none;color:var(--text);font-family:'Space Grotesk',sans-serif;font-size:24px;font-weight:700;padding:0;-webkit-appearance:none;appearance:none}
.param-input::placeholder{color:rgba(255,255,255,0.15);font-size:20px}
.param-range{font-size:10px;color:var(--text-muted);margin-top:4px;line-height:1.4}
.gender-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px}
.gender-btn input{display:none}
.gender-label{display:flex;align-items:center;gap:10px;padding:14px 16px;background:var(--surface2);border:2px solid var(--border);border-radius:14px;cursor:pointer;transition:all 0.2s;font-size:14px;font-weight:500;-webkit-tap-highlight-color:transparent}
.gender-label:active{opacity:0.8}
.gender-btn input:checked + .gender-label{border-color:var(--primary);background:rgba(108,99,255,0.1);color:var(--primary-light)}
.gender-emoji{font-size:22px}
.btn-predict{width:100%;padding:16px;background:linear-gradient(135deg,#6c63ff,#00d4aa);border:none;border-radius:14px;color:#fff;font-size:16px;font-weight:800;font-family:inherit;cursor:pointer;transition:all 0.3s;-webkit-tap-highlight-color:transparent;touch-action:manipulation}
.btn-predict:active{opacity:0.85}
.btn-predict:disabled{opacity:0.6;cursor:not-allowed}
.spinner{display:none;width:20px;height:20px;border:2px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;animation:spin 0.8s linear infinite;margin:0 auto}
@keyframes spin{to{transform:rotate(360deg)}}
/* Right panel */
.info-panel{display:flex;flex-direction:column;gap:14px}
.result-card{background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:24px;min-height:180px;display:flex;align-items:center;justify-content:center}
.result-waiting{text-align:center;color:var(--text-muted)}
.result-content{width:100%;display:none}
.result-prob-bar{background:var(--surface2);border-radius:8px;height:9px;overflow:hidden;margin-bottom:8px}
.prob-fill{height:100%;border-radius:8px;transition:width 1s ease}
.param-ref{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:18px}
.ref-title{font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px}
.ref-item{display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid rgba(255,255,255,0.04);font-size:13px}
.ref-item:last-child{border-bottom:none}
.ref-name{color:var(--text-muted)}
.ref-val{font-weight:600;color:var(--accent)}
.interp-item{display:flex;align-items:flex-start;gap:8px;padding:9px 11px;background:rgba(239,68,68,0.08);border-radius:9px;font-size:13px;margin-bottom:5px;color:#fca5a5;border-left:3px solid #ef4444}
.interp-item.ok{background:rgba(34,197,94,0.08);color:#86efac;border-color:#22c55e}

@media(max-width:900px){
  .pred-grid{grid-template-columns:1fr}
}
@media(max-width:600px){
  .input-grid{grid-template-columns:1fr}
  .param-input{font-size:22px}
  .param-ref.hide-mobile{display:none}
}
</style>

<div class="pred-grid">
  <!-- FORM -->
  <div class="pred-form-card">
    <div class="pred-title">🔬 Input Data Pemeriksaan Darah</div>
    <div class="pred-desc">Masukkan hasil pemeriksaan darah. Sistem menganalisis dengan algoritma KNN (K=5) yang dilatih dari 1.421 data pasien, akurasi 96.14%.</div>

    <form id="predForm">
      <div class="form-label">Jenis Kelamin</div>
      <div class="gender-grid">
        <div class="gender-btn">
          <input type="radio" name="gender" id="g0" value="0" checked>
          <label for="g0" class="gender-label"><span class="gender-emoji">👩</span><div><div style="font-weight:700">Perempuan</div><div style="font-size:11px;opacity:0.7">Female</div></div></label>
        </div>
        <div class="gender-btn">
          <input type="radio" name="gender" id="g1" value="1">
          <label for="g1" class="gender-label"><span class="gender-emoji">👨</span><div><div style="font-weight:700">Laki-laki</div><div style="font-size:11px;opacity:0.7">Male</div></div></label>
        </div>
      </div>

      <div class="input-grid">
        <div class="param-card">
          <div class="param-top">
            <div class="param-name"><i class="bi bi-droplet-fill" style="color:#ef4444"></i> Hemoglobin</div>
            <div class="param-unit">g/dL</div>
          </div>
          <input type="number" step="0.1" min="1" max="25" name="hemoglobin" id="inp_hgb" class="param-input" placeholder="0.0" inputmode="decimal" required>
          <div class="param-range">Pria: 13.5–17.5 | Wanita: 12–15.5</div>
        </div>
        <div class="param-card">
          <div class="param-top">
            <div class="param-name"><i class="bi bi-circle-half" style="color:#3b82f6"></i> MCH</div>
            <div class="param-unit">pg</div>
          </div>
          <input type="number" step="0.1" min="10" max="50" name="mch" id="inp_mch" class="param-input" placeholder="0.0" inputmode="decimal" required>
          <div class="param-range">Normal: 27 – 33 pg</div>
        </div>
        <div class="param-card">
          <div class="param-top">
            <div class="param-name"><i class="bi bi-activity" style="color:#a855f7"></i> MCHC</div>
            <div class="param-unit">g/dL</div>
          </div>
          <input type="number" step="0.1" min="20" max="45" name="mchc" id="inp_mchc" class="param-input" placeholder="0.0" inputmode="decimal" required>
          <div class="param-range">Normal: 32 – 36 g/dL</div>
        </div>
        <div class="param-card">
          <div class="param-top">
            <div class="param-name"><i class="bi bi-rulers" style="color:#eab308"></i> MCV</div>
            <div class="param-unit">fL</div>
          </div>
          <input type="number" step="0.1" min="50" max="130" name="mcv" id="inp_mcv" class="param-input" placeholder="0.0" inputmode="decimal" required>
          <div class="param-range">Normal: 80 – 100 fL</div>
        </div>
      </div>

      <div id="formError" class="alert alert-error" style="display:none"><i class="bi bi-x-circle-fill"></i><span></span></div>

      <button type="submit" class="btn-predict" id="btnPredict">
        <span id="btnText">🔍 Prediksi</span>
        <div class="spinner" id="spinner"></div>
      </button>
    </form>

    <!-- Result (mobile: shown below form) -->
    <div id="resultCardMobile" style="display:none;margin-top:20px">
      <div id="resultContentMobile"></div>
    </div>
  </div>

  <!-- RIGHT PANEL (desktop only) -->
  <div class="info-panel">
    <div class="result-card" id="resultCard">
      <div class="result-waiting" id="resultWaiting">
        <span style="font-size:44px;display:block;margin-bottom:12px;opacity:0.35">🩺</span>
        <div style="font-family:'Space Grotesk',sans-serif;font-size:16px;font-weight:600;margin-bottom:5px">Hasil Prediksi</div>
        <div style="font-size:13px">Isi form dan klik prediksi</div>
      </div>
      <div class="result-content" id="resultContent"></div>
    </div>
    <div class="param-ref">
      <div class="ref-title"><i class="bi bi-info-circle-fill" style="color:var(--accent)"></i> Nilai Referensi Normal</div>
      <div class="ref-item"><div class="ref-name">Hemoglobin (Pria)</div><div class="ref-val">13.5 – 17.5 g/dL</div></div>
      <div class="ref-item"><div class="ref-name">Hemoglobin (Wanita)</div><div class="ref-val">12.0 – 15.5 g/dL</div></div>
      <div class="ref-item"><div class="ref-name">MCH</div><div class="ref-val">27 – 33 pg</div></div>
      <div class="ref-item"><div class="ref-name">MCHC</div><div class="ref-val">32 – 36 g/dL</div></div>
      <div class="ref-item"><div class="ref-name">MCV</div><div class="ref-val">80 – 100 fL</div></div>
    </div>
    <div class="param-ref hide-mobile" style="background:linear-gradient(135deg,rgba(108,99,255,0.08),rgba(0,212,170,0.05));border-color:rgba(108,99,255,0.2)">
      <div class="ref-title" style="color:var(--primary-light)"><i class="bi bi-cpu-fill"></i> Tentang Model KNN</div>
      <div style="font-size:13px;color:var(--text-muted);line-height:1.7">
        Dilatih dengan <strong style="color:var(--text)">1.421 data</strong> pasien, K=5, StandardScaler. Akurasi <strong style="color:var(--accent)">96.14%</strong>.
      </div>
    </div>
  </div>
</div>

<script>
const isMobile = window.innerWidth <= 900;

document.getElementById('predForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const btn = document.getElementById('btnPredict');
  const spinner = document.getElementById('spinner');
  const btnText = document.getElementById('btnText');
  const errDiv = document.getElementById('formError');

  btn.disabled=true; btnText.style.display='none'; spinner.style.display='block'; errDiv.style.display='none';

  const data={
    gender:document.querySelector('input[name="gender"]:checked').value,
    hemoglobin:document.getElementById('inp_hgb').value,
    mch:document.getElementById('inp_mch').value,
    mchc:document.getElementById('inp_mchc').value,
    mcv:document.getElementById('inp_mcv').value
  };

  try {
    const resp = await fetch('api_predict.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)});
    const result = await resp.json();
    if(result.error){errDiv.querySelector('span').textContent=result.error;errDiv.style.display='flex';}
    else showResult(result);
  } catch(err){
    errDiv.querySelector('span').textContent='Gagal menghubungi server prediksi. Pastikan Python API berjalan.';
    errDiv.style.display='flex';
  } finally {
    btn.disabled=false; btnText.style.display=''; spinner.style.display='none';
  }
});

function buildResultHTML(r){
  const isAnemia=r.prediction===1;
  const color=isAnemia?'#ef4444':'#22c55e';
  const bgColor=isAnemia?'rgba(239,68,68,0.1)':'rgba(34,197,94,0.1)';
  const icon=isAnemia?'⚠️':'✅';
  let interps='';
  if(r.interpretations&&r.interpretations.length>0)
    interps=r.interpretations.map(i=>`<div class="interp-item"><i class="bi bi-exclamation-circle-fill"></i>${i}</div>`).join('');
  else interps='<div class="interp-item ok"><i class="bi bi-check-circle-fill"></i>Semua parameter dalam batas normal</div>';
  return `
    <div style="text-align:center;margin-bottom:18px">
      <div style="font-size:50px;margin-bottom:8px">${icon}</div>
      <div style="display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:30px;font-size:17px;font-weight:800;font-family:'Space Grotesk',sans-serif;background:${bgColor};color:${color};border:1.5px solid ${color}">${r.result_label}</div>
      <div style="font-size:13px;color:var(--text-muted);margin-top:8px">Tingkat Risiko: <strong style="color:${r.risk_color}">${r.risk_level}</strong></div>
    </div>
    <div style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px"><span>Prob. Anemia</span><span style="font-weight:700;color:#ef4444">${r.probability_anemia}%</span></div>
      <div class="result-prob-bar"><div class="prob-fill" style="width:${r.probability_anemia}%;background:linear-gradient(90deg,#f97316,#ef4444)"></div></div>
      <div style="display:flex;justify-content:space-between;font-size:12px;margin:7px 0 5px"><span>Prob. Normal</span><span style="font-weight:700;color:#22c55e">${r.probability_normal}%</span></div>
      <div class="result-prob-bar"><div class="prob-fill" style="width:${r.probability_normal}%;background:linear-gradient(90deg,#16a34a,#22c55e)"></div></div>
    </div>
    ${interps}
    <div style="display:flex;gap:8px;margin-top:14px">
      <button onclick="location.href='riwayat.php'" class="btn btn-outline" style="flex:1;justify-content:center"><i class="bi bi-clock-history"></i> Riwayat</button>
      <button onclick="location.href='prediksi.php'" class="btn btn-primary" style="flex:1;justify-content:center"><i class="bi bi-plus"></i> Baru</button>
    </div>`;
}

function showResult(r){
  const html=buildResultHTML(r);
  if(window.innerWidth<=900){
    // Mobile: show below form
    document.getElementById('resultCardMobile').style.display='block';
    document.getElementById('resultCardMobile').innerHTML='<div style="background:var(--surface2);border:1px solid var(--border);border-radius:16px;padding:20px">'+html+'</div>';
    document.getElementById('resultCardMobile').scrollIntoView({behavior:'smooth',block:'start'});
  } else {
    document.getElementById('resultWaiting').style.display='none';
    document.getElementById('resultContent').innerHTML=html;
    document.getElementById('resultContent').style.display='block';
    document.getElementById('resultCard').style.alignItems='flex-start';
  }
}
</script>

</div></div>
</body></html>
