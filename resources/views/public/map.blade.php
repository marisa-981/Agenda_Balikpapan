@extends('layouts.app')

@section('title', 'Peta Sebaran Agenda - Balikpapan')

@section('content')

<!-- LEAFLET CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- STYLE KHUSUS HALAMAN PETA DARK TECH EMERALD -->
<style>
    /* BACKGROUND GELAP NAVY + GRID */
    .bg-map-dark-tech {
        background-color: #0f172a;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 40px 40px;
        color: #f8fafc;
        min-height: calc(100vh - 80px);
        padding-bottom: 50px;
    }

    /* CONTAINER PETA DENGAN BORDER GLOW */
    .map-container-wrapper {
        background: rgba(30, 41, 59, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 8px;
        backdrop-filter: blur(10px);
    }

    /* TRICK PETA LEAFLET JADI GELAP TANPA API KEY */
    #map { 
        height: 600px !important; 
        width: 100% !important; 
        z-index: 1 !important; 
        border-radius: 12px;
        filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%);
        border: 1px solid rgba(52, 211, 153, 0.2);
        box-shadow: 0 0 30px rgba(16, 185, 129, 0.1);
    }

    /* SEARCH BAR GLASSMORPHISM EMERALD */
    .search-box-tech { display: flex; gap: 10px; margin-bottom: 24px; }
    .search-input-tech { 
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 50px !important; 
        padding-left: 24px !important; 
        font-weight: 500;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    .search-input-tech:focus { 
        background: rgba(30, 41, 59, 0.95);
        border-color: #059669 !important; 
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.2) !important; 
        color: white;
    }
    .search-input-tech::placeholder { color: #64748b; }

    .btn-search-tech { 
        border-radius: 50px !important; 
        background: #059669 !important; 
        border: none !important;
        padding: 10px 32px !important; 
        font-weight: 600 !important; 
        color: white !important;
        transition: all 0.3s ease;
    }
    .btn-search-tech:hover { 
        background: #047857 !important; 
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.4);
    }

    /* BADGE STATUS NEON EMERALD */
    .badge-active-emerald {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #6ee7b7;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        backdrop-filter: blur(4px);
    }
    .badge-dot-neon {
        width: 8px; height: 8px;
        background-color: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 8px #10b981;
        animation: pulse-neon 2s infinite;
    }

    @keyframes pulse-neon {
        0% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.2); }
        100% { opacity: 1; transform: scale(1); }
    }

    /* POPUP MAPS DARK MODE */
    .leaflet-popup-content-wrapper {
        background: rgba(30, 41, 59, 0.95) !important;
        color: #f8fafc !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 12px !important;
        backdrop-filter: blur(10px);
    }
    .leaflet-popup-tip {
        background: rgba(30, 41, 59, 0.95) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
    .leaflet-popup-close-button { color: #94a3b8 !important; }
    
    .popup-title { font-weight: 700; color: #fff; margin-bottom: 4px; font-size: 1rem; }
    .popup-meta { font-size: 0.8rem; color: #94a3b8; margin-bottom: 8px; }
    .popup-link { 
        color: #34d399; text-decoration: none; font-size: 0.8rem; font-weight: 600; 
        display: inline-flex; align-items: center; gap: 4px;
    }
    .popup-link:hover { text-decoration: underline; }
</style>

<div class="bg-map-dark-tech py-5">
    <div class="container">
        
        <!-- HEADER PETA -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h3 class="fw-bold m-0 text-white">
                <i class="fas fa-map-marked-alt me-2" style="color: #34d399;"></i>Peta Sebaran Agenda Kota
            </h3>
            <span class="badge-active-emerald">
                <span class="badge-dot-neon"></span> {{ $events->count() }} Lokasi Acara Aktif
            </span>
        </div>

        <!-- KOLOM PENCARIAN DARK TECH -->
        <div class="search-box-tech">
            <input type="text" id="mapSearchInput" class="form-control search-input-tech w-100" 
                   placeholder="Cari nama acara atau lokasi...">
            <button onclick="searchOnMap()" class="btn btn-search-tech">
                <i class="fas fa-search me-2"></i>Cari
            </button>
        </div>

        <!-- CONTAINER PETA -->
        <div class="map-container-wrapper">
            <div id='map'></div>
        </div>

        <!-- LEGENDA PETA DARK MODE -->
        <div class="mt-4 d-flex gap-4 justify-content-center small" style="color: #94a3b8;">
            <span><i class="fas fa-map-pin me-1" style="color: #ef4444;"></i> Lokasi Agenda</span>
            <span><i class="fas fa-mouse-pointer me-1"></i> Klik Pin untuk Detail</span>
        </div>

    </div>
</div>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
var map, markers = []; 

document.addEventListener('DOMContentLoaded', function() {
    // INISIALISASI PETA
    map = L.map('map', { scrollWheelZoom: true, dragging: true, tap: true })
           .setView([-1.2675, 116.8289], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    setTimeout(() => map.invalidateSize(), 100);
    setTimeout(() => map.invalidateSize(), 500);

    var eventsData = @json($events);
    
    var redIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
    });

    // ✅ LOOP DATA DENGAN VALIDASI AGRESIF
    eventsData.forEach(function(event) {
        if (event.location && event.location.latitude && event.location.longitude) {
            
            // 1. PAKSA KONVERSI STRING KE ANGKA & HAPUS SEMUA KARAKTER NON-ANGKA KECUALI TITIK DAN MINUS
            var rawLat = String(event.location.latitude).replace(/[^0-9.\-]/g, '');
            var rawLng = String(event.location.longitude).replace(/[^0-9.\-]/g, '');
            
            var lat = parseFloat(rawLat);
            var lng = parseFloat(rawLng);

            // 2. VALIDASI KETAT: HARUS ANGKA, BUKAN 0, DAN DALAM RANGE BALIKPAPAN
            if (!isNaN(lat) && !isNaN(lng) && lat !== 0 && lng !== 0 && 
                lat > -2 && lat < 0 && lng > 116 && lng < 118) {
                
                var marker = L.marker([lat, lng], {icon: redIcon}).addTo(map);

                var popupContent = `
                    <div class="popup-title">${event.title}</div>
                    <div class="popup-meta"><i class="far fa-calendar-alt me-1"></i> ${event.event_date}</div>
                    <div class="popup-meta"><i class="fas fa-map-marker-alt me-1"></i> ${event.location.name}</div>
                    <a href="/event/${event.slug}" class="popup-link">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </a>`;
                
                marker.bindPopup(popupContent, { maxWidth: 250 });

                markers.push({ 
                    marker: marker, 
                    title: event.title.toLowerCase(), 
                    locationName: event.location.name.toLowerCase() 
                });

            } else {
                // 3. LOGGING DI CONSOLE BIAR KITA TAHU LOKASI MANA YANG RUSAK
                console.warn('⚠️ Koordinat tidak valid untuk:', event.title, '| Lat:', event.location.latitude, '| Lng:', event.location.longitude);
            }
        }
    });

    document.getElementById('mapSearchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') searchOnMap();
    });
});

function searchOnMap() {
    var keyword = document.getElementById('mapSearchInput').value.toLowerCase().trim();
    if (!keyword) return alert('Silakan masukkan kata kunci pencarian!');

    var found = markers.find(m => m.title.includes(keyword) || m.locationName.includes(keyword));

    if (found) {
        map.flyTo(found.marker.getLatLng(), 15, { duration: 1.5 });
        setTimeout(() => found.marker.openPopup(), 1600);
    } else {
        alert('Acara atau lokasi "' + keyword + '" tidak ditemukan di peta.');
    }
}
</script>

@endsection