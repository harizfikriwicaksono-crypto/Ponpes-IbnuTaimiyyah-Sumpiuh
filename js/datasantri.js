let dataSantri = {};
const tableDisplay = document.getElementById('tableDisplay');
const filterSelect = document.getElementById('programFilter');

// Fungsi Render Tabel (Sama persis dengan aslinya)
function createTableHTML(programName, data) {
    let totalSantri = 0;
    let html = `
        <div class="table-wrapper">
            <h3 class="program-title">${programName}</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nama Kelas</th>
                        <th style="text-align: right;">Jumlah Santri</th>
                    </tr>
                </thead>
                <tbody>
    `;

    data.forEach((item, index) => {
        totalSantri += item.jumlah;
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>Kelas ${item.kelas}</td>
                <td style="text-align: right; font-weight: 600;">${item.jumlah}</td>
            </tr>
        `;
    });

    html += `
                </tbody>
                <tfoot>
                    <tr class="row-total">
                        <td colspan="2">TOTAL KESELURUHAN</td>
                        <td style="text-align: right;">${totalSantri}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
    return html;
}

function updateDisplay() {
    const selected = filterSelect.value;
    tableDisplay.innerHTML = "";

    if (Object.keys(dataSantri).length === 0) {
        tableDisplay.innerHTML = "<p class='empty-msg'>Memuat data dari server...</p>";
        return;
    }

    if (selected === "Semua") {
        Object.keys(dataSantri).forEach(key => {
            tableDisplay.innerHTML += createTableHTML(key, dataSantri[key]);
        });
    } else if (dataSantri[selected]) {
        tableDisplay.innerHTML = createTableHTML(selected, dataSantri[selected]);
    } else {
        tableDisplay.innerHTML = "<p class='empty-msg'>Data program belum diinput.</p>";
    }
}

// Mengambil data dinamis dari PHP/MySQL
async function loadData() {
    try {
        const response = await fetch('get_datasantri.php');
        if (!response.ok) throw new Error('Gagal mengambil data');
        dataSantri = await response.json();
        updateDisplay();
    } catch (error) {
        console.error("Error:", error);
        tableDisplay.innerHTML = "<p class='empty-msg' style='color:red;'>Gagal memuat data santri.</p>";
    }
}

filterSelect.addEventListener('change', updateDisplay);
document.addEventListener('DOMContentLoaded', loadData);