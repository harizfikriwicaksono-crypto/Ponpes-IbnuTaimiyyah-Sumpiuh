const donationGrid = document.getElementById('donationGrid');

/**
 * Fungsi Render Semua Card Donasi
 * (Fungsi ini tidak banyak berubah, hanya menerima parameter 'data')
 */
function renderDonasi(data) {
    donationGrid.innerHTML = ""; // Bersihkan kontainer

    // Jika data kosong
    if (data.length === 0) {
        donationGrid.innerHTML = "<p style='text-align: center; grid-column: 1/-1;'>Belum ada program donasi yang aktif.</p>";
        return;
    }

    data.forEach((item) => {
        const card = document.createElement('div');
        card.className = 'donation-card';

        // Saya tambahkan loading="lazy" pada gambar sesuai saran optimasi sebelumnya
        card.innerHTML = `
            <div class="card-image-wrapper">
                <span class="badge">${item.tag}</span>
                <img src="${item.gambar}" alt="${item.judul}" class="card-image" loading="lazy">
            </div>
            <div class="card-content">
                <h3>${item.judul}</h3>
                <p>${item.deskripsi}</p>
                <button class="btn-donate" onclick="kirimDonasi('${item.judul}')">
                    <i class="fas fa-hand-holding-heart"></i> Kirim Donasi
                </button>
            </div>
        `;

        donationGrid.appendChild(card);
    });
}

/**
 * Fungsi Baru: Mengambil data dari MySQL melalui PHP
 */
async function loadDataDonasi() {
    try {
        // Tampilkan indikator loading sederhana saat menunggu data
        donationGrid.innerHTML = "<p style='text-align: center; grid-column: 1/-1;'>Memuat data program donasi...</p>";
        
        // Panggil file PHP (pastikan path-nya benar)
        const response = await fetch('get_donasi.php');
        
        if (!response.ok) throw new Error('Network response was not ok');
        
        // Ubah response menjadi JSON
        const data = await response.json();
        
        // Render data ke layar
        renderDonasi(data);
    } catch (error) {
        console.error("Gagal mengambil data donasi:", error);
        donationGrid.innerHTML = "<p style='text-align: center; color: red; grid-column: 1/-1;'>Maaf, gagal memuat data donasi. Silakan muat ulang halaman.</p>";
    }
}

/**
 * Fungsi Handler Klik Tombol Donasi
 */
/**
 * Fungsi Handler Klik Tombol Donasi
 */
function kirimDonasi(judul) {
    // Mengarahkan ke halaman konfirmasi dengan parameter URL (GET)
    window.location.href = `konfirmasi.php?program=${encodeURIComponent(judul)}`;
}

// Jalankan fungsi fetch data saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', loadDataDonasi);