// =========================================
// A. LOGIKA UTAMA: FETCH DATA RESEP MENGGUNAKAN JSON (AJAX)
// =========================================

const resepTableBody = document.querySelector('#resep-table tbody');

// Fungsi untuk mengambil data resep dari server (api_resep.php) dan menampilkannya
async function ambilDataResep() {
    // Pastikan kita berada di halaman index.php yang memiliki tabel
    if (!resepTableBody) {
        return; 
    }
    
    try {
        // Mengambil data dari endpoint JSON yang dibuat di PHP
        const response = await fetch('api_resep.php'); 
        
        if (!response.ok) {
            throw new Error(`Gagal mengambil data: ${response.status}`);
        }
        
        // Konversi respons JSON menjadi objek JavaScript
        const dataJson = await response.json(); 
        
        tampilkanDataDiTabel(dataJson.data);

    } catch (error) {
        console.error("Terjadi kesalahan saat mengambil data resep:", error);
        resepTableBody.innerHTML = '<tr><td colspan="4">Gagal memuat data resep.</td></tr>';
    }
}

// Fungsi untuk memanipulasi DOM dan mengisi tabel
function tampilkanDataDiTabel(resepData) {
    resepTableBody.innerHTML = ''; // Bersihkan tabel lama

    if (resepData.length === 0) {
        resepTableBody.innerHTML = '<tr><td colspan="4">Belum ada resep yang dicatat.</td></tr>';
        return;
    }

    resepData.forEach(resep => {
        const row = resepTableBody.insertRow();
        row.insertCell().textContent = resep.nama;
        row.insertCell().textContent = resep.kategori;
        // Tampilkan 50 karakter pertama Bahan-bahan
        row.insertCell().textContent = resep.bahan.substring(0, 50) + '...'; 
        
        // Tambahkan tombol Aksi (Edit/Hapus)
        row.insertCell().innerHTML = 
            `<a href='edit_resep.php?id=${resep.id}'>Edit</a> | ` +
            `<a href='crud.php?aksi=hapus&id=${resep.id}' onclick='return confirm("Yakin ingin menghapus resep ${resep.nama}?")'>Hapus</a>`;
    });
}


// =========================================
// B. LOGIKA VALIDASI FORM (Tahap 2)
// =========================================

const itemForm = document.getElementById('resep-form'); 

if (itemForm) {
    itemForm.addEventListener('submit', function(event) {
        // Cek input wajib (Nama, Bahan, Langkah)
        const nama = document.getElementById('nama').value.trim();
        const bahan = document.getElementById('bahan').value.trim();
        const langkah = document.getElementById('langkah').value.trim();

        if (nama === '' || bahan === '' || langkah === '') {
            event.preventDefault(); // Mencegah form dikirim ke server
            alert('Semua kolom wajib diisi (Nama Resep, Bahan, dan Langkah-langkah)!');
            // Anda bisa menggunakan DOM Manipulation di sini untuk menampilkan error yang lebih baik
        }
    });
}

// =========================================
// C. LOGIKA DARK MODE MENGGUNAKAN COOKIE (Tahap 5)
// =========================================

const body = document.body;
const darkModeToggle = document.getElementById('dark-mode-toggle');

// Helper Function: Mengatur Cookie
function setCookie(name, value, days) {
    let expires = "";
    if (days) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    // Path=/ memastikan cookie dapat diakses di seluruh situs
    document.cookie = name + "=" + (value || "") + expires + "; path=/"; 
}

