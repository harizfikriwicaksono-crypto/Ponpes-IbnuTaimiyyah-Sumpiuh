<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Struktur Organisasi";
$page_css = "struktur.css";
$page_js = "struktur.js";

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="main-content">
    <header class="section-header">
        <h1>Struktur <span>Organisasi</span></h1>
        <p>Pondok Pesantren Ibnu Taimiyyah Sumpiuh</p>
    </header>

    <section class="container">
        <div class="struktur-wrapper">
            <div class="image-actions">
                <button class="btn-action" onclick="openModal()">
                    <i class="fas fa-search-plus"></i> Perbesar
                </button>
                <a href="assets/struktur.webp" download="Struktur-Organisasi-Ibnu-Taimiyyah" class="btn-action">
                    <i class="fas fa-download"></i> Download
                </a>
            </div>

            <div class="image-container" onclick="openModal()">
                <img src="assets/struktur.webp" alt="Struktur Organisasi" class="struktur-img" id="mainImg">
                <div class="image-overlay">
                    <i class="fas fa-expand"></i>
                    <span>Klik untuk memperbesar</span>
                </div>
            </div>
            
            <p class="image-caption">Bagan Struktur Organisasi Periode 2026/2027</p>
        </div>
    </section>
</main>

<div id="imageModal" class="modal" onclick="closeModal()">
    <span class="close-modal">×</span>
    <img class="modal-content" id="imgFull">
    <div id="caption">Struktur Organisasi (Fullscreen)</div>
</div>

<?php include 'components/footer.php'; ?>