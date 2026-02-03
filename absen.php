<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $warga_id = $_POST['warga_id'];
    $tanggal = date('Y-m-d');

    // Check if already taken to avoid duplicate
    $check = mysqli_query($conn, "SELECT id FROM pengambilan WHERE warga_id = '$warga_id' AND tanggal = '$tanggal'");
    
    if (mysqli_num_rows($check) == 0) {
        $sql = "INSERT INTO pengambilan (warga_id, tanggal) VALUES ('$warga_id', '$tanggal')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?status=success");
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        header("Location: index.php?status=already_taken");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
