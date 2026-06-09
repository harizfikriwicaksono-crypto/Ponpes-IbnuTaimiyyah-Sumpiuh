<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit;
}

$page_title = "Admin | Data Pendaftaran Santri";
$page_css = "daftar.css?v=" . time(); 

require_once 'config/koneksi.php';
include 'components/header.php';

// --- LOGIKA FILTER GELOMBANG ---
$filter_gelombang = isset($_GET['gelombang']) ? mysqli_real_escape_string($koneksi, $_GET['gelombang']) : '';

// Mengurutkan berdasarkan Program terlebih dahulu, baru berdasarkan Tanggal Daftar
if ($filter_gelombang != '') {
    $query = "SELECT * FROM tb_pendaftaran_santri WHERE gelombang = '$filter_gelombang' ORDER BY program ASC, tanggal_daftar DESC";
} else {
    $query = "SELECT * FROM tb_pendaftaran_santri ORDER BY program ASC, tanggal_daftar DESC";
}

$result = mysqli_query($koneksi, $query);

// --- PENGELOMPOKAN DATA BERDASARKAN PROGRAM ---
$data_grouped = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $program = $row['program'];
        // Jika program kosong/tidak diketahui, beri nama default
        if (empty($program)) $program = "Program Tidak Diketahui";
        
        // Memasukkan data pendaftar ke dalam kelompok programnya masing-masing
        $data_grouped[$program][] = $row;
    }
}
?>

