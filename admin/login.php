<?php
require_once '../config.php';

$xeta = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adi = trim($_POST['istifadeci_adi'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if ($adi && $sifre) {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, sifre FROM adminler WHERE istifadeci_adi = ?");
        $stmt->execute([$adi]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($sifre, $admin['sifre'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_adi'] = $adi;
            header('Location: /imtahan/admin/index.php');
            exit;
        }
    }
    $xeta = 'İstifadəçi adı və ya şifrə yanlışdır';
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Girişi</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --bg: #0a0e1a; --surface: #111827; --surface2: #1a2235;
    --border: #1e2d47; --accent: #3b82f6; --accent2: #06b6d4;
    --text: #f1f5f9; --muted: #64748b; --danger: #ef4444;
  }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg); color: var(--text);
    min-height: 100vh; display: flex;
    align-items: center; justify-content: center; padding: 20px;
  }
  .card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 20px; padding: 40px 36px; width: 100%; max-width: 380px;
  }
  .header { text-align: center; margin-bottom: 32px; }
  .logo { font-size: 40px; margin-bottom: 12px; display: block; }
  h1 { font-family: 'Unbounded', sans-serif; font-size: 1.2rem; font-weight: 700; }
  .subtitle { color: var(--muted); font-size: 0.85rem; margin-top: 4px; }
  .group { margin-bottom: 18px; }
  label { display: block; font-size: 0.78rem; color: var(--muted);
    text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; font-weight: 500; }
  input {
    width: 100%; background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: 10px; padding: 13px 14px; color: var(--text);
    font-family: 'DM Sans', sans-serif; font-size: 0.95rem; outline: none;
    transition: border-color 0.2s;
  }
  input:focus { border-color: var(--accent); }
  input::placeholder { color: var(--muted); }
  .btn {
    width: 100%; padding: 14px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border: none; border-radius: 10px; color: #fff;
    font-family: 'Unbounded', sans-serif; font-size: 0.85rem; font-weight: 700;
    cursor: pointer; transition: opacity 0.2s; margin-top: 4px;
  }
  .btn:hover { opacity: 0.88; }
  .error {
    background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.35);
    border-radius: 10px; padding: 12px; color: var(--danger);
    font-size: 0.85rem; margin-bottom: 18px; text-align: center;
  }
  .back { text-align: center; margin-top: 20px; font-size: 0.8rem; color: var(--muted); }
  .back a { color: var(--accent); text-decoration: none; }
  .back a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="card">
  <div class="header">
    <span class="logo">🔐</span>
    <h1>Admin Paneli</h1>
    <p class="subtitle">Daxil olmaq üçün məlumatları yazın</p>
  </div>
  <?php if ($xeta): ?>
    <div class="error">⚠️ <?= htmlspecialchars($xeta) ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="group">
      <label>İstifadəçi adı</label>
      <input type="text" name="istifadeci_adi" placeholder="admin" required autofocus>
    </div>
    <div class="group">
      <label>Şifrə</label>
      <input type="password" name="sifre" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn">GİRİŞ ET</button>
  </form>
  <div class="back"><a href="/imtahan/index.php">← Müəllim portalına qayıt</a></div>
</div>
</body>
</html>