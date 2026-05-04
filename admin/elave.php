<?php
require_once '../config.php';
adminYoxla();

$db = getDB();
$xeta = '';
$ugur = '';
$netice = [
    'id' => '', 'ad_soyad' => '', 'mobil' => '',
    'ixtisas_duz' => '', 'ixtisas_sehv' => '', 'ixtisas_bal' => '',
    'metodika_duz' => '', 'metodika_sehv' => '', 'metodika_bal' => '',
    'bal' => '', 'status' => 0
];

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $db->prepare("SELECT * FROM neticeler WHERE id = ?");
    $stmt->execute([$id]);
    $netice = $stmt->fetch();
    if (!$netice) { header('Location: /imtahan/admin/index.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad      = trim($_POST['ad_soyad'] ?? '');
    $mobil         = telefonNormallashdir(trim($_POST['mobil'] ?? ''));
    $ixtisas_duz   = intval($_POST['ixtisas_duz'] ?? 0);
    $ixtisas_sehv  = intval($_POST['ixtisas_sehv'] ?? 0);
    $ixtisas_bal   = floatval($_POST['ixtisas_bal'] ?? 0);
    $metodika_duz  = intval($_POST['metodika_duz'] ?? 0);
    $metodika_sehv = intval($_POST['metodika_sehv'] ?? 0);
    $metodika_bal  = floatval($_POST['metodika_bal'] ?? 0);
    $bal           = floatval($_POST['bal'] ?? 0);
    $status        = intval($_POST['status'] ?? 0);
    $edit_id       = intval($_POST['edit_id'] ?? 0);

    if (!$ad_soyad || !$mobil) {
        $xeta = 'Ad soyad və mobil nömrə mütləqdir';
    } else {
        try {
            if ($edit_id) {
                $stmt = $db->prepare("UPDATE neticeler SET ad_soyad=?, mobil=?, 
                    ixtisas_duz=?, ixtisas_sehv=?, ixtisas_bal=?,
                    metodika_duz=?, metodika_sehv=?, metodika_bal=?,
                    bal=?, status=? WHERE id=?");
                $stmt->execute([$ad_soyad, $mobil,
                    $ixtisas_duz, $ixtisas_sehv, $ixtisas_bal,
                    $metodika_duz, $metodika_sehv, $metodika_bal,
                    $bal, $status, $edit_id]);
                $ugur = 'Nəticə uğurla yeniləndi!';
            } else {
                $stmt = $db->prepare("INSERT INTO neticeler 
                    (ad_soyad, mobil, ixtisas_duz, ixtisas_sehv, ixtisas_bal,
                     metodika_duz, metodika_sehv, metodika_bal, bal, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$ad_soyad, $mobil,
                    $ixtisas_duz, $ixtisas_sehv, $ixtisas_bal,
                    $metodika_duz, $metodika_sehv, $metodika_bal,
                    $bal, $status]);
                $ugur = 'Nəticə uğurla əlavə edildi!';
                $netice = [
                    'id' => '', 'ad_soyad' => '', 'mobil' => '',
                    'ixtisas_duz' => '', 'ixtisas_sehv' => '', 'ixtisas_bal' => '',
                    'metodika_duz' => '', 'metodika_sehv' => '', 'metodika_bal' => '',
                    'bal' => '', 'status' => 0
                ];
            }
        } catch (PDOException $e) {
            $xeta = 'Bu mobil nömrə artıq mövcuddur!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $id ? 'Düzəliş' : 'Yeni Nəticə' ?> — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --bg: #0a0e1a; --surface: #111827; --surface2: #1a2235;
    --border: #1e2d47; --accent: #3b82f6; --accent2: #06b6d4;
    --success: #10b981; --danger: #ef4444;
    --text: #f1f5f9; --muted: #64748b;
  }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg); color: var(--text); min-height: 100vh;
    position: relative;
  }
  body::before {
    content: ''; position: fixed; inset: 0;
    background:
      radial-gradient(ellipse 80% 50% at 20% 20%, rgba(59,130,246,0.08) 0%, transparent 60%),
      radial-gradient(ellipse 60% 40% at 80% 80%, rgba(6,182,212,0.06) 0%, transparent 60%);
    pointer-events: none; z-index: 0;
    animation: fonHereket 8s ease-in-out infinite alternate;
  }
  @keyframes fonHereket {
    0% { opacity: 0.6; transform: scale(1); }
    100% { opacity: 1; transform: scale(1.05); }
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
  nav {
    background: var(--surface); border-bottom: 1px solid var(--border);
    padding: 0 28px; display: flex; align-items: center;
    justify-content: space-between; height: 62px; position: relative; z-index: 100;
    box-shadow: 0 1px 30px rgba(59,130,246,0.08);
  }
  .nav-logo { font-family: 'Unbounded', sans-serif; font-size: 0.95rem; font-weight: 700; }
  .nav-logo span {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
  }
  .nav-btn {
    padding: 7px 16px; background: var(--surface2); border: 1px solid var(--border);
    border-radius: 8px; color: var(--text); text-decoration: none;
    font-size: 0.82rem; transition: border-color 0.2s;
  }
  .nav-btn:hover { border-color: var(--accent); }
  .main { padding: 28px; max-width: 680px; margin: 0 auto; position: relative; z-index: 1; }
  h2 { font-family: 'Unbounded', sans-serif; font-size: 1.2rem; font-weight: 700; margin-bottom: 24px; }
  .card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 28px; margin-bottom: 16px; }
  .card-title {
    font-family: 'Unbounded', sans-serif; font-size: 0.85rem; font-weight: 700;
    margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);
    color: var(--accent);
  }
  .group { margin-bottom: 18px; }
  label { display: block; font-size: 0.78rem; color: var(--muted);
    text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; font-weight: 500; }
  input[type="text"], input[type="tel"], input[type="number"] {
    width: 100%; background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: 10px; padding: 12px 14px; color: var(--text);
    font-family: 'DM Sans', sans-serif; font-size: 0.95rem; outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
  input::placeholder { color: var(--muted); }
  .hint { font-size: 0.78rem; color: var(--muted); margin-top: 6px; }
  .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .grid3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }

  /* Status seçimi */
  .status-secim { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 8px; }
  .status-btn {
    padding: 16px; border-radius: 12px; border: 2px solid var(--border);
    background: var(--surface2); cursor: pointer; text-align: center;
    transition: all 0.2s; user-select: none;
  }
  .status-btn:hover { border-color: var(--accent); }
  .status-btn.selected-kecdi {
    border-color: var(--success); background: rgba(16,185,129,0.1);
  }
  .status-btn.selected-kecmedi {
    border-color: var(--danger); background: rgba(239,68,68,0.1);
  }
  .status-btn .s-icon { font-size: 28px; margin-bottom: 6px; display: block; }
  .status-btn .s-label { font-family: 'Unbounded', sans-serif; font-size: 0.75rem; font-weight: 700; }
  .kecdi-label { color: var(--success); }
  .kecmedi-label { color: var(--danger); }

  .btns { display: flex; gap: 12px; margin-top: 8px; }
  .btn {
    flex: 1; padding: 14px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border: none; border-radius: 10px; color: #fff;
    font-family: 'Unbounded', sans-serif; font-size: 0.85rem; font-weight: 700;
    cursor: pointer; transition: opacity 0.2s;
  }
  .btn:hover { opacity: 0.88; }
  .btn.secondary {
    background: var(--surface2); border: 1px solid var(--border);
    color: var(--text); text-decoration: none;
    display: flex; align-items: center; justify-content: center;
  }
  .alert { border-radius: 10px; padding: 14px 16px; font-size: 0.88rem; margin-bottom: 20px; font-weight: 500; }
  .alert.error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.35); color: var(--danger); }
  .alert.success { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.35); color: var(--success); }

  .yekun-bal {
    background: var(--surface2); border: 1px solid var(--border);
    border-radius: 12px; padding: 16px; text-align: center; margin-top: 8px;
  }
  .yekun-sayi { font-family: 'Unbounded', sans-serif; font-size: 2rem; font-weight: 900; color: var(--accent); }
  .yekun-label { font-size: 0.78rem; color: var(--muted); margin-top: 4px; }
