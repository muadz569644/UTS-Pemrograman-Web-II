<?php
// arahkan ke koneksi di folder atas (bukan di folder action)
include '../koneksi.php';

// pastikan ada id di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // query hapus
    $query = "DELETE FROM mahasiswa WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        // jika berhasil, balik ke index dengan pesan sukses
        header("Location: ../index.php?hapus=1");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    echo "ID tidak ditemukan.";
}
?>
