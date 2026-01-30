<?php
session_start();
include '../../config.php';
include '../../functions/pagination.php';
include '../../functions/sanitasi.php';
include '../../functions/secure_query.php';

$current_user_id = sani($_GET['user_id'] ?? '');
$tipe = sani($_GET['tipe'] ?? '');
$date_start = sani(($_GET['date_start'] ?? '') ? $_GET['date_start'] : date('Y-m-01'));
$date_end = sani(($_GET['date_end'] ?? '') ? $_GET['date_end'] : date('Y-m-d'));
$query = "SELECT * FROM presences WHERE user_id = '$current_user_id' AND tipe = '$tipe' AND (DATE_FORMAT(created_at, '%Y-%m-%d') BETWEEN '$date_start' AND '$date_end') ORDER BY created_at DESC";
$pagination = makePagination($con, $query, 99999999999999999);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

    <div class="table-responsive">
        <table class="table table-sm table-hover" style="font-size: 11px;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jam Kerja</th>
                    <th>Jam Absen</th>
                    <th>Tipe</th>
                    <th>Foto</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = ($pagination['current_page'] - 1) * 10 + 1;
                if (count($pagination['data']) > 0):
                    foreach ($pagination['data'] as $row): ?>
                        <tr style="padding-y: 0px;">
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                            <td><?= htmlspecialchars($row['working_time']) ?></td>
                            <td><?= htmlspecialchars($row['time_check']) ?></td>
                            <td>
                                <span class="badge bg-<?= $row['tipe'] == 'Datang' ? 'success' : 'warning' ?>">
                                    <?= htmlspecialchars($row['tipe']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['photo']): ?>
                                    <img src="../../<?= $row['photo'] ?>"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer;">
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="https://www.google.com/maps?q=<?= $row['lat'] ?>,<?= $row['long'] ?>"
                                    target="_blank" class="btn btn-outline-primary">
                                    <i class="bi bi-geo-alt"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    <?php endforeach;
                else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada riwayat presences</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>