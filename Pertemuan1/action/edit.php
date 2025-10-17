<?php
// === pastikan koneksi terhubung ===
include '../koneksi.php';  // ../ karena file ini ada di folder "action"

$message = "";

// Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    die("<div class='alert alert-danger'>ID tidak ditemukan!</div>");
}

$id = (int)$_GET['id'];

// Ambil data mahasiswa berdasarkan ID
$query = "SELECT * FROM mahasiswa WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("<div class='alert alert-danger'>Data tidak ditemukan!</div>");
}

$data = mysqli_fetch_assoc($result);

// === Proses update data ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $umur = trim($_POST['umur']);

    if ($nama == "" || $umur == "") {
        $message = '<div class="alert alert-danger">Semua field wajib diisi.</div>';
    } elseif (!is_numeric($umur) || $umur <= 0 || $umur > 120) {
        $message = '<div class="alert alert-danger">Umur tidak valid (1–120).</div>';
    } else {
        $update = "UPDATE mahasiswa SET nama = '$nama', umur = '$umur' WHERE id = $id";
        if (mysqli_query($conn, $update)) {
            header("Location: ../index.php?update=1");
            exit;
        } else {
            $message = '<div class="alert alert-danger">Gagal memperbarui data.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Edit Data Mahasiswa</h2>
    <?php if (!empty($message)) echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama:</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="umur" class="form-label">Umur:</label>
            <input type="number" class="form-control" id="umur" name="umur" value="<?= htmlspecialchars($data['umur']) ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="../index.php" class="btn btn-secondary">Batal</a>
    </form>

</body>
</html>
