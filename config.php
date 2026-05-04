<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'imtahan_db');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Verilənlər bazasına qoşulmaq mümkün olmadı: ' . $e->getMessage());
        }
    }
    return $pdo;
}

function adminYoxla() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /imtahan/admin/login.php');
        exit;
    }
}

function telefonNormallashdir($tel) {
    $tel = preg_replace('/[^0-9]/', '', $tel);
    if (strlen($tel) === 9) $tel = '0' . $tel;
    return $tel;
}
?>
