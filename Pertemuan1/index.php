<?php
include 'koneksi.php';

$message = "";

// fungsi tambah data
function tambahData($conn, $nama, $umur) {
    $query = "INSERT INTO mahasiswa (nama, umur) VALUES ('$nama', '$umur')";
    if (mysqli_query($conn, $query)) {
        header("Location: ".$_SERVER['PHP_SELF']."?success=1");
        exit;
    } else {
        return '<div class="alert alert-danger">Gagal menyimpan data.</div>';
    }
}

// proses input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $umur = trim($_POST['umur']);

    if ($nama != "" && $umur != "") {
        // validasi umur
        if (!is_numeric($umur) || $umur <= 0 || $umur > 120) {
            $message = '<div class="alert alert-danger">Umur tidak valid (1-120).</div>';
        } else {
            $message = tambahData($conn, $nama, $umur);
        }
    }
}

// notifikasi berhasil
if (isset($_GET['success']) && $_GET['success'] == "1") {
    $message = '<div class="alert alert-success">Data berhasil ditambahkan!</div>';
}

// ambil data mahasiswa
$sql   = "SELECT * FROM mahasiswa ORDER BY id ASC";
$hasil = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Biodata Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Form Biodata Mahasiswa</h2>

    <!-- tampilkan pesan -->
    <?php if (!empty($message)) echo $message; ?>

    <!-- form input -->
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama:</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="umur" class="form-label">Umur:</label>
            <input type="number" class="form-control" id="umur" name="umur" required>
        </div>
        <button type="submit" class="btn btn-primary">Tambah Data</button>
    </form>

    <!-- tabel data mahasiswa -->
    <h3>Daftar Mahasiswa</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($hasil)) {
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama']."</td>
                        <td>".$row['umur']."</td>
                        <td>
                <a href='action/delete.php?id=".$row['id']."' 
                   class='btn btn-danger btn-sm'
                   onclick=\"return confirm('Yakin mau hapus data ini?')\">
                   Hapus
                </a>
                        
                        
                <a href='action/edit.php?id=".$row['id']."' 
                   class='btn btn-danger btn-sm'
                   onclick=\"return confirm('Yakin mau Edit data ini?')\">
                   Edit
                </a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

  <button type="button" class="btn btn-primary" onclick="window.location.href='dashboard.php'">
    Kembali
</button>

</body>
</html>
