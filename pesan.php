<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query_user);

if (isset($_POST['pesan'])) {
    $nama_pemesan = mysqli_real_escape_string($koneksi, $_POST['nama_pemesan']);
    $rank_awal = mysqli_real_escape_string($koneksi, $_POST['rank_awal']);
    $rank_tujuan = mysqli_real_escape_string($koneksi, $_POST['rank_tujuan']);
    $note = mysqli_real_escape_string($koneksi, $_POST['note']);

    $query = "INSERT INTO pesanan (id_user, nama_pemesan, rank_awal, rank_tujuan, note, status, created_at) 
              VALUES ('$id_user', '$nama_pemesan', '$rank_awal', '$rank_tujuan', '$note', 'pending', NOW())";
    $res = mysqli_query($koneksi, $query);


    if ($res) {
        $wa_number = "6283824931726";

        $pesan_wa = "Halo Admin, saya *$nama_pemesan* ingin melakukan pesanan joki dari rank *$rank_awal* ke *$rank_tujuan*.\nCatatan: $note";
        $pesan_wa_encoded = urlencode($pesan_wa);

        echo "<script>
                alert('Pesanan berhasil dibuat! Anda akan diarahkan ke WhatsApp Admin untuk pembayaran.');
                window.location.href='https://wa.me/$wa_number?text=$pesan_wa_encoded';
              </script>";
        exit;
    } else {
        $err = mysqli_error($conn);
        echo "<script>alert('Gagal mengirim pesanan: " . addslashes($err) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Pesan Joki - Delta Force</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        body {
            background: radial-gradient(circle at center, #0f0f0f, #000);
            color: white;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            background-color: #111;
            border: 1px solid #2a2a2a;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.06);
            border-radius: 12px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.08);
        }
        .btn-primary {
            background: linear-gradient(90deg, #00ff88, #00cc66);
            border: none;
            color: #000;
            font-weight: 600;
        }
        .btn-primary:hover { opacity: .95; }
        .form-label { color: #00ff88; }
        .header h2 {
            font-weight: 700;
            color: #00ff88;
            text-shadow: 0 0 10px #00ff88;
        }
        .note-small { color: #bfbfbf; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="header text-center mb-4">
        <h2>Pesan Jasa Joki Delta Force</h2>
        <p class="note-small">Isi data di bawah untuk melakukan pesanan joki.</p>
    </div>

    <div class="card p-4 mx-auto" style="max-width: 760px;">
        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Nama Pemesan</label>
                <input type="text" name="nama_pemesan" class="form-control bg-dark text-white" placeholder="Masukkan nama Anda" required>
            </div>

            <div class="row gx-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Rank Awal</label>
                    <select name="rank_awal" class="form-select bg-dark text-white" required>
                        <option value="">Pilih Rank Awal</option>
                        <option value="Sergeant">Sergeant</option>
                        <option value="Lieutenant">Lieutenant</option>
                        <option value="Colonel">Colonel</option>
                        <option value="General">General</option>
                        <option value="Marshal">Marshal</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Rank Tujuan</label>
                    <select name="rank_tujuan" class="form-select bg-dark text-white" required>
                        <option value="">Pilih Rank Tujuan</option>
                        <option value="Sergeant">Sergeant</option>
                        <option value="Lieutenant">Lieutenant</option>
                        <option value="Colonel">Colonel</option>
                        <option value="General">General</option>
                        <option value="Marshal">Marshal</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="note" class="form-control bg-dark text-white" rows="4" placeholder="Masukkan catatan atau permintaan khusus..."></textarea>
            </div>

            <button type="submit" name="pesan" class="btn btn-primary w-100 py-2">Kirim Pesanan & Bayar via WhatsApp</button>

            <a href="dashboard_user.php" class="btn btn-outline-light w-100 mt-3">← Kembali ke Dashboard</a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
