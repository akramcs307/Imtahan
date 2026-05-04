<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>İmtahan Nəticəsi</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --bg: #080b14; --surface: #0d1424; --surface2: #111d30;
    --border: #1a2d4a; --accent: #4f8ef7; --accent2: #00d4ff;
    --success: #10b981; --danger: #ef4444;
    --text: #f1f5f9; --muted: #64748b;
  }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg); color: var(--text);
    min-height: 100vh; display: flex; flex-direction: column;
    align-items: center; justify-content: center; padding: 20px;
    position: relative;
  }
  body::before {
    content: ''; position: fixed; inset: 0;
    background:
      radial-gradient(ellipse 60% 50% at 10% 10%, rgba(79,142,247,0.12) 0%, transparent 55%),
      radial-gradient(ellipse 50% 40% at 90% 90%, rgba(0,212,255,0.1) 0%, transparent 55%),
      radial-gradient(ellipse 40% 60% at 50% 50%, rgba(79,142,247,0.05) 0%, transparent 70%);
    pointer-events: none; z-index: 0;
    animation: fonHereket 10s ease-in-out infinite alternate;
  }
  @keyframes fonHereket {
    0%   { opacity: 0.6; transform: scale(1); }
    100% { opacity: 1;   transform: scale(1.05); }
  }
  .uzen-reqemler {
    position: fixed; inset: 0; pointer-events: none; overflow: hidden; z-index: 0;
  }
  .uzen-reqemler span {
    position: absolute; font-family: 'Unbounded', sans-serif;
    animation: asagidusur linear infinite; user-select: none;
  }
  @keyframes asagidusur {
    0%   { transform: translateY(-100px); opacity: 0; }
    10%  { opacity: 1; } 90% { opacity: 1; }
    100% { transform: translateY(110vh); opacity: 0; }
  }
  .container { position: relative; z-index: 1; width: 100%; max-width: 480px; }
  .logo-area { text-align: center; margin-bottom: 36px; }
  .logo-icon {
    width: 64px; height: 64px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 18px; display: inline-flex; align-items: center;
    justify-content: center; font-size: 28px; margin-bottom: 16px;
    box-shadow: 0 0 40px rgba(59,130,246,0.3);
    animation: logoPuls 3s ease-in-out infinite;
  }
  @keyframes logoPuls {
    0%, 100% { box-shadow: 0 0 40px rgba(59,130,246,0.3); }
    50%       { box-shadow: 0 0 60px rgba(59,130,246,0.5); }
  }
  h1 { font-family: 'Unbounded', sans-serif; font-size: 1.5rem; font-weight: 700; }
  h1 span {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
  }
  .subtitle { color: var(--muted); font-size: 0.88rem; margin-top: 6px; }
  .card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 20px; padding: 32px;
  }
  label { display: block; font-size: 0.78rem; color: var(--muted);
    text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; }
  .input-wrap { position: relative; margin-bottom: 20px; }
  .input-wrap .icon { position: absolute; left: 14px; top: 50%;
    transform: translateY(-50%); font-size: 18px; pointer-events: none; }
  input[type="tel"] {
    width: 100%; background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: 12px; padding: 14px 14px 14px 44px; color: var(--text);
    font-family: 'DM Sans', sans-serif; font-size: 1rem; outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  input[type="tel"]:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
  input[type="tel"]::placeholder { color: var(--muted); }
  .hint { font-size: 0.78rem; color: var(--muted); margin-top: 6px; }
  .btn {
    width: 100%; padding: 15px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border: none; border-radius: 12px; color: #fff;
    font-family: 'Unbounded', sans-serif; font-size: 0.88rem; font-weight: 700;
    cursor: pointer; transition: opacity 0.2s, transform 0.15s;
  }
  .btn:hover { opacity: 0.9; transform: translateY(-1px); }
  .btn.loading .btn-text { display: none; }
  .btn .spinner { display: none; width: 18px; height: 18px;
    border: 2px solid rgba(255,255,255,0.3); border-top-color: #fff;
    border-radius: 50%; animation: spin 0.6s linear infinite; margin: 0 auto; }
  .btn.loading .spinner { display: block; }
  @keyframes spin { to { transform: rotate(360deg); } }
  #result { margin-top: 24px; }
  .result-card {
    border-radius: 16px; padding: 28px; text-align: center; animation: fadeUp 0.4s ease;
  }
  @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
  .result-card.kecdi { background: rgba(16,185,129,0.1); border: 1.5px solid rgba(16,185,129,0.4); }
  .result-card.kecmedi { background: rgba(239,68,68,0.1); border: 1.5px solid rgba(239,68,68,0.35); }
  .result-card.error { background: rgba(239,68,68,0.08); border: 1.5px solid rgba(239,68,68,0.3); }
  .result-status-icon { font-size: 48px; margin-bottom: 12px; display: block; }
  .result-name { font-family: 'Unbounded', sans-serif; font-size: 1rem; font-weight: 700; margin-bottom: 4px; }
  .result-phone { font-size: 0.82rem; color: var(--muted); margin-bottom: 20px; }
  .bal-display {
    display: inline-flex; align-items: baseline; gap: 4px;
    padding: 12px 28px; border-radius: 50px; margin-bottom: 20px;
  }
  .kecdi .bal-display { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3); }
  .kecmedi .bal-display { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3); }
  .bal-sayi { font-family: 'Unbounded', sans-serif; font-size: 2.4rem; font-weight: 900; line-height: 1; }
  .kecdi .bal-sayi { color: var(--success); }
  .kecmedi .bal-sayi { color: var(--danger); }
  .bal-label { font-size: 0.85rem; color: var(--muted); }
  .fenn-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
  .fenn-card {
    background: var(--surface2); border: 1px solid var(--border);
    border-radius: 12px; padding: 14px; text-align: left;
  }
  .fenn-adi { font-family: 'Unbounded', sans-serif; font-size: 0.65rem; font-weight: 700;
    color: var(--accent); margin-bottom: 10px; text-transform: uppercase; }
  .fenn-satir { font-size: 0.82rem; margin-bottom: 5px; line-height: 1.4; }
  .fenn-satir .duz { color: var(--success); font-weight: 600; }
  .fenn-satir .sehv { color: var(--danger); font-weight: 600; }
  .fenn-bal { font-family: 'Unbounded', sans-serif; font-size: 1.1rem; font-weight: 900;
    color: var(--accent); margin-top: 8px; border-top: 1px solid var(--border); padding-top: 8px; }
  .status-badge {
    display: inline-block; padding: 10px 24px; border-radius: 50px;
    font-family: 'Unbounded', sans-serif; font-size: 0.78rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.05em;
  }
  .kecdi .status-badge { background: var(--success); color: #fff; box-shadow: 0 4px 15px rgba(16,185,129,0.35); }
  .kecmedi .status-badge { background: var(--danger); color: #fff; box-shadow: 0 4px 15px rgba(239,68,68,0.3); }
  .error-msg { color: var(--danger); font-size: 0.9rem; font-weight: 500; }
  /* Kart kölgəsi və hover */
  .card {
    box-shadow: 0 8px 40px rgba(0,0,0,0.3);
    transition: box-shadow 0.3s;
  }
  .card:hover {
    box-shadow: 0 12px 50px rgba(59,130,246,0.15);
  }

  /* Input focus animasiyası */
  input[type="tel"] {
    transition: border-color 0.3s, box-shadow 0.3s, transform 0.2s;
  }
  input[type="tel"]:focus {
    transform: scale(1.01);
  }

  /* Düymə parlama effekti */
  .btn {
    position: relative;
    overflow: hidden;
  }
  .btn::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
    opacity: 0;
    transition: opacity 0.3s;
  }
  .btn:hover::after { opacity: 1; }

  /* Nəticə kartı kölgəsi */
  .result-card.kecdi {
    box-shadow: 0 8px 30px rgba(16,185,129,0.2);
  }
  .result-card.kecmedi {
    box-shadow: 0 8px 30px rgba(239,68,68,0.15);
  }

  /* Fənn kartları hover */
  .fenn-card {
    transition: transform 0.2s, border-color 0.2s;
  }
  .fenn-card:hover {
    transform: translateY(-2px);
    border-color: var(--accent);
  }

  /* Başlıq animasiyası */
  .logo-area h1 {
    animation: basligGel 0.8s ease both;
  }
  .logo-area p {
    animation: basligGel 0.8s ease 0.2s both;
  }
  @keyframes basligGel {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Kart gəliş animasiyası */
  .card {
    animation: kartGel 0.6s ease both;
  }
  @keyframes kartGel {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Grid xətt fonu */
  body::after {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(rgba(59,130,246,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(59,130,246,0.03) 1px, transparent 1px);
    background-size: 40px 40px;
    z-index: 0;
    pointer-events: none;
  }

  /* Bal rəqəmi animasiyası */
  .bal-sayi {
    animation: balGel 0.5s ease both;
  }
  @keyframes balGel {
    from { opacity: 0; transform: scale(0.5); }
    to   { opacity: 1; transform: scale(1); }
  }

  /* Status badge parlama */
  .status-badge {
    animation: parla 2s ease-in-out infinite alternate;
  }
  @keyframes parla {
    from { box-shadow: 0 4px 15px rgba(16,185,129,0.3); }
    to   { box-shadow: 0 4px 25px rgba(16,185,129,0.6); }
  }
  .kecmedi .status-badge {
    animation: parlaDanger 2s ease-in-out infinite alternate;
  }
  @keyframes parlaDanger {
    from { box-shadow: 0 4px 15px rgba(239,68,68,0.3); }
    to   { box-shadow: 0 4px 25px rgba(239,68,68,0.6); }
  }
</style>
</head>
<body>
<div class="uzen-reqemler" id="uzenReqemler"></div>

<div class="container">
  <div class="logo-area">
    <div style="
      width:150px;height:150px;
      border-radius:50%;
      overflow:hidden;
      margin:0 auto 14px;
      box-shadow:0 0 25px rgba(59,130,246,0.4), 0 0 50px rgba(59,130,246,0.15);
      animation:logoPuls 3s ease-in-out infinite;
      mix-blend-mode:normal;
      background:#fff;
      display:flex;align-items:center;justify-content:center;
    ">
      <img src="/imtahan/logo.png" alt="Logo"
        style="width:145px;height:145px;object-fit:cover;border-radius:50%;">
    </div>
    <h1 style="font-size:1.3rem;line-height:1.4;margin-bottom:6px;">Türk Dünyası Atatürk Liseyi</h1>
    <p style="font-family:'Unbounded',sans-serif;font-size:1rem;color:var(--muted);font-weight:600;letter-spacing:0.1em;margin-bottom:12px;">Müəllimlərin İşə Qəbulu Müsabiqəsinin</p>
    <p style="font-family:'Unbounded',sans-serif;font-size:0.68rem;color:var(--accent);font-weight:800;letter-spacing:0.04em;margin-bottom:10px;">Test Mərhələsinin Nəticələri</p>
    <p class="subtitle">Mobil nömrənizi daxil edərək nəticənizi öyrənin</p>
    <p class="subtitle">İmtahan tarixi 23.05.2026</p>
  </div>
  <div class="card">
    <label>Mobil Nömrə</label>
    <div class="input-wrap">
      <span class="icon">📱</span>
      <input type="tel" id="mobil" placeholder="0501234567" maxlength="13">
    </div>
     <div class="hint" style="line-height:2;">
  Nömrəni yalnız rəqəmlərlə daxil edin<br>
  <span style="color:var(--success)">&#10003; Düzgün:</span> 0501234567<br>
  <span style="color:var(--danger)">&#10007; Yanlış:</span> +994501234567<br>
  <span style="color:var(--danger)">&#10007; Yanlış:</span> 050-123-45-67
    </div>    <br>
    <button class="btn" id="sorguBtn" onclick="sorgu()">
      <span class="btn-text">NƏTİCƏYƏ BAX</span>
      <div class="spinner"></div>
    </button>
    <div id="result"></div>
  </div>
</div>

<script>
document.getElementById('mobil').addEventListener('keydown', function(e) {
  if (e.key === 'Enter') sorgu();
});

async function sorgu() {
  const mobil = document.getElementById('mobil').value.replace(/[^0-9]/g, '');
  const result = document.getElementById('result');
  const btn = document.getElementById('sorguBtn');

  if (mobil.length < 9) {
    result.innerHTML = `<div class="result-card error"><p class="error-msg">⚠️ Düzgün nömrə daxil edin</p></div>`;
    return;
  }

  btn.classList.add('loading'); btn.disabled = true; result.innerHTML = '';

  try {
    const res = await fetch('/imtahan/api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ mobil })
    });
    const data = await res.json();

    if (data.error) {
      result.innerHTML = `<div class="result-card error"><p class="error-msg">❌ ${data.error}</p></div>`;
    } else {
      const kecdi = data.status === 1;
      const cls   = kecdi ? 'kecdi' : 'kecmedi';
      const icon  = kecdi ? '🎉' : '📝';
      const badge = kecdi ? '2-ci mərhələyə KEÇDİNİZ' : 'KEÇMƏDİNİZ';

      const ixtisasBos  = Math.max(0, 40 - data.ixtisas_duz - data.ixtisas_sehv);
      const metodikaBos = Math.max(0, 20 - data.metodika_duz - data.metodika_sehv);

      result.innerHTML = `
        <div class="result-card ${cls}">
          <span class="result-status-icon">${icon}</span>
          <p class="result-name">${esc(data.ad_soyad)}</p>
          <p class="result-phone">${esc(data.mobil)}</p>
          <div class="bal-display">
            <span class="bal-sayi">${parseFloat(data.bal).toFixed(1)}</span>
            <span class="bal-label">/ 100</span>
          </div>
          <div class="fenn-grid">
            <div class="fenn-card">
              <div class="fenn-adi">📚 İxtisas Fənni </div>
              <div class="fenn-satir"><span class="duz">✅ ${data.ixtisas_duz} düzünüz var</span></div>
              <div class="fenn-satir"><span class="sehv">❌ ${data.ixtisas_sehv} səhviniz var</span></div>
              <div class="fenn-satir" style="color:var(--muted)">⬜ ${ixtisasBos} boş</div>
              <div class="fenn-bal">${parseFloat(data.ixtisas_bal).toFixed(1)} bal</div>
            </div>
            <div class="fenn-card">
              <div class="fenn-adi">📖 Metodika </div>
              <div class="fenn-satir"><span class="duz">✅ ${data.metodika_duz} düzünüz var</span></div>
              <div class="fenn-satir"><span class="sehv">❌ ${data.metodika_sehv} səhviniz var</span></div>
              <div class="fenn-satir" style="color:var(--muted)">⬜ ${metodikaBos} boş</div>
              <div class="fenn-bal">${parseFloat(data.metodika_bal).toFixed(1)} bal</div>
            </div>
          </div>
          <span class="status-badge">${badge}</span>
        </div>`;
    }
  } catch(e) {
    result.innerHTML = `<div class="result-card error"><p class="error-msg">❌ Server xətası. Yenidən cəhd edin.</p></div>`;
  } finally {
    btn.classList.remove('loading'); btn.disabled = false;
  }
}

function esc(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

const konteyner = document.getElementById('uzenReqemler');
const simvollar = '01234567890ABCDF✓✗';
function yeniSimvol() {
  const el = document.createElement('span');
  el.textContent = simvollar[Math.floor(Math.random() * simvollar.length)];
  el.style.left = Math.random() * 100 + 'vw';
  el.style.top = '-60px';
  const muddet = 8 + Math.random() * 12;
  el.style.animationDuration = muddet + 's';
  el.style.fontSize = (0.7 + Math.random() * 1.2) + 'rem';
  el.style.color = `rgba(${Math.random() > 0.5 ? '59,130,246' : '6,182,212'},${0.05 + Math.random() * 0.08})`;
  konteyner.appendChild(el);
  setTimeout(() => el.remove(), muddet * 1000);
}
setInterval(yeniSimvol, 300);
</script>
</body>
</html>