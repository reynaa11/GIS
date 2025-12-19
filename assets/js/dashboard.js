// Dashboard functionality

let kategoriChart, kondisiChart;

// Load statistics
async function loadStatistics() {
    try {
        const response = await fetch('api/get_statistik.php');
        
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        
        const responseText = await response.text();
        
        if (!responseText || responseText.trim() === '') {
            throw new Error('Empty response from server');
        }
        
        let data;
        try {
            data = JSON.parse(responseText);
        } catch (parseError) {
            console.error('Response text:', responseText);
            throw new Error('Invalid JSON response: ' + parseError.message);
        }
        
        // Check if data has error
        if (data.error) {
            console.error('API Error:', data.error);
            // Use default/empty data
            data = {
                total_fasilitas: 0,
                kategori_stats: [],
                kondisi_stats: [],
                riwayat_pembaruan: []
            };
        }
        
        // Update stat cards
        document.getElementById('totalFasilitas').textContent = data.total_fasilitas || 0;
        document.getElementById('totalKategori').textContent = (data.kategori_stats && data.kategori_stats.length) || 0;
        
        // Count kondisi
        const baik = data.kondisi_stats ? data.kondisi_stats.find(k => k.nama_kondisi === 'Baik') : null;
        const rusak = data.kondisi_stats ? data.kondisi_stats.filter(k => 
            k.nama_kondisi.includes('Rusak') || k.nama_kondisi === 'Butuh Perbaikan'
        ).reduce((sum, k) => sum + parseInt(k.jumlah || 0), 0) : 0;
        
        document.getElementById('totalBaik').textContent = baik ? (baik.jumlah || 0) : 0;
        document.getElementById('totalRusak').textContent = rusak || 0;
        
        // Create charts
        if (data.kategori_stats && data.kategori_stats.length > 0) {
            createKategoriChart(data.kategori_stats);
        } else {
            createKategoriChart([]);
        }
        
        if (data.kondisi_stats && data.kondisi_stats.length > 0) {
            createKondisiChart(data.kondisi_stats);
        } else {
            createKondisiChart([]);
        }
        
        // Load riwayat
        loadRiwayat(data.riwayat_pembaruan || []);
        
    } catch (error) {
        console.error('Error loading statistics:', error);
        // Set default values
        document.getElementById('totalFasilitas').textContent = '0';
        document.getElementById('totalKategori').textContent = '0';
        document.getElementById('totalBaik').textContent = '0';
        document.getElementById('totalRusak').textContent = '0';
        createKategoriChart([]);
        createKondisiChart([]);
        loadRiwayat([]);
    }
}

// Create kategori chart
function createKategoriChart(data) {
    const ctx = document.getElementById('kategoriChart');
    if (!ctx) return;
    
    if (kategoriChart) {
        kategoriChart.destroy();
    }
    
    if (!data || data.length === 0) {
        kategoriChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Belum ada data'],
                datasets: [{
                    data: [1],
                    backgroundColor: ['#e0e0e0']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        return;
    }
    
    kategoriChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.map(d => d.nama_kategori || 'Unknown'),
            datasets: [{
                data: data.map(d => parseInt(d.jumlah || 0)),
                backgroundColor: data.map(d => d.warna || '#667eea')
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// Create kondisi chart
function createKondisiChart(data) {
    const ctx = document.getElementById('kondisiChart');
    if (!ctx) return;
    
    if (kondisiChart) {
        kondisiChart.destroy();
    }
    
    if (!data || data.length === 0) {
        kondisiChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Belum ada data'],
                datasets: [{
                    label: 'Jumlah Fasilitas',
                    data: [0],
                    backgroundColor: ['#e0e0e0']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        return;
    }
    
    kondisiChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.map(d => d.nama_kondisi || 'Unknown'),
            datasets: [{
                label: 'Jumlah Fasilitas',
                data: data.map(d => parseInt(d.jumlah || 0)),
                backgroundColor: data.map(d => d.warna || '#667eea')
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

// Load riwayat table
function loadRiwayat(riwayat) {
    const tbody = document.getElementById('riwayatBody');
    if (!tbody) return;
    
    if (riwayat.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center">Tidak ada riwayat</td></tr>';
        return;
    }
    
    tbody.innerHTML = riwayat.map(r => `
        <tr>
            <td>${formatDate(r.created_at)}</td>
            <td>${r.nama_infrastruktur || '-'}</td>
            <td>${r.perubahan || '-'}</td>
            <td>${r.admin_nama || 'System'}</td>
        </tr>
    `).join('');
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', () => {
    loadStatistics();
    
    // Refresh every 5 minutes
    setInterval(loadStatistics, 300000);
});

