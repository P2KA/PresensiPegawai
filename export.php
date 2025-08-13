<?php
// export_csv.php
require_once 'db.php';

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$sql = "SELECT * FROM presensi WHERE 1=1";
$bind_types = '';
$bind_vals = [];
if ($from) { $sql .= " AND DATE(waktu_datang) >= ?"; $bind_types .= 's'; $bind_vals[] = $from; }
if ($to)   { $sql .= " AND DATE(waktu_datang) <= ?"; $bind_types .= 's'; $bind_vals[] = $to; }
$sql .= " ORDER BY waktu_datang DESC";

$stmt = $conn->prepare($sql);
if ($bind_types) $stmt->bind_param($bind_types, ...$bind_vals);
$stmt->execute();
$res = $stmt->get_result();
$rows = $res->fetch_all(MYSQLI_ASSOC);

// Agar Excel bisa baca langsung UTF-8
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=presensi_' . date('Ymd_His') . '.csv');
echo "\xEF\xBB\xBF"; // UTF-8 BOM

$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Nama','NIP','Unit Kerja','Foto','Latitude','Longitude','Waktu Datang','Waktu Pulang','Created At']);
foreach ($rows as $r) {
    fputcsv($out, [
        $r['id'],
        $r['nama'],
        $r['nip'],
        $r['unit_kerja'],
        $r['foto'],
        $r['latitude'],
        $r['longitude'],
        $r['waktu_datang'],
        $r['waktu_pulang'],
        $r['created_at']
    ]);
}
fclose($out);
exit;
