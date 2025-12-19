// Global App Functions

// Authentication removed - no login required

// Setup search functionality
function setupSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    
    if (searchBtn) {
        searchBtn.addEventListener('click', () => {
            const search = searchInput?.value || '';
            if (typeof loadInfrastruktur === 'function') {
                loadInfrastruktur(null, null, search);
            }
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                searchBtn?.click();
            }
        });
    }
}

// Setup filters
async function setupFilters() {
    // Load kategori
    try {
        const response = await fetch('api/get_kategori.php');
        const kategori = await response.json();
        
        const filterKategori = document.getElementById('filterKategori');
        if (filterKategori) {
            kategori.forEach(kat => {
                const option = document.createElement('option');
                option.value = kat.id;
                option.textContent = kat.nama_kategori;
                filterKategori.appendChild(option);
            });
            
            filterKategori.addEventListener('change', () => {
                applyFilters();
            });
        }
    } catch (error) {
        console.error('Error loading kategori:', error);
    }
    
    // Load kondisi
    try {
        const response = await fetch('api/get_kondisi.php');
        const kondisi = await response.json();
        
        const filterKondisi = document.getElementById('filterKondisi');
        if (filterKondisi) {
            kondisi.forEach(kon => {
                const option = document.createElement('option');
                option.value = kon.id;
                option.textContent = kon.nama_kondisi;
                filterKondisi.appendChild(option);
            });
            
            filterKondisi.addEventListener('change', () => {
                applyFilters();
            });
        }
    } catch (error) {
        console.error('Error loading kondisi:', error);
    }
    
    // Reset filter
    const resetFilter = document.getElementById('resetFilter');
    if (resetFilter) {
        resetFilter.addEventListener('click', () => {
            document.getElementById('filterKategori').value = '';
            document.getElementById('filterKondisi').value = '';
            document.getElementById('searchInput').value = '';
            if (typeof loadInfrastruktur === 'function') {
                loadInfrastruktur();
            }
        });
    }
}

// Apply filters
function applyFilters() {
    const kategori = document.getElementById('filterKategori')?.value || null;
    const kondisi = document.getElementById('filterKondisi')?.value || null;
    const search = document.getElementById('searchInput')?.value || null;
    
    if (typeof loadInfrastruktur === 'function') {
        loadInfrastruktur(kategori, kondisi, search);
    }
}

// Setup layer controls
function setupLayerControls() {
    // Batas wilayah control
    const boundaryCheckbox = document.getElementById('layerBoundary');
    if (boundaryCheckbox) {
        boundaryCheckbox.addEventListener('change', () => {
            if (typeof toggleBatasWilayah === 'function') {
                toggleBatasWilayah(boundaryCheckbox.checked);
            }
        });
    }
    
    // Other layer controls
    const layers = {
        'layerRoad': 'road',
        'layerBridge': 'bridge',
        'layerFacility': 'facility',
        'layerSocial': 'social',
        'layerPlan': 'plan'
    };
    
    Object.keys(layers).forEach(layerId => {
        const checkbox = document.getElementById(layerId);
        if (checkbox) {
            checkbox.addEventListener('change', () => {
                if (typeof toggleLayer === 'function') {
                    toggleLayer(layers[layerId], checkbox.checked);
                }
            });
        }
    });
}

// Setup export
function setupExport() {
    const exportPDF = document.getElementById('exportPDF');
    const exportExcel = document.getElementById('exportExcel');
    
    if (exportPDF) {
        exportPDF.addEventListener('click', () => {
            window.open('api/export_pdf.php', '_blank');
        });
    }
    
    if (exportExcel) {
        exportExcel.addEventListener('click', () => {
            window.location.href = 'api/export_excel.php';
        });
    }
}

// Close info panel
function setupInfoPanel() {
    const closeInfo = document.getElementById('closeInfo');
    if (closeInfo) {
        closeInfo.addEventListener('click', () => {
            const panel = document.getElementById('infoPanel');
            if (panel) panel.style.display = 'none';
        });
    }
}

// Initialize app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    setupSearch();
    setupFilters();
    setupLayerControls();
    setupExport();
    setupInfoPanel();
});

