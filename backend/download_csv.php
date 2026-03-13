<?php
// ============================================================
//  download_csv.php  –  센서 1 데이터 CSV 다운로드
//  DB : tree   Table : t_s1
//  Data range : 2026-03-13 ~ today
// ============================================================

// ── CORS ────────────────────────────────────────────────────
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── DB 설정 ─────────────────────────────────────────────────
$host = 'localhost';
$db   = 'tree';
$user = 'dytw';
$pass = 'dytw@2022';

// ── DB 연결 ──────────────────────────────────────────────────
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => '데이터베이스 연결 실패: ' . $conn->connect_error]);
    exit;
}

// ── 쿼리 ─────────────────────────────────────────────────────
$start_date = '2026-03-13';

$stmt = $conn->prepare(
    "SELECT id, temp_s1, humi_s1, ec_s1, ph_s1, wa_s1, timestamp
     FROM t_s1
     WHERE DATE(timestamp) >= ?
     ORDER BY timestamp ASC"
);

if (!$stmt) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => '쿼리 준비 실패: ' . $conn->error]);
    $conn->close();
    exit;
}

$stmt->bind_param('s', $start_date);
$stmt->execute();
$result = $stmt->get_result();

// ── CSV 응답 헤더 ─────────────────────────────────────────────
$filename = '테스트_센서_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// BOM – Excel 한글 깨짐 방지
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// 컬럼 헤더
fputcsv($output, ['ID', '온도 (°C)', '습도 (%)', 'EC (ds/m)', 'PH (pH)', '유기물 (%)', '날짜']);

// 데이터 행
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['temp_s1'],
        $row['humi_s1'],
        $row['ec_s1'],
        $row['ph_s1'],
        $row['wa_s1'],
        $row['timestamp'],
    ]);
}

fclose($output);
$stmt->close();
$conn->close();
?>
