<?php
session_start();
// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit;
}
include 'components/header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Ponpes Ibnu Taimiyyah</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef2f5; margin: 0; padding: 0; }
        .header { background: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .header h1 { margin: 0; font-size: 24px; color: #333; }
        .btn-logout { background: #dc3545; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .card { background: #fff; padding: 40px 30px; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-decoration: none; color: #333; transition: transform 0.3s; border-top: 5px solid transparent; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        
        /* Warna Kartu */
        .card-santri { border-top-color: #d4af37; } .card-santri i { color: #d4af37; }
        .card-rekrut { border-top-color: #007BFF; } .card-rekrut i { color: #007BFF; }
        .card-fasilitas { border-top-color: #28a745; } .card-fasilitas i { color: #28a745; }
        .card-pengajar { border-top-color: #6f42c1; } .card-pengajar i { color: #6f42c1; }
        .card-testimoni { border-top-color: #fd7e14; } .card-testimoni i { color: #fd7e14; }
        .card-donasi { border-top-color: #17a2b8; } .card-donasi i { color: #17a2b8; }

        .card i { font-size: 60px; margin-bottom: 20px; }
        .card h3 { margin: 0 0 10px 0; font-size: 22px; }
        .card p { margin: 0; color: #777; line-height: 1.5; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-laptop-code"></i> Panel Administrator</h1>
        <a href="logout_admin.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="container">
        <h2 style="color: #d4af37; margin-bottom: 30px; text-align: center;">Selamat Datang, Admin!</h2>
        
        <div class="card-grid">
            <a href="admin_pendaftaran.php" class="card card-santri">
                <i class="fas fa-user-graduate"></i>
                <h3>Pendaftaran Santri</h3>
                <p>Kelola formulir pendaftaran PPDB santri baru.</p>
            </a>
            <a href="admin_rekrutmen.php" class="card card-rekrut">
                <i class="fas fa-briefcase"></i>
                <h3>Rekrutmen Pegawai</h3>
                <p>Kelola lamaran pekerjaan, CV dan Ijazah pelamar.</p>
            </a>
            <a href="admin_fasilitas.php" class="card card-fasilitas">
                <i class="fas fa-mosque"></i>
                <h3>Kelola Fasilitas</h3>
                <p>Tambah, lihat, dan kelola galeri fasilitas pondok pesantren.</p>
            </a>
            <a href="admin_pengajar.php" class="card card-pengajar">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Kelola Pengajar</h3>
                <p>Tambah dan kelola profil dewan Asatidzah.</p>
            </a>
            <a href="admin_testimoni.php" class="card card-testimoni">
                <i class="fas fa-comments"></i>
                <h3>Kelola Testimoni</h3>
                <p>Tambah dan kelola ulasan atau testimoni dari alumni.</p>
            </a>
            <a href="admin_donasi.php" class="card card-donasi">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>Kelola Donasi</h3>
                <p>Tambah, edit, dan atur status program donasi.</p>
            </a>
            <a href="admin_santri.php" class="card card-santri" style="border-top-color: #20c997;">
                <i class="fas fa-users" style="color: #20c997;"></i>
                <h3>Kelola Rekap Santri</h3>
                <p>Ubah, tambah, atau kurangi data jumlah santri per kelas.</p>
            </a>
            <a href="admin_biaya.php" class="card" style="border-top-color: #6f42c1;">
                <i class="fas fa-file-invoice-dollar" style="color: #6f42c1;"></i>
                <h3>Kelola Biaya Pendidikan</h3>
                <p>Ubah nominal SPP, tambah rincian biaya, dan kelola tagihan per program.</p>
            </a>
            <a href="admin_kaldik.php" class="card" style="border-top-color: #e83e8c;">
                <i class="fas fa-calendar-alt" style="color: #e83e8c;"></i>
                <h3>Kelola Kalender</h3>
                <p>Unggah gambar kalender pendidikan baru dan edit tahun ajaran.</p>
            </a>
        </div>
    </div>
</body>
</html>
<?php include 'components/footer.php'; ?>