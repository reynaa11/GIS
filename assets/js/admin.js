// Admin Panel functionality

let pickerMap;
let pickerMarker;

// Initialize admin panel
document.addEventListener('DOMContentLoaded', () => {
    setupAdminTabs();
    loadKategoriOptions();
    loadKondisiOptions();
    loadAdminData();
    setupAdminForm();
    setupLocationPicker();
});

// Authentication removed - no login required

// Setup admin tabs
function setupAdminTabs() {
    const tabLinks = document.querySelectorAll('.admin-menu a');
    const tabs = document.querySelectorAll('.admin-tab');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Remove active class from all
            tabLinks.forEach(l => l.classList.remove('active'));
            tabs.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked
            link.classList.add('active');
            const tabName = link.getAttribute('data-tab') + 'Tab';
            document.getElementById(tabName).classList.add('active');
        });
    });
}

// Load kategori options
async function loadKategoriOptions() {
    try {
        const response = await fetch('api/get_kategori.php');
        
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        
        const data = await response.json();
        
        // Check if response is an error
        if (data.error) {
            console.error('API Error:', data.error);
            alert('Error memuat kategori: ' + data.error);
            return;
        }
        
        // Check if data is array
        if (!Array.isArray(data)) {
            console.error('Invalid response format:', data);
            return;
        }
        
        const kategori = data;
        
        const selects = ['formKategori', 'adminFilterKategori'];
        selects.forEach(selectId => {
            const select = document.getElementById(selectId);
            if (select) {
                // Clear existing options except first one
                while (select.options.length > 1) {
                    select.remove(1);
                }
                
                kategori.forEach(kat => {
                    const option = document.createElement('option');
                    option.value = kat.id;
                    option.textContent = kat.nama_kategori;
                    select.appendChild(option);
                });
                
                console.log('Kategori loaded:', kategori.length, 'items');
            }
        });
    } catch (error) {
        console.error('Error loading kategori:', error);
        // Don't show alert, API will return fallback data
        // Try to load fallback data manually
        const selects = ['formKategori', 'adminFilterKategori'];
        const fallbackData = [
            {id: 1, nama_kategori: 'Jalan Desa'},
            {id: 2, nama_kategori: 'Jembatan'},
            {id: 3, nama_kategori: 'Pendidikan'},
            {id: 4, nama_kategori: 'Ibadah'},
            {id: 5, nama_kategori: 'Kesehatan'},
            {id: 6, nama_kategori: 'Fasilitas Sosial'},
            {id: 7, nama_kategori: 'Fasilitas Ekonomi'},
            {id: 8, nama_kategori: 'Rencana Pembangunan'}
        ];
        selects.forEach(selectId => {
            const select = document.getElementById(selectId);
            if (select) {
                while (select.options.length > 1) {
                    select.remove(1);
                }
                fallbackData.forEach(kat => {
                    const option = document.createElement('option');
                    option.value = kat.id;
                    option.textContent = kat.nama_kategori;
                    select.appendChild(option);
                });
            }
        });
    }
}

// Load kondisi options
async function loadKondisiOptions() {
    try {
        const response = await fetch('api/get_kondisi.php');
        
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        
        const data = await response.json();
        
        // Check if response is an error
        if (data.error) {
            console.error('API Error:', data.error);
            alert('Error memuat kondisi: ' + data.error);
            return;
        }
        
        // Check if data is array
        if (!Array.isArray(data)) {
            console.error('Invalid response format:', data);
            return;
        }
        
        const kondisi = data;
        
        const select = document.getElementById('formKondisi');
        if (select) {
            // Clear existing options except first one
            while (select.options.length > 1) {
                select.remove(1);
            }
            
            kondisi.forEach(kon => {
                const option = document.createElement('option');
                option.value = kon.id;
                option.textContent = kon.nama_kondisi;
                select.appendChild(option);
            });
            
            console.log('Kondisi loaded:', kondisi.length, 'items');
        }
    } catch (error) {
        console.error('Error loading kondisi:', error);
        // Don't show alert, API will return fallback data
        // Try to load fallback data manually
        const select = document.getElementById('formKondisi');
        if (select) {
            const fallbackData = [
                {id: 1, nama_kondisi: 'Baik'},
                {id: 2, nama_kondisi: 'Rusak Ringan'},
                {id: 3, nama_kondisi: 'Rusak Berat'},
                {id: 4, nama_kondisi: 'Butuh Perbaikan'}
            ];
            while (select.options.length > 1) {
                select.remove(1);
            }
            fallbackData.forEach(kon => {
                const option = document.createElement('option');
                option.value = kon.id;
                option.textContent = kon.nama_kondisi;
                select.appendChild(option);
            });
        }
    }
}

