<?php
include 'koneksi.php';
requireAdmin();

if (isset($_GET['id'])) {
    $id_pesanan = (int)$_GET['id'];

    $stmt = mysqli_prepare($koneksi, "DELETE FROM pesanan WHERE id_pesanan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_pesanan);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Pesanan berhasil dihapus!');
                window.location='dashboard_admin.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus pesanan.');
                window.location='dashboard_admin.php';
              </script>";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<script>
            alert('ID pesanan tidak ditemukan!');
            window.location='dashboard_admin.php';
          </script>";
}
?>
