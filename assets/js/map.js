// Map Configuration
let map;
let markers = [];
let boundaryLayer = null; // Layer untuk batas wilayah
let markerLayers = {
    road: L.layerGroup(),
    bridge: L.layerGroup(),
    facility: L.layerGroup(),
    social: L.layerGroup(),
    plan: L.layerGroup()
};

// Icon configurations
const iconConfigs = {
    'Jalan Desa': { icon: 'road', color: '#FF6B6B' },
    'Jembatan': { icon: 'bridge', color: '#4ECDC4' },
    'Pendidikan': { icon: 'school', color: '#45B7D1' },
    'Ibadah': { icon: 'mosque', color: '#96CEB4' },
    'Kesehatan': { icon: 'hospital', color: '#FFEAA7' },
    'Fasilitas Sosial': { icon: 'community', color: '#DDA0DD' },
    'Fasilitas Ekonomi': { icon: 'shop', color: '#FFA07A' },
    'Rencana Pembangunan': { icon: 'plan', color: '#98D8C8' }
};

// Initialize Map
function initMap() {
    try {
        const mapElement = document.getElementById('map');
        if (!mapElement) {
            console.error('Element #map tidak ditemukan');
            return;
        }
        
        if (typeof L === 'undefined') {
            console.error('Leaflet library tidak ter-load');
            return;
        }
        
        // Ensure map container has dimensions
        const mapContainer = document.getElementById('map');
        const computedStyle = window.getComputedStyle(mapContainer);
        const height = computedStyle.height || mapContainer.offsetHeight;
        
        if (!height || height === '0px' || mapContainer.offsetHeight === 0) {
            console.warn('Map container has no height, setting default');
            mapContainer.style.height = 'calc(100vh - 70px)';
            mapContainer.style.minHeight = '500px';
        }
        
        console.log('Map container dimensions:', mapContainer.offsetWidth, 'x', mapContainer.offsetHeight);
        
        // Center on Desa Kedungmutih
        map = L.map('map', {
            preferCanvas: false,
            zoomControl: true
        }).setView([-6.72083, 110.62139], 14);
        
        console.log('Map instance created');
        
        // Add OpenStreetMap tiles - try different URL format
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
            subdomains: ['a', 'b', 'c'],
            crossOrigin: true,
            detectRetina: false
        });
        
        osmLayer.addTo(map);
        console.log('Tile layer added to map');
        
        // Listen for tile events
        let tilesLoaded = 0;
        let tilesError = 0;
        
        osmLayer.on('tileload', function(e) {
            tilesLoaded++;
            if (tilesLoaded === 1) {
                console.log('First tile loaded successfully!');
            }
        });
        
        osmLayer.on('tileerror', function(error, tile) {
            tilesError++;
            console.error('Tile error:', error, 'URL:', tile.src);
            
            if (tilesError > 10 && tilesLoaded === 0) {
                console.warn('Many tile errors, checking network connection...');
                // Try alternative provider
                const altLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19,
                    crossOrigin: true
                });
                map.removeLayer(osmLayer);
                altLayer.addTo(map);
                console.log('Switched to alternative tile provider');
            }
        });
        
        // Force map to refresh and trigger tile loading
        setTimeout(function() {
            if (map) {
                console.log('Invalidating map size...');
                map.invalidateSize();
                // Trigger a small pan to force tile reload
                map.panBy([1, 1]);
                setTimeout(function() {
                    map.panBy([-1, -1]);
                }, 100);
                console.log('Map refreshed');
            }
        }, 100);
        
        // Additional refresh after container is fully rendered
        setTimeout(function() {
            if (map) {
                map.invalidateSize();
                map.setView([-6.72083, 110.62139], 14);
                console.log('Map view reset after delay');
            }
        }, 500);
        
        // Also invalidate on window resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (map) {
                    map.invalidateSize();
                }
            }, 100);
        });
        
        // Add all marker layers to map
        Object.values(markerLayers).forEach(layer => {
            map.addLayer(layer);
        });
        
        // Load batas wilayah
        loadBatasWilayah();
        
        // Hide loading message
        const loadingMsg = document.getElementById('mapLoading');
        if (loadingMsg) {
            loadingMsg.style.display = 'none';
        }
        
        // Load infrastructure data
        loadInfrastruktur();
        
        console.log('Map initialized successfully');
    } catch (error) {
        console.error('Error initializing map:', error);
        const loadingMsg = document.getElementById('mapLoading');
        if (loadingMsg) {
            loadingMsg.innerHTML = '<p style="color: red;"><i class="fas fa-exclamation-triangle"></i> Error memuat peta: ' + error.message + '</p>';
        }
    }
}

