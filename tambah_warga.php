<?php
include 'config.php';

$message = "";
if (isset($_POST['submit'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $rt = mysqli_real_escape_string($conn, $_POST['rt']);
    $rw = mysqli_real_escape_string($conn, $_POST['rw']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $sql = "INSERT INTO warga (nik, nama, kategori, rt, rw, alamat) VALUES ('$nik', '$nama', '$kategori', '$rt', '$rw', '$alamat')";
    
    try {
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?status=add_success");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $message = "<div class='alert alert-danger'>Error: NIK <strong>$nik</strong> sudah terdaftar di sistem.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Warga - MBG Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">TAMBAH WARGA</span>
            <a href="index.php" class="btn btn-light btn-sm">Batal</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <?php echo $message; ?>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">NIK (16 Digit)</label>
                                <input type="number" name="nik" class="form-control" placeholder="Contoh: 3201..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KTP" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    <option value="Ibu Hamil">Ibu Hamil</option>
                                    <option value="Balita">Balita</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold">RT</label>
                                    <input type="text" name="rt" class="form-control" maxlength="3" placeholder="001">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold">RW</label>
                                    <input type="text" name="rw" class="form-control" maxlength="3" placeholder="001">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Nama jalan / No rumah"></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="submit" class="btn btn-success py-2 fw-bold">SIMPAN DATA WARGA</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
