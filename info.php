<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Informasi PPDB";
// Tambahkan ?v=time() untuk mencegah cache browser
$page_css = "info.css?v=" . time();
$page_js = "info.js?v=" . time();

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="main-content">
    <header class="section-header">
        <h1>Penerimaan <span>Santri Baru</span></h1>
        <p>Tahun Ajaran 2026/2027</p>
        <div id="countdown" class="countdown-timer">Memuat informasi gelombang...</div>
    </header>

    <section class="container">
        <div class="info-card">
            <h2 class="card-title"><i class="fas fa-calendar-alt"></i> Jadwal Pendaftaran</h2>
            <div id="timelineContainer" class="timeline"></div>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h2 class="card-title"><i class="fas fa-file-signature"></i> Teknis Pendaftaran</h2>
                <ul class="step-list">
                    <li><span>1</span> Mengisi formulir pendaftaran online/offline.</li>
                    <li><span>2</span> Mengunggah berkas persyaratan di portal santri.</li>
                    <li><span>3</span> Melakukan pembayaran biaya seleksi.</li>
                    <li><span>4</span> Mengikuti tes seleksi sesuai jadwal yang ditentukan.</li>
                    <li><span>5</span> Menunggu pengumuman hasil kelulusan.</li>
                </ul>
            </div>

            <div class="info-card">
                <h2 class="card-title"><i class="fas fa-clipboard-check"></i> Berkas yang Dibutuhkan</h2>
                <ul class="check-list">
                    <li><i class="fas fa-check-circle"></i> Fotokopi Kartu Keluarga</li>
                    <li><i class="fas fa-check-circle"></i> Fotokopi Akta Kelahiran</li>
                    <li><i class="fas fa-check-circle"></i> Pas Foto 3x4 (Background Merah)</li>
                    <li><i class="fas fa-check-circle"></i> Fotokopi Ijazah Terakhir / Rapor</li>
                    <li><i class="fas fa-check-circle"></i> Surat Keterangan Sehat</li>
                </ul>
            </div>
        </div>

        <div class="action-area">
            <a href="daftar.php" id="btnDaftar" class="btn-cta">Daftar Sekarang</a>
        </div>
    </section>
</main>

<?php include 'components/footer.php'; ?>