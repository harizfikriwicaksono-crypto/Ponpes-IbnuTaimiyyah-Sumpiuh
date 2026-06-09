<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Kalender Pendidikan";
$page_css = "kaldik.css";
$page_js = "kaldik.js";

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="main-content">
    <header class="section-header">
        <h1>Kalender <span>Pendidikan</span></h1>
        <p>Informasi jadwal kegiatan akademik dan non-akademik santri.</p>
    </header>

    <section class="container">
        <div class="calendar-tools">
            <div class="filter-group">
                <label for="yearSelect">Pilih Tahun Ajaran:</label>
                <select id="yearSelect" class="custom-select"></select>
            </div>
            <div class="action-group">
                <button id="zoomBtn" class="btn btn-outline"><i class="fas fa-search-plus"></i> Perbesar</button>
                <a id="downloadBtn" href="assets/kaldik.webp" class="btn btn-gold" download="Kalender_Ibnu_Taimiyyah.jpeg">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>

        <div class="calendar-card">
            <div class="image-wrapper" id="imageWrapper">
                <img id="calendarImg" src="assets/kaldik.webp" alt="Kalender Pendidikan" class="responsive-img">
                <div id="loader" class="loader"></div>
            </div>
            <div class="calendar-info">
                <h3><i class="fas fa-info-circle"></i> Catatan Penting</h3>
                <p id="calendarDesc">Memuat informasi jadwal...</p>
            </div>
        </div>
    </section>
</main>

<div id="imageModal" class="modal">
    <span class="close-modal">×</span>
    <img class="modal-content" id="imgFull">
    <div id="caption"></div>
</div>

<?php include 'components/footer.php'; ?>