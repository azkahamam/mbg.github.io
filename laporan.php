<?php
include 'config.php';

$sql = "SELECT p.*, w.nama, w.nik, w.rt, w.rw, w.kategori 
        FROM pengambilan p
        JOIN warga w ON p.warga_id = w.id
        ORDER BY p.waktu_ambil DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengambilan MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">LAPORAN MBG</span>
            <a href="index.php" class="btn btn-light btn-sm">Kembali</a>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Warga</th>
                                <th>Waktu Pengambilan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($result) > 0): 
                                $no = 1;
                                while($row = mysqli_fetch_assoc($result)): 
                            ?>
                                <tr>
                                    <td class="ps-3 text-muted"><?php echo $no++; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo $row['nama']; ?></div>
                                        <span class="badge bg-info text-dark" style="font-size: 0.7rem;"><?php echo $row['kategori']; ?></span>
                                        <small class="d-block text-muted"><?php echo $row['nik']; ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success"><?php echo date('d M Y', strtotime($row['tanggal'])); ?></div>
                                        <small class="text-muted"><?php echo date('H:i', strtotime($row['waktu_ambil'])); ?> WIB</small>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data pengambilan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
