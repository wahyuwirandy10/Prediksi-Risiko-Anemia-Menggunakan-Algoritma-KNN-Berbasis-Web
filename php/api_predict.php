<?php
require_once 'config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['error' => 'Invalid JSON input']);
    exit();
}

// Call Python API
$result = callPythonAPI('/predict', $input, 'POST');

if (isset($result['error'])) {
    echo json_encode($result);
    exit();
}

// Save to database
try {
    $db = getDB();
    $uid = (int)$_SESSION['user_id'];
    $gender = (int)$input['gender'];
    $hgb = (float)$input['hemoglobin'];
    $mch = (float)$input['mch'];
    $mchc = (float)$input['mchc'];
    $mcv = (float)$input['mcv'];
    $hasil = (int)$result['prediction'];
    $label = $result['result_label'];
    $prob_anemia = (float)$result['probability_anemia'];
    $prob_normal = (float)$result['probability_normal'];
    $risiko = $result['risk_level'];
    $interp = implode('|', $result['interpretations'] ?? []);

    $stmt = $db->prepare("
        INSERT INTO prediksi (user_id, gender, hemoglobin, mch, mchc, mcv, hasil, hasil_label, probabilitas_anemia, probabilitas_normal, tingkat_risiko, interpretasi)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param('iiddddisddss', $uid, $gender, $hgb, $mch, $mchc, $mcv, $hasil, $label, $prob_anemia, $prob_normal, $risiko, $interp);
    $stmt->execute();
    $result['saved'] = true;
    $result['record_id'] = $db->insert_id;
} catch (Exception $e) {
    $result['save_error'] = $e->getMessage();
}

echo json_encode($result);
?>