// Create custom icon
function createIcon(kategori, warna) {
    return L.divIcon({
        className: 'custom-marker',
        html: `<div style="background-color: ${warna}; width: 30px; height: 30px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">
                <div style="transform: rotate(45deg); color: white; text-align: center; line-height: 26px; font-size: 14px;">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
              </div>`,
        iconSize: [30, 30],
        iconAnchor: [15, 30],
        popupAnchor: [0, -30]
    });
}

// Load infrastructure data
function loadInfrastruktur(kategori = null, kondisi = null, search = null) {
    let url = 'api/get_infrastruktur.php?';
    const params = new URLSearchParams();
    
    if (kategori) params.append('kategori', kategori);
    if (kondisi) params.append('kondisi', kondisi);
    if (search) params.append('search', search);
    
    url += params.toString();
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            // Clear existing markers
            clearMarkers();
            
            // Add markers
            data.features.forEach(feature => {
                addMarker(feature);
            });
        })
        .catch(error => {
            console.error('Error loading data:', error);
        });
}

// Add marker to map
function addMarker(feature) {
    const props = feature.properties;
    const coords = feature.geometry.coordinates;
    
    // Determine layer based on category
    let layerType = 'facility';
    if (props.kategori === 'Jalan Desa') layerType = 'road';
    else if (props.kategori === 'Jembatan') layerType = 'bridge';
    else if (['Fasilitas Sosial', 'Fasilitas Ekonomi'].includes(props.kategori)) layerType = 'social';
    else if (props.kategori === 'Rencana Pembangunan') layerType = 'plan';
    
    const icon = createIcon(props.kategori, props.warna_kategori);
    
    const marker = L.marker([coords[1], coords[0]], { icon: icon })
        .addTo(markerLayers[layerType])
        .bindPopup(createPopupContent(props));
    
    marker.on('click', function() {
        showInfoPanel(props, coords);
    });
    
    markers.push(marker);
}

// Create popup content
function createPopupContent(props) {
    return `
        <div style="min-width: 200px;">
            <h3 style="margin: 0 0 10px 0; color: #667eea;">${props.nama}</h3>
            <p style="margin: 5px 0;"><strong>Kategori:</strong> ${props.kategori}</p>
            <p style="margin: 5px 0;"><strong>Kondisi:</strong> 
                <span style="color: ${props.warna_kondisi};">${props.kondisi}</span>
            </p>
            ${props.alamat ? `<p style="margin: 5px 0;"><strong>Alamat:</strong> ${props.alamat}</p>` : ''}
            ${props.pengelola ? `<p style="margin: 5px 0;"><strong>Pengelola:</strong> ${props.pengelola}</p>` : ''}
        </div>
    `;
}

