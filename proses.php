<?php
// proses.php - menerima JSON, simpan foto ke folder per tanggal, insert/update DB using mysqli
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

$raw = file_get_contents('php://input');
if (!$raw) {
    echo json_encode(['success'=>false, 'message'=>'No input data']);
    exit;
}
$data = json_decode($raw, true);
if (!$data) {
    echo json_encode(['success'=>false, 'message'=>'Invalid JSON']);
    exit;
}

$action = $data['action'] ?? '';
$nama = trim($data['nama'] ?? '');
$nip = trim($data['nip'] ?? '');
$unit = trim($data['unit'] ?? '');
$lat = trim($data['latitude'] ?? '');
$lng = trim($data['longitude'] ?? '');
$photoData = $data['photo'] ?? '';

if (!$action || !$nama || !$nip) {
    echo json_encode(['success'=>false, 'message'=>'action, nama dan nip wajib diisi']);
    exit;
}

function savePhotoBase64($base64, $nip) {
    if (!$base64) return null;
    if (preg_match('/^data:(image\/\w+);base64,/', $base64, $m)) {
        $mime = $m[1];
        $ext = ($mime === 'image/png') ? 'png' : 'jpg';
        $data = substr($base64, strpos($base64, ',') + 1);
        $decoded = base64_decode($data);
        if ($decoded === false) return null;

        $date = date('Y-m-d');
        $uploadDir = __DIR__ . '/uploads/' . $date;
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $fname = 'presensi_'.$nip.'_'.date('Ymd_His').'_.'.$ext;
        $path = $uploadDir . '/' . $fname;
        if (file_put_contents($path, $decoded) === false) return null;

        return 'uploads/' . $date . '/' . $fname;
    }
    return null;
}

try {
    if ($action === 'checkin') {
        $stmt = $conn->prepare("SELECT id FROM presensi WHERE nip = ? AND DATE(waktu_datang) = CURDATE() LIMIT 1");
        $stmt->bind_param('s', $nip);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();

        if ($row) {
            echo json_encode(['success'=>false, 'message'=>'Anda sudah melakukan presensi datang hari ini.']);
            exit;
        } else {
            $fotoPath = savePhotoBase64($photoData, $nip);

            $sql = "INSERT INTO presensi (nama, nip, unit_kerja, foto, latitude, longitude, waktu_datang) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $s = $conn->prepare($sql);
            $s->bind_param('ssssss', $nama, $nip, $unit, $fotoPath, $lat, $lng);
            $s->execute();

            echo json_encode(['success'=>true, 'message'=>'Presensi datang tercatat', 'id'=>$conn->insert_id]);
            exit;
        }
    } elseif ($action === 'checkout') {
        $stmt = $conn->prepare("SELECT * FROM presensi WHERE nip = ? AND DATE(waktu_datang) = CURDATE() ORDER BY waktu_datang DESC LIMIT 1");
        $stmt->bind_param('s', $nip);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();

        if (!$row) {
            echo json_encode(['success'=>false, 'message'=>'Belum tercatat presensi datang hari ini.']);
            exit;
        }

        if ($row['waktu_pulang']) {
            echo json_encode(['success'=>false, 'message'=>'Anda sudah melakukan presensi pulang hari ini.']);
            exit;
        }

        $fotoPath = savePhotoBase64($photoData, $nip);

        $sql = "UPDATE presensi SET waktu_pulang = NOW(), foto = COALESCE(?, foto), latitude = ?, longitude = ? WHERE id = ?";
        $s = $conn->prepare($sql);
        $s->bind_param('sssi', $fotoPath, $lat, $lng, $row['id']);
        $s->execute();

        echo json_encode(['success'=>true, 'message'=>'Presensi pulang tercatat']);
        exit;
    } else {
        echo json_encode(['success'=>false, 'message'=>'Action tidak dikenal']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['success'=>false, 'message'=>'Server error: '.$e->getMessage()]);
    exit;
}