// Load admin data table
async function loadAdminData() {
    try {
        const response = await fetch('api/get_infrastruktur.php');
        const data = await response.json();
        
        const tbody = document.getElementById('adminTableBody');
        if (!tbody) return;
        
        if (data.features.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
            return;
        }
        
        tbody.innerHTML = data.features.map((feature, index) => {
            const props = feature.properties;
            return `
                <tr>
                    <td>${index + 1}</td>
                    <td>${props.nama}</td>
                    <td>${props.kategori}</td>
                    <td><span style="color: ${props.warna_kondisi};">${props.kondisi}</span></td>
                    <td>${feature.geometry.coordinates[1]}, ${feature.geometry.coordinates[0]}</td>
                    <td>
                        <button class="btn-action btn-edit" onclick="editData(${props.id})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn-action btn-delete" onclick="deleteData(${props.id})">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    } catch (error) {
        console.error('Error loading admin data:', error);
    }
}

// Edit data
async function editData(id) {
    try {
        const response = await fetch('api/get_infrastruktur.php');
        const data = await response.json();
        
        const feature = data.features.find(f => f.properties.id === id);
        if (!feature) return;
        
        const props = feature.properties;
        const coords = feature.geometry.coordinates;
        
        // Fill form
        document.getElementById('editId').value = id;
        document.getElementById('formNama').value = props.nama;
        document.getElementById('formKategori').value = props.kategori_id;
        document.getElementById('formKondisi').value = props.kondisi_id;
        document.getElementById('formLatitude').value = coords[1];
        document.getElementById('formLongitude').value = coords[0];
        document.getElementById('formAlamat').value = props.alamat || '';
        
        // Switch to add tab
        document.querySelector('.admin-menu a[data-tab="tambah"]').click();
    } catch (error) {
        console.error('Error loading data for edit:', error);
    }
}

// Delete data
async function deleteData(id) {
    if (!confirm('Yakin ingin menghapus data ini?')) return;
    
    try {
        const response = await fetch(`api/save_infrastruktur.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Data berhasil dihapus');
            loadAdminData();
        } else {
            alert('Error: ' + (data.error || 'Gagal menghapus data'));
        }
    } catch (error) {
        alert('Error: ' + error.message);
    }
}

// Setup admin form
function setupAdminForm() {
    const form = document.getElementById('tambahForm');
    const resetBtn = document.getElementById('resetForm');
    
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = {
                id: document.getElementById('editId').value || null,
                nama: document.getElementById('formNama').value,
                kategori_id: document.getElementById('formKategori').value,
                kondisi_id: document.getElementById('formKondisi').value,
                latitude: parseFloat(document.getElementById('formLatitude').value),
                longitude: parseFloat(document.getElementById('formLongitude').value),
                alamat: document.getElementById('formAlamat').value || null,
                deskripsi: null,
                pengelola: null,
                tahun_dibangun: null
            };
            
            // Save data
            try {
                const method = formData.id ? 'PUT' : 'POST';
                const response = await fetch('api/save_infrastruktur.php', {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                // Get response text first
                const responseText = await response.text();
                
                // Check if response is empty
                if (!responseText || responseText.trim() === '') {
                    throw new Error('Empty response from server');
                }
                
                // Try to parse JSON
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('Response text:', responseText);
                    throw new Error('Invalid JSON response: ' + parseError.message);
                }
                
                if (data.success) {
                    alert('Data berhasil disimpan!');
                    form.reset();
                    document.getElementById('editId').value = '';
                    loadAdminData();
                } else {
                    alert('Error: ' + (data.error || 'Gagal menyimpan data'));
                }
            } catch (error) {
                console.error('Save error:', error);
                alert('Error: ' + error.message);
            }
        });
    }
    
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            form.reset();
            document.getElementById('editId').value = '';
        });
    }
}

// Setup location picker
function setupLocationPicker() {
    const pickLocationBtn = document.getElementById('pickLocation');
    const locationPickerMap = document.getElementById('locationPickerMap');
    
    if (pickLocationBtn) {
        pickLocationBtn.addEventListener('click', () => {
            if (locationPickerMap.style.display === 'none') {
                locationPickerMap.style.display = 'block';
                initPickerMap();
            } else {
                locationPickerMap.style.display = 'none';
            }
        });
    }
}

// Initialize picker map
function initPickerMap() {
    if (pickerMap) return;
    
    const mapDiv = document.getElementById('pickerMap');
    pickerMap = L.map('pickerMap').setView([-6.72083, 110.62139], 14);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{s}/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(pickerMap);
    
    pickerMap.on('click', (e) => {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        document.getElementById('formLatitude').value = lat;
        document.getElementById('formLongitude').value = lng;
        
        if (pickerMarker) {
            pickerMap.removeLayer(pickerMarker);
        }
        
        pickerMarker = L.marker([lat, lng]).addTo(pickerMap);
    });
}

// Admin search
const adminSearch = document.getElementById('adminSearch');
if (adminSearch) {
    adminSearch.addEventListener('input', () => {
        // Implement search filtering
        loadAdminData();
    });
}

// Admin refresh
const adminRefresh = document.getElementById('adminRefresh');
if (adminRefresh) {
    adminRefresh.addEventListener('click', () => {
        loadAdminData();
    });
}

