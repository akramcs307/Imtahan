<?php
require_once '../config.php';
adminYoxla();

$id = intval($_GET['id'] ?? 0);

if ($id) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM neticeler WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: /imtahan/admin/index.php');
exit;
?>