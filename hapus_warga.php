<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Query hapus warga (karena database menggunakan ON DELETE CASCADE, 
    // data pengambilan warga ini juga akan ikut terhapus secara otomatis)
    $sql = "DELETE FROM warga WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?status=delete_success");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit;
}
?>
