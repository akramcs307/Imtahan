<?php
require_once '../config.php';
adminYoxla();

$db = getDB();

$umumiSayi = $db->query("SELECT COUNT(*) FROM neticeler")->fetchColumn();
$kecenSayi = $db->query("SELECT COUNT(*) FROM neticeler WHERE status = 1")->fetchColumn();
$kecmeyen = $umumiSayi - $kecenSayi;
$ortaBal = $db->query("SELECT ROUND(AVG(bal),1) FROM neticeler")->fetchColumn() ?? 0;

$axtaris = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? 'hamisi';

$sql = "SELECT * FROM neticeler WHERE 1=1";
$params = [];

if ($axtaris) {
    $sql .= " AND (ad_soyad LIKE ? OR mobil LIKE ?)";
    $params[] = "%$axtaris%";
    $params[] = "%$axtaris%";
}
if ($filter === 'kecdi') {
    $sql .= " AND status = 1";
} elseif ($filter === 'kecmedi') {
    $sql .= " AND status = 0";
}

$sql .= " ORDER BY bal DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$neticeler = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Paneli</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --bg: #0a0e1a; --surface: #111827; --surface2: #1a2235;
    --border: #1e2d47; --accent: #3b82f6; --accent2: #06b6d4;
    --success: #10b981; --danger: #ef4444; --gold: #f59e0b;
    --text: #f1f5f9; --muted: #64748b;
  }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg); color: var(--text); min-height: 100vh; position: relative;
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
    justify-content: space-between; height: 62px;
    position: sticky; top: 0; z-index: 100;
    box-shadow: 0 1px 30px rgba(59,130,246,0.08);
  }
  .nav-logo { font-family: 'Unbounded', sans-serif; font-size: 0.95rem; font-weight: 700; }
  .nav-logo span {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
  }
  .nav-right { display: flex; align-items: center; gap: 12px; }
  .nav-user { font-size: 0.82rem; color: var(--muted); }
  .nav-btn {
    padding: 7px 16px; background: var(--surface2); border: 1px solid var(--border);
    border-radius: 8px; color: var(--text); text-decoration: none;
    font-size: 0.82rem; transition: border-color 0.2s; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
  }
  .nav-btn:hover { border-color: var(--accent); }
  .nav-btn.primary {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border: none; color: #fff; font-weight: 600;
  }
  .main { padding: 28px; max-width: 1300px; margin: 0 auto; position: relative; z-index: 1; }
  .stats-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px; margin-bottom: 28px;
  }
  .stat-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 14px; padding: 20px 22px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(59,130,246,0.12); }
  .stat-label { font-size: 0.75rem; color: var(--muted); text-transform: uppercase;
    letter-spacing: 0.08em; margin-bottom: 8px; }
  .stat-value { font-family: 'Unbounded', sans-serif; font-size: 1.9rem; font-weight: 900; }
  .stat-sub { font-size: 0.75rem; color: var(--muted); margin-top: 4px; }
  .blue .stat-value { color: var(--accent); }
  .green .stat-value { color: var(--success); }
  .red .stat-value { color: var(--danger); }
  .gold .stat-value { color: var(--gold); }
  .toolbar {
    display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 18px;
  }
  .search-wrap { position: relative; flex: 1; min-width: 220px; }
  .search-wrap input {
    width: 100%; background: var(--surface); border: 1px solid var(--border);
    border-radius: 10px; padding: 10px 14px 10px 38px; color: var(--text);
    font-family: 'DM Sans', sans-serif; font-size: 0.9rem; outline: none;
    transition: border-color 0.2s;
  }
  .search-wrap input:focus { border-color: var(--accent); }
  .search-wrap input::placeholder { color: var(--muted); }
  .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); }
  .filter-btns { display: flex; gap: 8px; }
  .filter-btn {
    padding: 9px 16px; background: var(--surface); border: 1px solid var(--border);
    border-radius: 8px; color: var(--muted); font-size: 0.82rem;
    text-decoration: none; transition: all 0.2s; white-space: nowrap;
  }
  .filter-btn:hover { border-color: var(--accent); color: var(--text); }
  .filter-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
  .table-wrap {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 16px; overflow: hidden; overflow-x: auto;
  }
  table { width: 100%; border-collapse: collapse; min-width: 900px; }
  thead { background: var(--surface2); }
  th {
    padding: 14px 16px; text-align: left; font-size: 0.72rem;
    color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; font-weight: 600;
  }
  td { padding: 13px 16px; font-size: 0.88rem; border-top: 1px solid var(--border); }
  tbody tr { transition: background 0.15s; animation: satirGel 0.3s ease both; }
  @keyframes satirGel {
    from { opacity: 0; transform: translateX(-8px); }
    to { opacity: 1; transform: translateX(0); }
  }
  tr:hover td { background: var(--surface2); }
  .badge {
    display: inline-block; padding: 4px 12px; border-radius: 50px;
    font-size: 0.7rem; font-weight: 700; font-family: 'Unbounded', sans-serif;
  }
  .badge.kecdi { background: rgba(16,185,129,0.15); color: var(--success); border: 1px solid rgba(16,185,129,0.3); }
  .badge.kecmedi { background: rgba(239,68,68,0.12); color: var(--danger); border: 1px solid rgba(239,68,68,0.3); }
  .bal-cell { font-family: 'Unbounded', sans-serif; font-weight: 700; font-size: 1rem; }
  .bal-cell.yuksek { color: var(--success); }
  .bal-cell.asagi { color: var(--danger); }
  .fenn-cell { font-size: 0.78rem; line-height: 1.6; }
  .fenn-cell .duz { color: var(--success); }
  .fenn-cell .sehv { color: var(--danger); }
  .fenn-cell .bal { color: var(--accent); font-weight: 600; }
  .action-btns { display: flex; gap: 8px; }
  .action-btn {
    padding: 6px 12px; border-radius: 7px; font-size: 0.78rem;
    text-decoration: none; border: 1px solid var(--border);
    color: var(--text); background: var(--surface2); transition: all 0.2s;
  }
  .action-btn:hover { border-color: var(--accent); }
  .action-btn.del { color: var(--danger); }
  .action-btn.del:hover { border-color: var(--danger); background: rgba(239,68,68,0.1); }
  .empty { text-align: center; padding: 60px 20px; color: var(--muted); }
  .empty-icon { font-size: 48px; margin-bottom: 12px; display: block; }
  .count-info { font-size: 0.82rem; color: var(--muted); margin-bottom: 12px; }
