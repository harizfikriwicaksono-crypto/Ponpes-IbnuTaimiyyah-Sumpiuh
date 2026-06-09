// Ambil elemen modal
const modal = document.getElementById("imageModal");
const mainImg = document.getElementById("mainImg");
const modalImg = document.getElementById("imgFull");

/**
 * Fungsi Membuka Modal Zoom
 */
function openModal() {
    modal.style.display = "block";
    modalImg.src = mainImg.src;
    // Mencegah scroll pada body saat modal buka
    document.body.style.overflow = "hidden";
}

/**
 * Fungsi Menutup Modal
 */
function closeModal() {
    modal.style.display = "none";
    // Mengembalikan scroll body
    document.body.style.overflow = "auto";
}

// Menutup modal dengan tombol ESC
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") {
        closeModal();
    }
});

// Loading state sederhana (opsional)
mainImg.onload = function() {
    console.log("Gambar Struktur Berhasil Dimuat");
};