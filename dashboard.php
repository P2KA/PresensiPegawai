<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
    header('Location: login.php');
    exit;
}

// filter tanggal
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

$sql = "SELECT * FROM presensi WHERE 1=1";
$bind_types = '';
$bind_vals = [];
if ($from) { $sql .= " AND DATE(waktu_datang) >= ?"; $bind_types .= 's'; $bind_vals[] = $from; }
if ($to) { $sql .= " AND DATE(waktu_datang) <= ?"; $bind_types .= 's'; $bind_vals[] = $to; }
$sql .= " ORDER BY waktu_datang DESC LIMIT 1000";

$stmt = $conn->prepare($sql);
if ($bind_types) $stmt->bind_param($bind_types, ...$bind_vals);
$stmt->execute();
$res = $stmt->get_result();
$rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">📊 Dashboard Presensi</h2>
        <div>
            <span class="me-2">Halo, <strong><?=htmlspecialchars($_SESSION['admin_name'])?></strong></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>

    <form method="get" class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label">Dari:</label>
            <input type="date" name="from" class="form-control" value="<?=htmlspecialchars($from)?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai:</label>
            <input type="date" name="to" class="form-control" value="<?=htmlspecialchars($to)?>">
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Filter</button>
            <a href="export.php?from=<?=urlencode($from)?>&to=<?=urlencode($to)?>" class="btn btn-success">Export CSV</a>
        </div>
    </form>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Unit Kerja</th>
                    <th>Waktu Datang</th>
                    <th>Waktu Pulang</th>
                    <th>Lokasi</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($rows) > 0): ?>
                <?php foreach($rows as $r): ?>
                    <tr>
                        <td><?=htmlspecialchars($r['id'])?></td>
                        <td><?=htmlspecialchars($r['nama'])?></td>
                        <td><?=htmlspecialchars($r['nip'])?></td>
                        <td><?=htmlspecialchars($r['unit_kerja'])?></td>
                        <td><?=htmlspecialchars($r['waktu_datang'])?></td>
                        <td><?=htmlspecialchars($r['waktu_pulang'])?></td>
                        <td><?=htmlspecialchars($r['latitude'].' , '.$r['longitude'])?></td>
                        <td>
                            <?php if ($r['foto']): ?>
                                <a href="<?=htmlspecialchars($r['foto'])?>" target="_blank">
                                    <img src="<?=htmlspecialchars($r['foto'])?>" class="img-thumbnail" style="max-width: 100px;">
                                </a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data presensi</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
