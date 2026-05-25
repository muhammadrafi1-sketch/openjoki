<?php
include 'koneksi.php';
requireAdmin();

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id_pesanan = (int)$_GET['id'];
    $status = $_GET['status'];

    if (!in_array($status, ['pending', 'proses', 'selesai'])) {
        echo "<script>
                alert('Status tidak valid!');
                window.location='dashboard_admin.php';
              </script>";
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET status = ? WHERE id_pesanan = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id_pesanan);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Status pesanan berhasil diubah menjadi $status!');
                window.location='dashboard_admin.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengubah status pesanan.');
                window.location='dashboard_admin.php';
              </script>";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<script>
            alert('Parameter tidak lengkap!');
            window.location='dashboard_admin.php';
          </script>";
}
?>
