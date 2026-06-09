// 1. PENGATURAN TANGGAL 3 GELOMBANG
const gelombang = [
    {
        nama: "Gelombang 1",
        mulai: new Date("May 1, 2026 08:00:00").getTime(),
        selesai: new Date("May 31, 2026 23:59:59").getTime()
    },
    {
        nama: "Gelombang 2",
        mulai: new Date("June 5, 2026 08:00:00").getTime(),
        selesai: new Date("June 30, 2026 23:59:59").getTime()
    },
    {
        nama: "Gelombang 3",
        mulai: new Date("July 5, 2026 08:00:00").getTime(),
        selesai: new Date("July 31, 2026 23:59:59").getTime()
    }
];

// 2. TIMELINE VISUAL
const jadwal = [
    { tahap: "Pendaftaran Gelombang 1", tanggal: "1 Mei - 31 Mei 2026", active: false },
    { tahap: "Pendaftaran Gelombang 2", tanggal: "5 Jun - 30 Jun 2026", active: false },
    { tahap: "Pendaftaran Gelombang 3", tanggal: "5 Jul - 31 Jul 2026", active: false },
    { tahap: "Tes Seleksi", tanggal: "10 Agustus 2026", active: false },
    { tahap: "Pengumuman", tanggal: "15 Agustus 2026", active: false }
];

// VARIABEL GLOBAL PENTING (Untuk melacak status dan nama gelombang)
let statusPendaftaran = "tutup"; 
let activeWaveName = ""; 

// 3. FUNGSI MERENDER JADWAL VISUAL
function renderTimeline() {
    const container = document.getElementById('timelineContainer');
    if (!container) return;
    
    container.innerHTML = jadwal.map(item => `
        <div class="timeline-item ${item.active ? 'active' : ''}">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <h4>${item.tahap}</h4>
                <p>${item.tanggal}</p>
            </div>
        </div>
    `).join('');
}

// 4. LOGIKA HITUNG MUNDUR & DETEKSI GELOMBANG
function checkStatusGelombang() {
    const now = new Date().getTime();
    let gelombangAktif = null;
    let gelombangBerikutnya = null;

    for (let i = 0; i < gelombang.length; i++) {
        if (now >= gelombang[i].mulai && now <= gelombang[i].selesai) {
            gelombangAktif = gelombang[i];
            break;
        } else if (now < gelombang[i].mulai) {
            gelombangBerikutnya = gelombang[i];
            break;
        }
    }

    const el = document.getElementById("countdown");
    if (!el) return;

    if (gelombangAktif) {
        statusPendaftaran = "buka";
        activeWaveName = gelombangAktif.nama; // Menyimpan nama "Gelombang X" yang sedang aktif
        
        const distance = gelombangAktif.selesai - now;
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        
        el.innerHTML = `Pendaftaran ${gelombangAktif.nama} Buka! Sisa Waktu: ${days} Hari ${hours} Jam`;
        
        jadwal.forEach(j => j.active = false);
        const currentJadwal = jadwal.find(j => j.tahap.includes(gelombangAktif.nama));
        if(currentJadwal) currentJadwal.active = true;

    } else if (gelombangBerikutnya) {
        statusPendaftaran = "tutup";
        activeWaveName = ""; // Kosongkan karena sedang tutup
        
        const distance = gelombangBerikutnya.mulai - now;
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        
        el.innerHTML = `Menuju ${gelombangBerikutnya.nama} dalam: ${days} Hari ${hours} Jam`;
        jadwal.forEach(j => j.active = false); 

    } else {
        statusPendaftaran = "selesai";
        activeWaveName = "";
        
        el.innerHTML = "SELURUH GELOMBANG PENDAFTARAN TELAH DITUTUP";
        jadwal.forEach(j => j.active = false);
    }

    renderTimeline();
}

// 5. JALANKAN SAAT HALAMAN DIMUAT
document.addEventListener('DOMContentLoaded', () => {
    checkStatusGelombang();
    setInterval(checkStatusGelombang, 60000); 

    // KONTROL TOMBOL DAFTAR
    const btnDaftar = document.getElementById('btnDaftar');
    if (btnDaftar) {
        btnDaftar.addEventListener('click', function(e) {
            // Cegah fungsi asli tautan (href) HTML agar kita bisa kontrol via JS
            e.preventDefault(); 
            
            if (statusPendaftaran === "tutup") {
                alert("Maaf, pendaftaran belum dibuka! Silakan tunggu sampai waktu gelombang dimulai.");
            } else if (statusPendaftaran === "selesai") {
                alert("Maaf, seluruh gelombang pendaftaran telah ditutup.");
            } else if (statusPendaftaran === "buka") {
                // JIKA BUKA: Arahkan ke daftar.php dengan MENYISIPKAN NAMA GELOMBANG DI URL
                window.location.href = "daftar.php?gelombang=" + encodeURIComponent(activeWaveName);
            }
        });
    }
});