<style>
    body, html { margin: 0; padding: 0; }
    
    .admin-header {
        background: #fff; padding: 15px 40px; display: flex; justify-content: space-between; 
        align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; 
        top: 0; z-index: 9999; width: 100%; box-sizing: border-box;
    }
    .admin-header-btns { display: flex; gap: 15px; }
    
    /* Styling khusus untuk header tabel per program */
    .program-header {
        background: #0056b3;
        color: #fff;
        padding: 12px 20px;
        border-radius: 8px 8px 0 0;
        margin: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 18px;
    }
    .count-badge {
        background: #ffc107;
        color: #000;
        font-size: 14px;
        font-weight: bold;
        padding: 4px 10px;
        border-radius: 20px;
    }
    .table-wrapper {
        border: 1px solid #ddd;
        border-top: none;
        border-radius: 0 0 8px 8px;
        margin-bottom: 40px;
        overflow-x: auto;
        background: #fff;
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

<main class="main-content" style="padding: 40px 20px; min-height: 100vh; background-image: url('assets/bg-admin.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;">
    
    <div style="max-width: 1300px; margin: 0 auto; background: rgba(255, 255, 255, 0.95); padding: 25px; border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.2); backdrop-filter: blur(5px);">
        
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
            <h2 style="margin: 0; color: #333;">
                <i class="fas fa-users"></i> Data Pendaftaran Santri Baru
            </h2>
            
            <form method="GET" action="" style="display: flex; align-items: center; gap: 10px;">
                <label for="gelombang" style="font-weight: bold; color: #555;">Filter:</label>
                <select name="gelombang" id="gelombang" onchange="this.form.submit()" style="padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; font-size: 14px; outline: none; cursor: pointer;">
                    <option value="">Semua Gelombang</option>
                    <option value="Gelombang 1" <?php if($filter_gelombang == 'Gelombang 1') echo 'selected'; ?>>Gelombang 1</option>
                    <option value="Gelombang 2" <?php if($filter_gelombang == 'Gelombang 2') echo 'selected'; ?>>Gelombang 2</option>
                    <option value="Gelombang 3" <?php if($filter_gelombang == 'Gelombang 3') echo 'selected'; ?>>Gelombang 3</option>
                </select>
            </form>
        </div>

        <?php 
        // JIKA TIDAK ADA DATA SAMA SEKALI
        if (empty($data_grouped)) {
            echo '<div style="text-align: center; padding: 40px; background: #fff; border-radius: 8px; border: 1px solid #ddd; color: #777;">
                    <i class="fas fa-folder-open" style="font-size: 40px; margin-bottom: 15px; color: #ccc;"></i><br>
                    <strong>Belum ada data pendaftar yang masuk.</strong>
                  </div>';
        } else {
            // JIKA ADA DATA, LOOPING BERDASARKAN KELOMPOK PROGRAM
            foreach ($data_grouped as $program_name => $pendaftar_list) {
                ?>
                <h3 class="program-header">
                    <span><i class="fas fa-graduation-cap"></i> Program: <?php echo htmlspecialchars($program_name); ?></span>
                    <span class="count-badge"><?php echo count($pendaftar_list); ?> Pendaftar</span>
                </h3>
                
                <div class="table-wrapper">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; white-space: nowrap;">
                        <thead>
                            <tr style="background-color: #f8f9fa; color: #333; border-bottom: 2px solid #ddd;"> 
                                <th style="padding: 12px; border-right: 1px solid #ddd;">No</th>
                                <th style="padding: 12px; border-right: 1px solid #ddd;">Waktu Daftar</th>
                                <th style="padding: 12px; border-right: 1px solid #ddd;">Gelombang</th>
                                <th style="padding: 12px; border-right: 1px solid #ddd;">Nama Lengkap</th>
                                <th style="padding: 12px; border-right: 1px solid #ddd;">Gender</th>
                                <th style="padding: 12px; border-right: 1px solid #ddd;">Asal Sekolah</th>
                                <th style="padding: 12px; border-right: 1px solid #ddd;">Kontak Wali</th>
                                <th style="padding: 12px; text-align: center;">Berkas Terlampir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            // Looping data santri di dalam program ini
                            foreach ($pendaftar_list as $row) {
                                $tanggal = date('d M Y, H:i', strtotime($row['tanggal_daftar']));
                                $nama_gelombang = !empty($row['gelombang']) ? htmlspecialchars($row['gelombang']) : 'Tidak Diketahui';
                                ?>
                                <tr style="background-color: <?php echo ($no % 2 == 0) ? '#fdfdfd' : '#fff'; ?>; border-bottom: 1px solid #eee;">
                                    <td style="padding: 12px; border-right: 1px solid #ddd; text-align: center;"><?php echo $no++; ?></td>
                                    <td style="padding: 12px; border-right: 1px solid #ddd;"><?php echo $tanggal; ?></td>
                                    <td style="padding: 12px; border-right: 1px solid #ddd;">
                                        <span style="background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; color: #333;">
                                            <?php echo $nama_gelombang; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px; border-right: 1px solid #ddd;">
                                        <strong><?php echo htmlspecialchars($row['nama']); ?></strong><br>
                                        <small style="color: #666;">NIK: <?php echo htmlspecialchars($row['nik']); ?></small>
                                    </td>
                                    <td style="padding: 12px; border-right: 1px solid #ddd; text-align: center;"><?php echo htmlspecialchars($row['gender']); ?></td>
                                    <td style="padding: 12px; border-right: 1px solid #ddd;">
                                        <?php echo htmlspecialchars($row['asal_sekolah']); ?><br>
                                        <small style="color: #666;">Lulusan: <?php echo htmlspecialchars($row['tahun_lulus']); ?></small>
                                    </td>
                                    <td style="padding: 12px; border-right: 1px solid #ddd;">
                                        <?php echo htmlspecialchars($row['nama_ayah']); ?> / <?php echo htmlspecialchars($row['nama_ibu']); ?><br>
                                        <span style="color: #28a745; font-weight: bold;"><i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($row['hp_wali']); ?></span>
                                    </td>
                                    <td style="padding: 12px; text-align: center; line-height: 2;">
                                        <?php 
                                        $file_array = json_decode($row['file_ijazah'], true);
                                        if (is_array($file_array) && count($file_array) > 0) {
                                            $file_count = 1;
                                            foreach ($file_array as $file) {
                                                echo '<a href="uploads/pendaftaran/' . urlencode($file) . '" target="_blank" style="background-color: #17a2b8; color: #fff; padding: 4px 10px; text-decoration: none; border-radius: 4px; display: inline-block; font-size: 12px; margin: 2px;">File ' . $file_count . '</a> ';
                                                $file_count++;
                                            }
                                        } else {
                                            echo '<span style="color: #dc3545; font-size: 12px;">Tidak ada berkas</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php
            }
        }
        ?>

    </div>
</main>

<?php include 'components/footer.php'; ?>