</style>
</head>
<body>
<div class="uzen-reqemler" id="uzenReqemler"></div>
<nav>
  <div class="nav-logo">İmtahan <span>Admin</span></div>
  <div class="nav-right">
    <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['admin_adi']) ?></span>
    <a href="/imtahan/admin/elave.php" class="nav-btn primary">+ Yeni Nəticə</a>
    <a href="/imtahan/index.php" class="nav-btn">🌐 Portal</a>
    <a href="/imtahan/admin/logout.php" class="nav-btn">Çıxış</a>
  </div>
</nav>

<div class="main">
  <div class="stats-grid">
    <div class="stat-card blue">
      <div class="stat-label">Ümumi Müəllim</div>
      <div class="stat-value"><?= $umumiSayi ?></div>
      <div class="stat-sub">qeydiyyatda</div>
    </div>
    <div class="stat-card green">
      <div class="stat-label">2-ci Mərhələ</div>
      <div class="stat-value"><?= $kecenSayi ?></div>
      <div class="stat-sub">keçdi</div>
    </div>
    <div class="stat-card red">
      <div class="stat-label">Keçməyən</div>
      <div class="stat-value"><?= $kecmeyen ?></div>
      <div class="stat-sub">keçmədi</div>
    </div>
    <div class="stat-card gold">
      <div class="stat-label">Orta Bal</div>
      <div class="stat-value"><?= $ortaBal ?></div>
      <div class="stat-sub">100 üzərindən</div>
    </div>
  </div>

  <form method="GET" class="toolbar">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" name="q" placeholder="Ad, soyad və ya nömrə ilə axtar..."
             value="<?= htmlspecialchars($axtaris) ?>">
      <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
    </div>
    <button type="submit" class="nav-btn">Axtar</button>
    <div class="filter-btns">
      <a href="?filter=hamisi&q=<?= urlencode($axtaris) ?>"
         class="filter-btn <?= $filter==='hamisi'?'active':'' ?>">Hamısı</a>
      <a href="?filter=kecdi&q=<?= urlencode($axtaris) ?>"
         class="filter-btn <?= $filter==='kecdi'?'active':'' ?>">✅ Keçdi</a>
      <a href="?filter=kecmedi&q=<?= urlencode($axtaris) ?>"
         class="filter-btn <?= $filter==='kecmedi'?'active':'' ?>">❌ Keçmədi</a>
    </div>
  </form>

  <p class="count-info">Cəmi <strong><?= count($neticeler) ?></strong> nəticə tapıldı</p>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Ad Soyad</th>
          <th>Mobil</th>
          <th>İxtisas (40 sual)</th>
          <th>Metodika (20 sual)</th>
          <th>Yekun Bal</th>
          <th>Status</th>
          <th>Tarix</th>
          <th>Əməliyyat</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($neticeler)): ?>
          <tr><td colspan="9">
            <div class="empty">
              <span class="empty-icon">📭</span>
              <p>Heç bir nəticə tapılmadı</p>
            </div>
          </td></tr>
        <?php else: ?>
          <?php foreach ($neticeler as $i => $n): ?>
          <tr>
            <td style="color:var(--muted)"><?= $i + 1 ?></td>
            <td><strong><?= htmlspecialchars($n['ad_soyad']) ?></strong></td>
            <td style="font-family:monospace;font-size:0.82rem"><?= htmlspecialchars($n['mobil']) ?></td>
            <td>
              <div class="fenn-cell">
                <span class="duz">✅ <?= intval($n['ixtisas_duz']) ?> düz</span> ·
                <span class="sehv">❌ <?= intval($n['ixtisas_sehv']) ?> səhv</span><br>
                <span class="bal">💯 <?= number_format($n['ixtisas_bal'], 1) ?> bal</span>
              </div>
            </td>
            <td>
              <div class="fenn-cell">
                <span class="duz">✅ <?= intval($n['metodika_duz']) ?> düz</span> ·
                <span class="sehv">❌ <?= intval($n['metodika_sehv']) ?> səhv</span><br>
                <span class="bal">💯 <?= number_format($n['metodika_bal'], 1) ?> bal</span>
              </div>
            </td>
            <td>
              <span class="bal-cell <?= $n['status'] == 1 ? 'yuksek' : 'asagi' ?>">
                <?= number_format($n['bal'], 1) ?>
              </span>
            </td>
            <td>
              <?php if ($n['status'] == 1): ?>
                <span class="badge kecdi">✓ Keçdi</span>
              <?php else: ?>
                <span class="badge kecmedi">✗ Keçmədi</span>
              <?php endif; ?>
            </td>
            <td style="color:var(--muted);font-size:0.82rem">
              <?= date('d.m.Y', strtotime($n['elave_tarix'])) ?>
            </td>
            <td>
              <div class="action-btns">
                <a href="/imtahan/admin/elave.php?id=<?= $n['id'] ?>" class="action-btn">✏️ Düzəlt</a>
                <a href="/imtahan/admin/sil.php?id=<?= $n['id'] ?>"
                   class="action-btn del"
                   onclick="return confirm('<?= htmlspecialchars($n['ad_soyad']) ?> silinsin?')">🗑️ Sil</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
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