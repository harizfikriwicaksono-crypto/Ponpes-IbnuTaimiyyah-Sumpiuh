<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit;
}

$page_title = "Admin | Data Pelamar Rekrutmen";
// Anda bisa menggunakan file CSS yang sama atau membuat admin.css khusus
$page_css = "rekrut.css"; 

// Panggil file koneksi database
require_once 'config/koneksi.php';

// Komponen Header & Navbar
include 'components/header.php';

// Ambil semua data dari tabel tb_rekrutmen, urutkan dari yang paling baru (DESC)
$query = "SELECT * FROM tb_rekrutmen ORDER BY tanggal_apply DESC";
$result = mysqli_query($koneksi, $query);
?>

<style>
    /* Menghilangkan ruang kosong bawaan browser di sekitar body */
    body, html { margin: 0; padding: 0; }
    
    .admin-header {
        background: #fff; 
        padding: 15px 40px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: sticky; /* Membuat header selalu menempel di atas */
        top: 0;
        z-index: 9999;
        width: 100%;
        box-sizing: border-box; /* Memastikan padding tidak merusak lebar 100% */
    }

    .admin-header-btns {
        display: flex;
        gap: 15px;
    }
</style>

<div class="admin-header">
    <h1 style="margin: 0; font-size: 22px; color: #333;"><i class="fas fa-laptop-code"></i> Panel Administrator</h1>
    <div class="admin-header-btns">
        <a href="dashboard_admin.php" style="background: #6c757d; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px; transition: 0.2s;" onmouseover="this.style.background='#5a6268'" onmouseout="this.style.background='#6c757d'">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="logout_admin.php" style="background: #dc3545; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px; transition: 0.2s;" onmouseover="this.style.background='#c82333'" onmouseout="this.style.background='#dc3545'">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<main class="main-content" style="padding: 40px 20px; min-height: 100vh; background-image: url('assets/asetpotrait.webp'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;">
    <div style="max-width: 1200px; margin: 0 auto; background: rgba(255, 255, 255, 0.95); padding: 25px; border-radius: 8px; box-shadow: 0 8px 32px rgba(0,0,0,0.2); backdrop-filter: blur(5px);">
        
        <h2 style="margin-bottom: 20px; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;">
            <i class="fas fa-briefcase"></i> Data Pelamar Masuk
        </h2>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background-color: #007BFF; color: #fff;">
                        <th style="padding: 12px; border: 1px solid #ddd;">No</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Tanggal Apply</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Nama Lengkap</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Posisi Dilamar</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Pendidikan</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Kontak (HP / Email)</th>
                        <th style="padding: 12px; border: 1px solid #ddd; text-align: center;">Berkas Lamaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Cek apakah ada data pelamar
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        // Looping data dari database
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Format tanggal agar lebih rapi
                            $tanggal = date('d M Y, H:i', strtotime($row['tanggal_apply']));
                            ?>
                            <tr style="background-color: <?php echo ($no % 2 == 0) ? 'rgba(0,0,0,0.02)' : 'transparent'; ?>;">
                                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;"><?php echo $no++; ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;"><?php echo $tanggal; ?> WIB</td>
                                <td style="padding: 12px; border: 1px solid #ddd;"><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                                <td style="padding: 12px; border: 1px solid #ddd; font-weight: bold; color: #0056b3;"><?php echo htmlspecialchars($row['posisi_dilamar']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row['pendidikan_terakhir']); ?></td>
                                <td style="padding: 12px; border: 1px solid #ddd;">
                                    <span style="color: #28a745; font-weight: bold;"><i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($row['no_hp']); ?></span><br>
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>
                                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                                    <a href="uploads/rekrutmen/<?php echo urlencode($row['berkas_lamaran']); ?>" 
                                       target="_blank" 
                                       style="background-color: #28a745; color: #fff; padding: 6px 12px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold; font-size: 12px;">
                                       Lihat Berkas
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        // Jika belum ada data sama sekali
                        echo '<tr><td colspan="7" style="padding: 30px; text-align: center; border: 1px solid #ddd; font-weight: bold; color: #777;">Belum ada data pelamar yang masuk.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</main>

<?php include 'components/footer.php'; ?>