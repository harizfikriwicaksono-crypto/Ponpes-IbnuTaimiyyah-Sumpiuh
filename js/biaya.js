let dataBiaya = {}; // Dikosongkan karena akan diisi oleh database

const display = document.getElementById('biayaDisplay');
const select = document.getElementById('programSelect');

function formatRupiah(angka) {
    return "Rp" + angka.toLocaleString('id-ID');
}

function createTable(title, items) {
    if (!items || items.length === 0) return '';
    let total = items.reduce((sum, i) => sum + i.harga, 0);
    let rows = items.map((it, idx) => {
        const isSPP = it.item.includes("SPP");
        return `
            <tr class="${isSPP ? 'highlight-spp' : ''}">
                <td>${idx + 1}</td>
                <td>${it.item}</td>
                <td style="text-align: right; font-weight: 600;">${formatRupiah(it.harga)}</td>
            </tr>
        `;
    }).join('');

    return `
        <div class="table-wrapper">
            <h3 class="program-title">${title}</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Biaya</th>
                        <th style="text-align: right;">Nominal</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
                <tfoot>
                    <tr class="row-total">
                        <td colspan="2">TOTAL ESTIMASI</td>
                        <td style="text-align: right;">${formatRupiah(total)}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
}

function render() {
    const val = select.value;
    
    // Jika data belum diload atau user belum memilih
    if (!val || Object.keys(dataBiaya).length === 0) {
        display.innerHTML = "";
        return;
    }

    display.innerHTML = "";
    
    if (val === "Ibtidaiyyah" || val === "TA") {
        display.className = "biaya-grid-split";
        if(dataBiaya[val]) {
            display.innerHTML += createTable(`Biaya ${val} Putra`, dataBiaya[val].putra);
            display.innerHTML += createTable(`Biaya ${val} Putri`, dataBiaya[val].putri);
        }
    } else if (val === "Mutawasithoh" || val === "Tsanawiyyah") {
        display.className = "biaya-grid-split";
        if(dataBiaya[val]) {
            display.innerHTML += createTable(`Biaya ${val} Laju`, dataBiaya[val].laju);
            display.innerHTML += createTable(`Biaya ${val} Asrama`, dataBiaya[val].asrama);
        }
    } else {
        display.className = "";
        if(dataBiaya[val]) {
            display.innerHTML = createTable(`Rincian Biaya ${val}`, dataBiaya[val]);
        }
    }
}

// Fungsi Fetch Database
async function loadData() {
    try {
        const response = await fetch('get_biaya.php');
        if (!response.ok) throw new Error('Network error');
        dataBiaya = await response.json();
        // Render ulang jika user sudah terlanjur memilih sebelum data tiba
        if(select.value) render(); 
    } catch (error) {
        console.error("Gagal mengambil data:", error);
    }
}

select.addEventListener('change', render);

document.addEventListener('DOMContentLoaded', () => {
    display.innerHTML = ""; 
    loadData(); // Panggil data dari MySQL saat halaman dimuat
});