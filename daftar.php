<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Pendaftaran Baru";
$page_css = "daftar.css?v=" . time();
$page_js = "script.js";

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="container section">
    <section id="registration-section" class="registration-view active">
        <div class="registration-card">
            <div class="section-header center">
                <h2 class="section-title">Pendaftaran Santri Baru</h2>
                <p>Silakan lengkapi data calon santri dengan teliti.</p>
            </div>

            <div class="stepper-wrapper">
                <div class="stepper-item active" data-step="1"><div class="step-counter">1</div><p>Pribadi</p></div>
                <div class="stepper-item" data-step="2"><div class="step-counter">2</div><p>Wali</p></div>
                <div class="stepper-item" data-step="3"><div class="step-counter">3</div><p>Pendidikan</p></div>
                <div class="stepper-item" data-step="4"><div class="step-counter">4</div><p>Program</p></div>
                <div class="stepper-item" data-step="5"><div class="step-counter">5</div><p>Konfirmasi</p></div>
            </div>

            <form id="multiStepForm" class="mt-4" method="POST" action="proses_daftar.php" enctype="multipart/form-data">
                <!-- TAMBAHKAN KODE INI UNTUK MENANGKAP GELOMBANG -->
                <input type="hidden" name="gelombang" value="<?php echo isset($_GET['gelombang']) ? htmlspecialchars($_GET['gelombang']) : 'Jalur Khusus/Tidak Diketahui'; ?>">
                
                <div class="form-step active" id="step-1">
                    <div class="form-grid">
                        <div class="input-box">
                            <label>NAMA LENGKAP</label>
                            <input type="text" name="nama" placeholder="Sesuai Akta dan Kartu Keluarga" required>
                        </div>
                        <div class="input-box">
                            <label>NOMOR INDUK KEPENDUDUKAN (NIK)</label>
                            <input type="text" pattern= "[0-9]{16}" maxlength="16" name="nik" placeholder="16 digit" required>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="input-box">
                            <label>TEMPAT LAHIR</label>
                            <input type="text" name="tempat_lahir" placeholder="Kota/Kabupaten" required>
                        </div>
                        <div class="input-box">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" required>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="input-box">
                            <label>ALAMAT</label>
                            <input type="text" name="alamat" placeholder="Kota/Kabupaten" required>
                        </div>
                        <div class="input-box">
                            <label>Jenis Kelamin</label>
                            <div class="gender-selection">
                                <label class="gender-card">
                                    <input type="radio" name="gender" value="Ikhwan" checked>
                                    <div class="gender-box">Ikhwan<br><small>(Laki-laki)</small></div>
                                </label>
                                <label class="gender-card">
                                    <input type="radio" name="gender" value="Akhwat">
                                    <div class="gender-box">Akhwat<br><small>(Perempuan)</small></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="input-box">
                            <label>NO. WHATSAPP</label>
                            <input type="tel" name="hp" placeholder="11-13 digit" required>
                        </div>
                        <div class="input-box">
                            <label>EMAIL</label>
                            <input type="email" name="email" placeholder="fulan@gmail.com" required>
                        </div>
                    </div>
                </div>

                <div class="form-step" id="step-2">
                    <div class="form-grid">
                        <div class="input-box">
                            <label>Nama Ayah</label>
                            <input type="text" name="nama_ayah" placeholder="Nama Lengkap Ayah" required>
                        </div>
                        <div class="input-box">
                            <label>Nama Ibu</label>
                            <input type="text" name="nama_ibu" placeholder="Nama Lengkap Ibu" required>
                        </div>
                    </div>
                    <div class="input-box">
                        <label>Pekerjaan Orang Tua</label>
                        <input type="text" name="pekerjaan" placeholder="Pekerjaan Ayah/Ibu" required>
                    </div>
                    <div class="input-box">
                        <label>No. WA Orang Tua / Wali</label>
                        <input type="tel" name="hp_wali" placeholder="11-13 digit" required>
                    </div>
                </div>

                <div class="form-step" id="step-3">
                    <div class="input-box">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" placeholder="Nama Sekolah" required>
                    </div>
                    <div class="form-grid">
                        <div class="input-box">
                            <label>Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" min="2010" max="<?php echo date('Y') + 1; ?>" placeholder="20xx" required>
                        </div>
                        <div class="input-box">
                            <label>Nilai Rata-rata Ijazah</label>
                            <input type="number" step="0.01" name="nilai" placeholder="95.95" required>
                        </div>
                    </div>
                    <div class="input-box">
                        <label>Upload Berkas (PDF/JPG)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="file_ijazah[]" id="fileIjazah" accept=".pdf, .jpg, .jpeg, .png" multiple required>
                            <div class="file-drop-area">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p id="fileNameDisplay">Tarik file ke sini atau klik untuk pilih</p>
                                <span class="file-info">Maksimal 2MB per file (PDF atau Gambar)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-step" id="step-4">
                    <div class="input-box">
                        <i class="fas fa-graduation-cap"></i>
                        <label>Pilihan Program Pendidikan</label>
                        <select id="program-select" name="program" class="modern-select" required>
                           <option value="" disabled selected>Pilih Program...</option> 
                        </select>
                    </div>
                    <div class="input-box">
                        <label>Riwayat Penyakit</label>
                        <textarea name="penyakit" rows="3" placeholder="Tulis '-' jika tidak ada"></textarea>
                    </div>
                </div>

                <div class="form-step" id="step-5">
                    <div class="summary-card" id="summary-data"></div>
                    <div class="agreement">
                        <input type="checkbox" id="agree" name="agree" value="1" required>
                        <label for="agree">Saya menjamin kebenaran data yang saya masukkan.</label>
                    </div>
                </div>

                <div class="form-navigation mt-4">
                    <button type="button" id="btnPrev" class="btn-outline-dark" style="display:none;">Kembali</button>
                    <button type="button" id="btnNext" class="btn-primary-modern">Lanjut</button>
                    <button type="submit" id="btnSubmit" class="btn-primary-modern" style="display:none;">Kirim Pendaftaran</button>
                </div>
            </form>
        </div>
    </section>