// Helper Function: Mendapatkan nilai Cookie
function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for(let i=0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

// Fungsi utama untuk mengganti Mode
function toggleDarkMode() {
    body.classList.toggle('dark-mode');

    const isDarkMode = body.classList.contains('dark-mode');
    
    // Simpan status ke Cookie
    setCookie('pref_dark_mode', isDarkMode ? 'aktif' : 'nonaktif', 30); 

    // Perbarui teks tombol
    darkModeToggle.textContent = isDarkMode ? '☀️ Light Mode' : '🌙 Dark Mode';
}

// Cek Cookie saat halaman dimuat
function checkDarkModePreference() {
    if (!darkModeToggle) return; // Keluar jika tombol tidak ada di halaman ini
    
    const preference = getCookie('pref_dark_mode');
    if (preference === 'aktif') {
        body.classList.add('dark-mode');
        darkModeToggle.textContent = '☀️ Light Mode';
    } else {
        darkModeToggle.textContent = '🌙 Dark Mode';
    }
}

// Event Listeners dan Panggilan Awal
document.addEventListener('DOMContentLoaded', function() {
    // 1. Jalankan pengecekan Dark Mode
    checkDarkModePreference(); 
    
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', toggleDarkMode);
    }
    
    // 2. Jika di halaman index.php, ambil data resep menggunakan JSON/AJAX
    if (resepTableBody) {
        ambilDataResep(); 
    }
    // =========================================
// D. LOGIKA LIVE SEARCH
// =========================================

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const recipeCards = document.querySelectorAll('.recipe-card');
    const modalHtml = `
            <div id="meal-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);

    if (searchInput) {
        // Tambahkan event listener untuk mendeteksi setiap kali input berubah
        searchInput.addEventListener('keyup', function() {
            const searchTerm = searchInput.value.toLowerCase().trim();

            recipeCards.forEach(card => {
                // Ambil data-search (yang berisi nama dan kategori) dari atribut HTML
                const cardData = card.getAttribute('data-search');
                
                if (cardData.includes(searchTerm) || searchTerm === '') {
                    // Tampilkan kartu jika data cocok atau input kosong
                    card.style.display = 'block'; 
                } else {
                    // Sembunyikan kartu
                    card.style.display = 'none'; 
                }
            });
        });
    }

  // =========================================
// E. LOGIKA MEAL PLANNER INTERAKTIF (AJAX)
// =========================================

document.addEventListener('DOMContentLoaded', function() {
    // ... (kode dark mode dan lainnya) ...

    const plannerGrid = document.getElementById('meal-planner-grid');

if (plannerGrid) {
    // --- 1. SUNTIKKAN MODAL KE BODY (Modal HTML untuk pop-up) ---
    const modalHtml = `
        <div id="meal-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:1000; display: flex; justify-content: center; align-items: center;">
            <div style="background:white; padding:30px; width:400px; border-radius:10px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                <h4 style="margin-top:0;">Tambahkan Resep ke Jadwal</h4>
                <form id="add-meal-form">
                    <p id="meal-info" style="font-weight: bold; color: #3f51b5;"></p>
                    <input type="hidden" name="tanggal" id="modal-tanggal">
                    <input type="hidden" name="waktu_makan" id="modal-waktu-makan">
                    
                    <label for="select-resep" style="display: block; margin-top: 10px; margin-bottom: 5px;">Pilih Resep:</label>
                    <div id="resep-options-container">Memuat pilihan...</div> 
                    
                    <button type="submit" style="margin-top:20px; background-color: #4CAF50; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer;">Simpan Rencana</button>
                    <button type="button" id="close-modal-btn" style="margin-top:20px; background-color: #ccc; color: #333; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer;">Batal</button>
                </form>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Dapatkan elemen modal setelah disuntikkan ke DOM
    const mealModal = document.getElementById('meal-modal');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const resepOptionsContainer = document.getElementById('resep-options-container');

    // --- 2. EVENT LISTENER: KLIK TOMBOL '+ Tambah Resep' ---
    plannerGrid.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-meal-btn')) {
            const date = e.target.dataset.date;
            const mealTime = e.target.dataset.meal;

            // Isi data tersembunyi
            document.getElementById('modal-tanggal').value = date;
            document.getElementById('modal-waktu-makan').value = mealTime;
            document.getElementById('meal-info').textContent = `Untuk: ${e.target.parentNode.querySelector('p').textContent} ${date}`;

            // Muat daftar resep via AJAX dari modal_resep.php
            fetch('modal_resep.php')
                .then(response => {
                    // Cek jika status HTTP 404/500
                    if (!response.ok) { 
                        throw new Error('Gagal memuat modal_resep.php');
                    }
                    return response.text();
                })
                .then(html => {
                    resepOptionsContainer.innerHTML = html;
                    mealModal.style.display = 'flex'; // Tampilkan modal
                })
                .catch(error => {
                    console.error('AJAX Error:', error);
                    resepOptionsContainer.innerHTML = 'Gagal memuat daftar resep. Cek Console.';
                });
        }
    });

    // --- 3. EVENT LISTENER: TUTUP MODAL ---
    closeModalBtn.addEventListener('click', function() {
        mealModal.style.display = 'none';
    });
    
    // --- 4. EVENT LISTENER: SUBMIT FORM (AJAX ke tambah_rencana.php) ---
    document.getElementById('add-meal-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const resepId = document.getElementById('select-resep').value;
        const tanggal = document.getElementById('modal-tanggal').value;
        const waktuMakan = document.getElementById('modal-waktu-makan').value;
        
        if (!resepId) {
            alert("Pilih resep terlebih dahulu!");
            return;
        }

        // ... (Logika fetch ke tambah_rencana.php di sini) ...
        fetch('tambah_rencana.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                'resep_id': resepId,
                'tanggal': tanggal,
                'waktu_makan': waktuMakan
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Rencana berhasil disimpan!');
                mealModal.style.display = 'none';
                window.location.reload(); 
            } else {
                alert('Gagal: ' + data.message);
            }
        });
    });
}
});
});
});