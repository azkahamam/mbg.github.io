<?php
include 'config.php';

$today = date('Y-m-d');

// Query to get all villagers and their status for today
$sql = "SELECT w.*, p.id as ambil_id 
        FROM warga w 
        LEFT JOIN pengambilan p ON w.id = p.warga_id AND p.tanggal = '$today'
        ORDER BY w.nama ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi MBG Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">MBG BLOK SELASA</span>
            <div class="d-flex">
                <a href="tambah_warga.php" class="btn btn-success btn-sm me-2">+ Warga</a>
                <a href="laporan.php" class="btn btn-light btn-sm">Laporan</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary fw-bold text-center">
                    Absensi: <?php echo date('d M Y'); ?>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Nama & NIK</th>
                                <th class="text-center">Status</th>
                                <th class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td class="ps-3 text-muted"><?php echo $no++; ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo $row['nama']; ?></div>
                                    <div class="badge bg-info text-dark" style="font-size: 0.7rem;"><?php echo $row['kategori']; ?></div>
                                    <small class="d-block text-muted"><?php echo $row['nik']; ?> | RT <?php echo $row['rt']; ?>/<?php echo $row['rw']; ?></small>
                                </td>
                                <td class="text-center">
                                    <?php if($row['ambil_id']): ?>
                                        <span class="badge rounded-pill bg-success">Sudah</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning text-dark">Belum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="d-flex justify-content-center gap-1">
                                        <?php if(!$row['ambil_id']): ?>
                                            <form action="absen.php" method="POST">
                                                <input type="hidden" name="warga_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="submit" class="btn btn-primary btn-sm px-3">Ambil</button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <a href="hapus_warga.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-outline-danger btn-sm px-2" 
                                           onclick="return confirm('Hapus warga ini?')">
                                           &times;
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