</main>

<div id="toast" class="custom-toast"></div>
<div id="loader" class="loader-bg"><div class="spinner-modern"></div></div>

<div id="confirmPopup" class="popup-overlay">
    <div class="popup-content">
        <div class="popup-icon"><i class="fas fa-file-contract"></i></div>
        <h3>PERSYARATAN DAN KETENTUAN PENYERAHAN HAK ASUH DAN WEWENANG SANTRI</h3>
        <div class="popup-scroll-area">
            <div class="terms-text">
                <h4>A. Ketentuan Umum</h4>
                <p>1. Orang tua/wali dengan ini menyerahkan hak pengasuhan sementara kepada pihak pondok pesantren selama santri terdaftar aktif sebagai peserta didik.</p>
                <p>2. Penyerahan hak asuh ini bersifat terbatas, hanya mencakup kegiatan pendidikan, pembinaan, dan kehidupan sehari-hari di lingkungan pondok.</p>
                <p>3. Hak asuh tidak menghilangkan hubungan hukum antara santri dengan orang tua/wali kandung.</p>
                <h4>B. Ruang Lingkup Wewenang Pondok</h4>
                <p>Pondok pesantren berhak untuk:</p>
                <p>1. Mengatur kegiatan harian santri (ibadah, belajar, istirahat, dan kegiatan lainnya).</p>
                <p>2. Menegakkan peraturan dan tata tertib pondok, termasuk pemberian sanksi edukatif.</p>
                <p>3. Mengambil tindakan cepat dalam kondisi darurat (sakit, kecelakaan, atau kondisi lain yang memerlukan penanganan segera).</p>
                <p>4. Membatasi komunikasi dan kunjungan demi kepentingan pembinaan.</p>
                <p>5. Menentukan kebijakan disiplin, keamanan, dan ketertiban di lingkungan pondok.</p>
                <h4>C. Kewajiban Orang Tua/Wali</h4>
                <p>1. Memberikan data yang jujur dan lengkap terkait kondisi santri (kesehatan, riwayat penyakit, psikologis, dll).</p>
                <p>2. Mematuhi seluruh peraturan pondok tanpa pengecualian.</p>
                <p>3. Tidak mencampuri kebijakan internal pondok secara sepihak.</p>
                <p>4. Siap bekerja sama jika terjadi pelanggaran atau masalah yang melibatkan santri.</p>
                <p>5. Menanggung biaya pendidikan, kesehatan, dan kebutuhan lain sesuai ketentuan pondok.</p>
                <h4>D. Kewajiban dan Hak Santri</h4>
                <p>1. Wajib menaati seluruh peraturan pondok.</p>
                <p>2. Wajib mengikuti seluruh kegiatan yang telah ditetapkan.</p>
                <p>3. Berhak mendapatkan pendidikan, pembinaan, dan perlindungan selama di pondok.</p>
                <p>4. Dilarang melakukan pelanggaran yang bertentangan dengan syariat, hukum, maupun aturan pondok.</p>
                <h4>E. Ketentuan Kesehatan dan Darurat</h4>
                <p>1. Orang tua/wali memberikan izin kepada pondok untuk mengambil tindakan medis darurat apabila diperlukan.</p>
                <p>2. Segala biaya yang timbul akibat penanganan medis menjadi tanggung jawab orang tua/wali.</p>
                <p>3. Pondok wajib segera menginformasikan kondisi darurat kepada orang tua/wali.</p>
                <h4>F. Pelanggaran dan Sanksi</h4>
                <p>1. Santri yang melanggar aturan akan dikenakan sanksi sesuai tingkat pelanggaran.</p>
                <p>2. Dalam kasus berat, pondok berhak memberikan skorsing atau mengembalikan santri kepada orang tua/wali.</p>
                <p>3. Keputusan pondok bersifat mengikat dan harus dihormati.</p>
                <h4>G. Batasan Tanggung Jawab Pondok</h4>
                <p>1. Pondok bertanggung jawab selama santri berada dalam pengawasan dan lingkungan pondok.</p>
                <p>2. Pondok tidak bertanggung jawab atas kejadian di luar pengawasan resmi atau akibat pelanggaran santri sendiri.</p>
                <h4>H. Pernyataan Persetujuan</h4>
                <p>Dengan mengklik "Ya, Saya Setuju", orang tua/wali menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan serta menyerahkan hak pengasuhan sementara kepada pondok.</p>
                <h4>I. Penutup</h4>
                <p>Ketentuan ini berlaku sejak santri resmi terdaftar dan berakhir setelah masa pendidikan selesai.</p>
            </div>
        </div>
        <div class="popup-btns">
            <button type="button" id="cancelSend" class="btn-outline-dark">Periksa Lagi</button>
            <button type="button" id="finalConfirm" class="btn-primary-modern">Ya, Saya Setuju</button>
        </div>
    </div>
</div>

<div id="successPopup" class="popup-overlay">
    <div class="popup-content success-card">
        <div class="success-checkmark">
            <div class="check-icon">
                <span class="icon-line line-tip"></span>
                <span class="icon-line line-long"></span>
                <div class="icon-circle"></div>
                <div class="icon-fix"></div>
            </div>
        </div>
        <h3>Pendaftaran Berhasil!</h3>
        <p>Data santri telah kami terima. Silakan tunggu konfirmasi selanjutnya melalui WhatsApp.</p>
        <div class="popup-btns">
            <button type="button" onclick="closeSuccess()" class="btn-primary-modern" style="width: 100%;">Tutup</button>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>