// Show info panel
function showInfoPanel(props, coords) {
    const panel = document.getElementById('infoPanel');
    const content = document.getElementById('infoContent');
    
    let fotoHtml = '';
    if (props.foto) {
        fotoHtml = `<img src="${props.foto}" alt="${props.nama}" style="width: 100%; border-radius: 5px; margin-top: 10px;">`;
    }
    
    content.innerHTML = `
        <h3>${props.nama}</h3>
        <p><strong>Kategori:</strong> 
            <span class="info-badge" style="background: ${props.warna_kategori}; color: white;">
                ${props.kategori}
            </span>
        </p>
        <p><strong>Kondisi:</strong> 
            <span class="info-badge" style="background: ${props.warna_kondisi}; color: white;">
                ${props.kondisi}
            </span>
        </p>
        ${props.deskripsi ? `<p><strong>Deskripsi:</strong><br>${props.deskripsi}</p>` : ''}
        ${props.alamat ? `<p><strong>Alamat:</strong><br>${props.alamat}</p>` : ''}
        ${props.pengelola ? `<p><strong>Pengelola:</strong> ${props.pengelola}</p>` : ''}
        ${props.tahun_dibangun ? `<p><strong>Tahun Dibangun:</strong> ${props.tahun_dibangun}</p>` : ''}
        <p><strong>Koordinat:</strong><br>
            Lat: ${coords ? coords[1].toFixed(6) : 'N/A'}<br>
            Lng: ${coords ? coords[0].toFixed(6) : 'N/A'}
        </p>
        ${fotoHtml}
    `;
    
    panel.style.display = 'block';
}

// Clear all markers
function clearMarkers() {
    markers.forEach(marker => {
        map.removeLayer(marker);
    });
    markers = [];
    Object.values(markerLayers).forEach(layer => {
        layer.clearLayers();
    });
}

// Load batas wilayah
function loadBatasWilayah() {
    fetch('data/batas_kedungmutih.geojson')
        .then(response => response.json())
        .then(data => {
            if (boundaryLayer) {
                map.removeLayer(boundaryLayer);
            }
            
            boundaryLayer = L.geoJSON(data, {
                style: {
                    color: '#FF6B6B',
                    weight: 3,
                    opacity: 0.8,
                    fillColor: '#FF6B6B',
                    fillOpacity: 0.2
                },
                onEachFeature: function(feature, layer) {
                    if (feature.properties) {
                        const props = feature.properties;
                        const popupContent = `
                            <strong>${props.name || 'Batas Wilayah'}</strong><br>
                            ${props.kecamatan ? 'Kecamatan: ' + props.kecamatan + '<br>' : ''}
                            ${props.kabupaten ? 'Kabupaten: ' + props.kabupaten + '<br>' : ''}
                            ${props.luas ? 'Luas: ' + props.luas : ''}
                        `;
                        layer.bindPopup(popupContent);
                    }
                }
            }).addTo(map);
            
            // Fit map to boundary (optional - comment out if you want to keep current zoom)
            // map.fitBounds(boundaryLayer.getBounds(), {
            //     padding: [50, 50]
            // });
            
            console.log('Batas wilayah loaded');
        })
        .catch(error => {
            console.error('Error loading batas wilayah:', error);
        });
}

// Toggle batas wilayah visibility
function toggleBatasWilayah(visible) {
    if (!boundaryLayer) {
        loadBatasWilayah();
        return;
    }
    
    if (visible) {
        map.addLayer(boundaryLayer);
    } else {
        map.removeLayer(boundaryLayer);
    }
}

// Toggle layer visibility
function toggleLayer(layerName, visible) {
    if (visible) {
        map.addLayer(markerLayers[layerName]);
    } else {
        map.removeLayer(markerLayers[layerName]);
    }
}

// Initialize map when DOM and Leaflet are ready
function initializeMapWhenReady() {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', checkAndInitMap);
    } else {
        checkAndInitMap();
    }
}

function checkAndInitMap() {
    // Check if Leaflet is loaded
    if (typeof L === 'undefined') {
        console.log('Menunggu Leaflet library...');
        setTimeout(checkAndInitMap, 100);
        return;
    }
    
    // Check if map element exists
    const mapElement = document.getElementById('map');
    if (!mapElement) {
        console.log('Menunggu element #map...');
        setTimeout(checkAndInitMap, 100);
        return;
    }
    
    // Ensure map element has dimensions before initializing
    if (mapElement.offsetHeight === 0 || mapElement.offsetWidth === 0) {
        console.log('Menunggu map container dimensions...');
        setTimeout(checkAndInitMap, 100);
        return;
    }
    
    // Initialize map
    initMap();
}

// Start initialization
initializeMapWhenReady();

