let listKalender = []; // Dikosongkan karena akan diisi data dari database

const yearSelect = document.getElementById('yearSelect');
const calendarImg = document.getElementById('calendarImg');
const downloadBtn = document.getElementById('downloadBtn');
const calendarDesc = document.getElementById('calendarDesc');
const modal = document.getElementById('imageModal');
const modalImg = document.getElementById("imgFull");
const closeBtn = document.querySelector(".close-modal");

// 1. Ambil data dari MySQL melalui PHP
async function loadDataKalender() {
    try {
        const response = await fetch('get_kaldik.php');
        if (!response.ok) throw new Error('Gagal memuat data kalender');
        listKalender = await response.json();
        
        if (listKalender.length > 0) {
            initDropdown();
        } else {
            calendarDesc.innerText = "Belum ada data kalender pendidikan yang aktif.";
        }
    } catch (error) {
        console.error("Error:", error);
        calendarDesc.innerText = "Gagal mengambil data dari server.";
    }
}

// 2. Inisialisasi Dropdown (Sama persis dengan aslinya)
function initDropdown() {
    yearSelect.innerHTML = ""; // Bersihkan dropdown
    listKalender.forEach((item, index) => {
        let option = document.createElement('option');
        option.value = index;
        option.text = `Tahun Ajaran ${item.tahun}`;
        yearSelect.appendChild(option);
    });
    updateKalender(0); // Setel ke tahun ajaran pertama secara default
}

// 3. Fungsi Ganti Gambar (Sama persis dengan aslinya)
function updateKalender(index) {
    const data = listKalender[index];
    if (!data) return;
    
    calendarImg.style.opacity = '0.3';
    
    setTimeout(() => {
        calendarImg.src = data.gambar;
        downloadBtn.href = data.gambar;
        calendarDesc.innerText = data.deskripsi;
        calendarImg.style.opacity = '1';
    }, 300);
}

// 4. Fitur Modal Zoom & Event Listeners (Sama persis dengan aslinya)
calendarImg.onclick = function() {
    modal.style.display = "block";
    modalImg.src = this.src;
};

document.getElementById('zoomBtn').onclick = function() {
    calendarImg.click();
};

closeBtn.onclick = function() { 
    modal.style.display = "none";
};

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
};

yearSelect.addEventListener('change', (e) => {
    updateKalender(e.target.value);
});

// Jalankan pengambilan data beralih ke database saat halaman dimuat
document.addEventListener('DOMContentLoaded', loadDataKalender);