</style>
</head>
<body>
<div class="uzen-reqemler" id="uzenReqemler"></div>
<nav>
  <div class="nav-logo">İmtahan <span>Admin</span></div>
  <a href="/imtahan/admin/index.php" class="nav-btn">← Geri qayıt</a>
</nav>

<div class="main">
  <h2><?= $id ? '✏️ Nəticəni Düzəlt' : '➕ Yeni Nəticə Əlavə Et' ?></h2>

  <?php if ($xeta): ?>
    <div class="alert error">⚠️ <?= htmlspecialchars($xeta) ?></div>
  <?php endif; ?>
  <?php if ($ugur): ?>
    <div class="alert success">✅ <?= htmlspecialchars($ugur) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="hidden" name="edit_id" value="<?= intval($netice['id']) ?>">
    <input type="hidden" name="status" id="statusInput" value="<?= intval($netice['status']) ?>">

    <!-- Şəxsi məlumatlar -->
    <div class="card">
      <div class="card-title">👤 Şəxsi Məlumatlar</div>
      <div class="group">
        <label>Ad Soyad</label>
        <input type="text" name="ad_soyad" placeholder="Məs: Aytən Məmmədova"
               value="<?= htmlspecialchars($netice['ad_soyad']) ?>" required>
      </div>
      <div class="group">
        <label>Mobil Nömrə</label>
        <input type="tel" name="mobil" placeholder="0501234567"
               value="<?= htmlspecialchars($netice['mobil']) ?>" required>
        <p class="hint">Rəqəm kimi yazın (məs: 0501234567)</p>
      </div>
    </div>

    <!-- İxtisas fənni -->
    <div class="card">
      <div class="card-title">📚 İxtisas Fənni (40 sual)</div>
      <div class="group">
        <div class="grid3">
          <div>
            <label style="color:var(--success)">✅ Düz Cavab</label>
            <input type="number" name="ixtisas_duz" id="ixtisas_duz"
                   placeholder="0" min="0" max="40" step="1"
                   value="<?= htmlspecialchars($netice['ixtisas_duz']) ?>"
                   oninput="hesabla()">
          </div>
          <div>
            <label style="color:var(--danger)">❌ Səhv Cavab</label>
            <input type="number" name="ixtisas_sehv" id="ixtisas_sehv"
                   placeholder="0" min="0" max="40" step="1"
                   value="<?= htmlspecialchars($netice['ixtisas_sehv']) ?>"
                   oninput="hesabla()">
          </div>
          <div>
            <label>💯 Bal (əl ilə)</label>
            <input type="number" name="ixtisas_bal" id="ixtisas_bal"
                   placeholder="0" min="0" max="100" step="0.5"
                   value="<?= htmlspecialchars($netice['ixtisas_bal']) ?>"
                   oninput="yekunHesabla()">
          </div>
        </div>
        <p class="hint">Düz/Səhv məlumat üçün — Bal isə əl ilə yazılır</p>
      </div>
    </div>

    <!-- Metodika fənni -->
    <div class="card">
      <div class="card-title">📖 Metodika Fənni (20 sual)</div>
      <div class="group">
        <div class="grid3">
          <div>
            <label style="color:var(--success)">✅ Düz Cavab</label>
            <input type="number" name="metodika_duz" id="metodika_duz"
                   placeholder="0" min="0" max="20" step="1"
                   value="<?= htmlspecialchars($netice['metodika_duz']) ?>"
                   oninput="hesabla()">
          </div>
          <div>
            <label style="color:var(--danger)">❌ Səhv Cavab</label>
            <input type="number" name="metodika_sehv" id="metodika_sehv"
                   placeholder="0" min="0" max="20" step="1"
                   value="<?= htmlspecialchars($netice['metodika_sehv']) ?>"
                   oninput="hesabla()">
          </div>
          <div>
            <label>💯 Bal (əl ilə)</label>
            <input type="number" name="metodika_bal" id="metodika_bal"
                   placeholder="0" min="0" max="100" step="0.5"
                   value="<?= htmlspecialchars($netice['metodika_bal']) ?>"
                   oninput="yekunHesabla()">
          </div>
        </div>
        <p class="hint">Düz/Səhv məlumat üçün — Bal isə əl ilə yazılır</p>
      </div>
    </div>

    <!-- Yekun bal -->
    <div class="card">
      <div class="card-title">🏆 Yekun Bal</div>
      <div class="group">
        <label>Ümumi Bal (əl ilə yazın)</label>
        <input type="number" name="bal" id="yekunBal"
               placeholder="0" min="0" max="100" step="0.5"
               value="<?= htmlspecialchars($netice['bal']) ?>" required>
        <p class="hint">İxtisas + Metodika ballarının cəmi</p>
      </div>
    </div>

    <!-- Status -->
    <div class="card">
      <div class="card-title">🎯 Keçid Statusu</div>
      <p class="hint" style="margin-bottom:12px">Müəllimin statusunu özünüz seçin</p>
      <div class="status-secim">
        <div class="status-btn <?= intval($netice['status']) === 1 ? 'selected-kecdi' : '' ?>"
             id="btnKecdi" onclick="statusSec(1)">
          <span class="s-icon">🎉</span>
          <span class="s-label kecdi-label">2-Cİ MƏRHƏLƏyə KEÇDİ</span>
        </div>
        <div class="status-btn <?= intval($netice['status']) === 0 ? 'selected-kecmedi' : '' ?>"
             id="btnKecmedi" onclick="statusSec(0)">
          <span class="s-icon">📝</span>
          <span class="s-label kecmedi-label">KEÇMƏDİ</span>
        </div>
      </div>
    </div>

    <div class="btns">
      <a href="/imtahan/admin/index.php" class="btn secondary">Ləğv et</a>
      <button type="submit" class="btn"><?= $id ? 'YENİLƏ' : 'ƏLAVƏ ET' ?></button>
    </div>
  </form>
</div>

<script>
function statusSec(val) {
  document.getElementById('statusInput').value = val;
  document.getElementById('btnKecdi').className = 'status-btn' + (val === 1 ? ' selected-kecdi' : '');
  document.getElementById('btnKecmedi').className = 'status-btn' + (val === 0 ? ' selected-kecmedi' : '');
}

function hesabla() {
  // Yalnız düz/səhv göstərir, bal əl ilə yazılır
}

function yekunHesabla() {
  const ib = parseFloat(document.getElementById('ixtisas_bal').value) || 0;
  const mb = parseFloat(document.getElementById('metodika_bal').value) || 0;
  // Avtomatik cəmləyir yekun bala
  document.getElementById('yekunBal').value = (ib + mb).toFixed(1);
}

// Üzən simvollar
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

window.onload = () => statusSec(<?= intval($netice['status']) ?>);
</script>
</body>
</html>