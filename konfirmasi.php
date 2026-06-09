<?php
$page_title = "Konfirmasi Donasi | Ponpes Ibnu Taimiyyah Sumpiuh";
$page_css = "konfirmasi.css"; // Memanggil CSS khusus form

include 'components/header.php';
include 'components/navbar.php';

// Tangkap nama program dari URL, jika kosong beri nilai default
$program_pilihan = isset($_GET['program']) ? htmlspecialchars($_GET['program']) : 'Donasi Umum';
?>

<main class="main-content">
    <header class="section-header">
        <h1>Konfirmasi <span>Donasi</span></h1>
        <p>Silakan lengkapi data diri Anda untuk program: <br><strong><?= $program_pilihan ?></strong></p>
    </header>

    <section class="container form-container">
        <form action="proses_donasi.php" method="POST" class="donation-form">
            <input type="hidden" name="program" value="<?= $program_pilihan ?>">
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap Anda">
            </div>

            <div class="form-group">
                <label for="whatsapp">Nomor WhatsApp Aktif</label>
                <input type="tel" id="whatsapp" name="whatsapp" required placeholder="Contoh: 081234567890">
            </div>

            <div class="form-group">
                <label for="nominal">Nominal Donasi (Rp)</label>
                <input type="number" id="nominal" name="nominal" required placeholder="Contoh: 100000" min="10000">
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Lanjutkan Pembayaran
            </button>
        </form>
    </section>
</main>

<?php include 'components/footer.php'; ?>