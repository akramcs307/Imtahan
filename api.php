<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Yalnız POST sorğusu qəbul edilir']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$mobil = isset($input['mobil']) ? trim($input['mobil']) : '';
$mobil = telefonNormallashdir($mobil);

if (empty($mobil) || strlen($mobil) < 9) {
    echo json_encode(['error' => 'Düzgün mobil nömrə daxil edin']);
    exit;
}

try {
    $db = getDB();
    $son9 = substr($mobil, -9);

    $stmt = $db->prepare("SELECT ad_soyad, mobil, 
                          ixtisas_duz, ixtisas_sehv, ixtisas_bal,
                          metodika_duz, metodika_sehv, metodika_bal,
                          bal, status
                          FROM neticeler 
                          WHERE REPLACE(REPLACE(mobil, ' ', ''), '-', '') LIKE ?
                          LIMIT 1");
    $stmt->execute(['%' . $son9]);
    $netice = $stmt->fetch();

    if ($netice) {
        echo json_encode([
            'ad_soyad'      => $netice['ad_soyad'],
            'mobil'         => $netice['mobil'],
            'ixtisas_duz'   => intval($netice['ixtisas_duz']),
            'ixtisas_sehv'  => intval($netice['ixtisas_sehv']),
            'ixtisas_bal'   => floatval($netice['ixtisas_bal']),
            'metodika_duz'  => intval($netice['metodika_duz']),
            'metodika_sehv' => intval($netice['metodika_sehv']),
            'metodika_bal'  => floatval($netice['metodika_bal']),
            'bal'           => floatval($netice['bal']),
            'status'        => intval($netice['status'])
        ]);
    } else {
        echo json_encode(['error' => 'Bu nömrə ilə qeydiyyat tapılmadı.']);
    }

} catch (Exception $e) {
    echo json_encode(['error' => 'Server xətası baş verdi']);
}
?>