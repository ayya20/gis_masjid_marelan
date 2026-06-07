<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persebaran Masjid - Medan Marelan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; }
        .header {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: relative;
            z-index: 1000;
        }
        .header h5 { margin: 0; font-weight: 700; }
        #map { height: calc(100vh - 65px); width: 100%; }
        .side-panel {
            position: absolute;
            top: 80px;
            left: 15px;
            z-index: 999;
            width: 300px;
            max-height: calc(100vh - 100px);
            overflow-y: auto;
        }
        .side-panel::-webkit-scrollbar { width: 4px; }
        .side-panel::-webkit-scrollbar-thumb { background: #2d6a4f; border-radius: 4px; }
        .panel-box {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            margin-bottom: 10px;
        }
        .panel-title {
            font-weight: 700;
            font-size: 13px;
            color: #1a472a;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .stat-item {
            display: flex;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }
        .stat-item:last-child { border-bottom: none; }
        .stat-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            margin-right: 10px; font-size: 13px; flex-shrink: 0;
        }
        .filter-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            border: 1.5px solid #ddd;
            background: white;
            color: #555;
            transition: all 0.2s;
            margin: 2px;
        }
        .filter-badge.active { background: #1a472a; color: white; border-color: #1a472a; }
        .filter-badge:hover { border-color: #1a472a; color: #1a472a; }
        .filter-badge.active:hover { color: white; }
        .detail-modal {
            position: absolute;
            top: 80px;
            right: 15px;
            z-index: 999;
            width: 320px;
            display: none;
            max-height: calc(100vh - 100px);
            overflow-y: auto;
        }
        .detail-header {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            padding: 15px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
        }
        .detail-body { background: white; border-radius: 0 0 12px 12px; padding: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .detail-item { display: flex; align-items: flex-start; margin-bottom: 8px; font-size: 13px; }
        .detail-item i { width: 22px; color: #2d6a4f; margin-right: 8px; margin-top: 2px; }
        .badge-ya { background: #d4edda; color: #155724; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
        .badge-tidak { background: #f8d7da; color: #721c24; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
        .gps-btn {
            position: absolute;
            bottom: 30px;
            right: 15px;
            z-index: 999;
            background: #1a472a;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .gps-btn:hover { background: #2d6a4f; transform: translateY(-2px); }
        .user-marker {
            background: #0d6efd;
            border: 3px solid white;
            border-radius: 50%;
            width: 18px; height: 18px;
            box-shadow: 0 0 0 4px rgba(13,110,253,0.3);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(13,110,253,0.4); }
            70% { box-shadow: 0 0 0 10px rgba(13,110,253,0); }
            100% { box-shadow: 0 0 0 0 rgba(13,110,253,0); }
        }
        .radius-info {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 999;
            background: white;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            display: none;
            align-items: center;
            gap: 8px;
        }
        .foto-masjid {
            width: 100%;
            max-height: 160px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .polygon-label {
            background: rgba(26,71,42,0.85) !important;
            color: white !important;
            border: none !important;
            border-radius: 6px !important;
            padding: 4px 10px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3) !important;
        }
        .leaflet-tooltip-top:before,
        .leaflet-tooltip-bottom:before,
        .leaflet-tooltip-left:before,
        .leaflet-tooltip-right:before { display: none !important; }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div class="d-flex align-items-center gap-3">
        <i class="fas fa-mosque fa-lg"></i>
        <div>
            <h5>Persebaran Masjid Medan Marelan</h5>
            <small style="opacity:0.8;">Kecamatan Medan Marelan, Sumatera Utara</small>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="/about" class="btn btn-sm btn-light">
            <i class="fas fa-info-circle me-1"></i> About
        </a>
        <a href="/login" class="btn btn-sm btn-light">
            <i class="fas fa-lock me-1"></i> Admin
        </a>
    </div>
</div>

<!-- Map -->
<div id="map"></div>

<!-- Side Panel -->
<div class="side-panel">
    <div class="panel-box">
        <div class="panel-title"><i class="fas fa-search text-success"></i> Cari Masjid</div>
        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Ketik nama masjid...">
        <div id="searchResult" class="mt-2"></div>
    </div>
    <div class="panel-box">
        <div class="panel-title"><i class="fas fa-map-marker-alt text-success"></i> Filter Kelurahan</div>
        <div id="filterKelurahan">
            <span class="filter-badge active" onclick="filterKelurahan(this, 'semua')">Semua</span>
            <span class="filter-badge" onclick="filterKelurahan(this, 'Terjun')">Terjun</span>
            <span class="filter-badge" onclick="filterKelurahan(this, 'Rengas Pulau')">Rengas Pulau</span>
            <span class="filter-badge" onclick="filterKelurahan(this, 'Tanah Enam Ratus')">T. Enam Ratus</span>
            <span class="filter-badge" onclick="filterKelurahan(this, 'Labuhan Deli')">Labuhan Deli</span>
            <span class="filter-badge" onclick="filterKelurahan(this, 'Paya Pasir')">Paya Pasir</span>
        </div>
    </div>
    <div class="panel-box">
        <div class="panel-title"><i class="fas fa-filter text-success"></i> Filter Fasilitas</div>
        <div>
            <span class="filter-badge" onclick="toggleFasilitas(this, 'tempat_parkir')">🅿️ Parkir</span>
            <span class="filter-badge" onclick="toggleFasilitas(this, 'kamar_mandi')">🚻 Kamar Mandi</span>
            <span class="filter-badge" onclick="toggleFasilitas(this, 'tempat_wudhu')">💧 Wudhu</span>
            <span class="filter-badge" onclick="toggleFasilitas(this, 'mukena')">🤲 Mukena</span>
            <span class="filter-badge" onclick="toggleFasilitas(this, 'alquran')">📖 Al-Quran</span>
            <span class="filter-badge" onclick="toggleFasilitas(this, 'sound_system')">🔊 Sound System</span>
        </div>
        <button class="btn btn-sm btn-outline-danger mt-2 w-100" onclick="resetFilter()">
            <i class="fas fa-times me-1"></i> Reset Filter
        </button>
    </div>
    <div class="panel-box">
        <div class="panel-title"><i class="fas fa-chart-bar text-success"></i> Statistik</div>
        <div class="stat-item">
            <div class="stat-icon" style="background:#d4edda;"><i class="fas fa-mosque text-success"></i></div>
            <div><div class="fw-semibold" id="totalMasjid">-</div><small class="text-muted">Total Masjid</small></div>
        </div>
        <div class="stat-item">
            <div class="stat-icon" style="background:#cce5ff;"><i class="fas fa-parking text-primary"></i></div>
            <div><div class="fw-semibold" id="totalParkir">-</div><small class="text-muted">Ada Parkir</small></div>
        </div>
        <div class="stat-item">
            <div class="stat-icon" style="background:#fff3cd;"><i class="fas fa-book-open text-warning"></i></div>
            <div><div class="fw-semibold" id="totalAlquran">-</div><small class="text-muted">Ada Al-Quran</small></div>
        </div>
        <div class="stat-item">
            <div class="stat-icon" style="background:#f8d7da;"><i class="fas fa-pray text-danger"></i></div>
            <div><div class="fw-semibold" id="totalMukena">-</div><small class="text-muted">Ada Mukena</small></div>
        </div>
        <div class="stat-item">
            <div class="stat-icon" style="background:#e2d9f3;"><i class="fas fa-dot-circle" style="color:#6f42c1;"></i></div>
            <div><div class="fw-semibold" id="tampilMasjid">-</div><small class="text-muted">Ditampilkan</small></div>
        </div>
    </div>
</div>

<!-- Detail Panel -->
<div class="detail-modal" id="detailPanel">
    <div class="detail-header">
        <div>
            <div style="font-size:11px;opacity:0.8;">Detail Masjid</div>
            <div class="fw-bold" id="detailNama">-</div>
        </div>
        <button onclick="closeDetail()" style="background:none;border:none;color:white;font-size:18px;">✕</button>
    </div>
    <div class="detail-body">
        <div id="detailFotoContainer" style="display:none;">
            <img id="detailFoto" src="" alt="Foto Masjid" class="foto-masjid">
        </div>
        <div class="detail-item"><i class="fas fa-map-marker-alt"></i><span id="detailAlamat">-</span></div>
        <div class="detail-item"><i class="fas fa-map"></i><span id="detailKelurahan">-</span></div>
        <div class="detail-item"><i class="fas fa-layer-group"></i><span id="detailLantai">-</span></div>
        <div class="detail-item"><i class="fas fa-users"></i><span id="detailKapasitas">-</span></div>
        <div class="detail-item"><i class="fas fa-wind"></i><span id="detailAC">-</span></div>
        <hr style="margin:10px 0;">
        <div class="panel-title" style="margin-bottom:8px;">Fasilitas</div>
        <div class="d-flex flex-wrap gap-1" id="detailFasilitas"></div>
        <hr style="margin:10px 0;">
        <div class="detail-item"><i class="fas fa-info-circle"></i><span id="detailKeterangan">-</span></div>
        <div class="detail-item" id="detailJarak" style="display:none;">
            <i class="fas fa-route"></i><span id="detailJarakText">-</span>
        </div>
        <div id="detailRuteContainer" style="display:none;margin-top:10px;">
            <button onclick="tampilkanRute()" class="btn btn-sm w-100"
                style="background:#1a472a;color:white;border-radius:8px;padding:10px;">
                <i class="fas fa-directions me-2"></i>Navigasi ke Masjid Ini
            </button>
        </div>
    </div>
</div>

<!-- Legenda Peta -->
<div style="position:absolute;bottom:80px;left:15px;z-index:999;background:white;border-radius:12px;padding:12px 15px;box-shadow:0 4px 15px rgba(0,0,0,0.15);font-size:12px;">
    <div style="font-weight:700;color:#1a472a;margin-bottom:8px;">🗺️ Legenda</div>
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
        <div style="width:24px;height:24px;background:#1a472a;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;">🕌</div>
        <span>Masjid</span>
    </div>
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
        <div style="width:24px;height:24px;background:#ff6b35;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;border:2px solid white;box-shadow:0 1px 4px rgba(0,0,0,0.3);">🕌</div>
        <span>Masjid Terdekat</span>
    </div>
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
        <div style="width:16px;height:16px;background:#0d6efd;border-radius:50%;border:2px solid white;box-shadow:0 0 0 3px rgba(13,110,253,0.3);flex-shrink:0;"></div>
        <span>Lokasi Kamu</span>
    </div>
    <div style="display:flex;align-items:center;gap:8px;">
        <div style="width:24px;height:10px;border:2px dashed #c0392b;border-radius:2px;flex-shrink:0;"></div>
        <span>Batas Medan Marelan</span>
    </div>
</div>

<!-- GPS Button -->
<button class="gps-btn" onclick="cariTerdekat()">
    <i class="fas fa-location-arrow"></i> Masjid Terdekat
</button>

<!-- Radius Info -->
<div class="radius-info" id="radiusInfo">
    <i class="fas fa-circle-notch fa-spin text-primary"></i>
    <span id="radiusText">Mencari lokasi...</span>
    <button onclick="resetGPS()" style="background:none;border:none;color:#dc3545;font-size:16px;">✕</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([3.6833, 98.6500], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Polygon batas Medan Marelan
    const batasMaralan = [
        [3.7420, 98.6750],
        [3.7380, 98.6820],
        [3.7300, 98.6880],
        [3.7200, 98.6900],
        [3.7100, 98.6880],
        [3.7000, 98.6850],
        [3.6920, 98.6800],
        [3.6850, 98.6720],
        [3.6800, 98.6620],
        [3.6760, 98.6500],
        [3.6740, 98.6400],
        [3.6750, 98.6300],
        [3.6800, 98.6220],
        [3.6870, 98.6180],
        [3.6950, 98.6150],
        [3.7050, 98.6170],
        [3.7150, 98.6200],
        [3.7230, 98.6250],
        [3.7300, 98.6330],
        [3.7360, 98.6430],
        [3.7400, 98.6550],
        [3.7420, 98.6650],
        [3.7420, 98.6750],
    ];

    const polygonMarelan = L.polygon(batasMaralan, {
        color: '#c0392b',
        weight: 2.5,
        opacity: 0.9,
        fillColor: '#e74c3c',
        fillOpacity: 0.05,
        dashArray: '6, 4'
    }).addTo(map);

    polygonMarelan.bindTooltip('Kecamatan Medan Marelan', {
        permanent: true,
        direction: 'center',
        className: 'polygon-label'
    });

    const masjidIcon = L.divIcon({
        html: '<div style="background:#1a472a;color:white;border-radius:50%;width:32px;height:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.3);font-size:14px;">🕌</div>',
        className: '', iconSize: [32,32], iconAnchor: [16,16], popupAnchor: [0,-16]
    });

    const nearestIcon = L.divIcon({
        html: '<div style="background:#ff6b35;color:white;border-radius:50%;width:36px;height:36px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.4);font-size:16px;border:2px solid white;">🕌</div>',
        className: '', iconSize: [36,36], iconAnchor: [18,18], popupAnchor: [0,-18]
    });

    let allData = [], allMarkers = [], activeKelurahan = 'semua';
    let activeFasilitas = [], userMarker = null, radiusCircle = null;
    let selectedMasjid = null, userLatLng = null;

    fetch('/api/masjid')
        .then(res => res.json())
        .then(data => {
            allData = data;
            updateStats(data);
            renderMarkers();
        });

    function updateStats(data) {
        document.getElementById('totalMasjid').textContent = allData.length;
        document.getElementById('totalParkir').textContent = allData.filter(m => m.tempat_parkir).length;
        document.getElementById('totalAlquran').textContent = allData.filter(m => m.alquran).length;
        document.getElementById('totalMukena').textContent = allData.filter(m => m.mukena).length;
    }

    function renderMarkers() {
        allMarkers.forEach(m => map.removeLayer(m.marker));
        allMarkers = [];
        let filtered = allData.filter(m => {
            if (!m.latitude || !m.longitude) return false;
            if (activeKelurahan !== 'semua' && m.kelurahan !== activeKelurahan) return false;
            for (let f of activeFasilitas) { if (!m[f]) return false; }
            return true;
        });
        document.getElementById('tampilMasjid').textContent = filtered.length + ' masjid';
        filtered.forEach(masjid => {
            const marker = L.marker([masjid.latitude, masjid.longitude], {icon: masjidIcon})
                .addTo(map).on('click', () => showDetail(masjid));
            allMarkers.push({marker, data: masjid});
        });
    }

    function filterKelurahan(el, kelurahan) {
        document.querySelectorAll('#filterKelurahan .filter-badge').forEach(b => b.classList.remove('active'));
        el.classList.add('active');
        activeKelurahan = kelurahan;
        renderMarkers();
    }

    function toggleFasilitas(el, fasilitas) {
        el.classList.toggle('active');
        if (el.classList.contains('active')) activeFasilitas.push(fasilitas);
        else activeFasilitas = activeFasilitas.filter(f => f !== fasilitas);
        renderMarkers();
    }

    function resetFilter() {
        activeKelurahan = 'semua';
        activeFasilitas = [];
        document.querySelectorAll('#filterKelurahan .filter-badge').forEach((b,i) => b.classList.toggle('active', i === 0));
        document.querySelectorAll('[onclick*="toggleFasilitas"]').forEach(b => b.classList.remove('active'));
        renderMarkers();
    }

    function showDetail(m, jarak = null) {
        document.getElementById('detailNama').textContent = m.nama;
        document.getElementById('detailAlamat').textContent = m.alamat || '-';
        document.getElementById('detailKelurahan').textContent = (m.kelurahan || '-') + ', ' + (m.kecamatan || '');
        document.getElementById('detailLantai').textContent = (m.jumlah_lantai || 1) + ' Lantai';
        document.getElementById('detailKapasitas').textContent = m.kapasitas_jamaah ? m.kapasitas_jamaah + ' orang' : 'Tidak diketahui';
        document.getElementById('detailAC').textContent = m.ac_kipas || 'Tidak Ada';
        document.getElementById('detailKeterangan').textContent = m.keterangan || 'Tidak ada keterangan';

        const fotoContainer = document.getElementById('detailFotoContainer');
        const fotoImg = document.getElementById('detailFoto');
        if (m.foto) {
            fotoImg.src = '/' + m.foto;
            fotoContainer.style.display = 'block';
        } else {
            fotoContainer.style.display = 'none';
        }

        const fasilitas = [
            {key: 'tempat_parkir', label: '🅿️ Parkir'},
            {key: 'kamar_mandi', label: '🚻 Kamar Mandi'},
            {key: 'tempat_wudhu', label: '💧 Wudhu'},
            {key: 'mukena', label: '🤲 Mukena'},
            {key: 'alquran', label: '📖 Al-Quran'},
            {key: 'sound_system', label: '🔊 Sound System'},
        ];
        document.getElementById('detailFasilitas').innerHTML = fasilitas.map(f =>
            `<span class="${m[f.key] ? 'badge-ya' : 'badge-tidak'}">${f.label}</span>`
        ).join('');

        const jarakEl = document.getElementById('detailJarak');
        if (jarak) {
            jarakEl.style.display = 'flex';
            document.getElementById('detailJarakText').textContent =
                jarak < 1000 ? Math.round(jarak) + ' meter dari lokasiku' : (jarak/1000).toFixed(2) + ' km dari lokasiku';
        } else {
            jarakEl.style.display = 'none';
        }

        selectedMasjid = m;
        document.getElementById('detailRuteContainer').style.display = userLatLng ? 'block' : 'none';
        document.getElementById('detailPanel').style.display = 'block';
    }

    function closeDetail() {
        document.getElementById('detailPanel').style.display = 'none';
    }

    function cariTerdekat() {
        const radiusInfo = document.getElementById('radiusInfo');
        radiusInfo.style.display = 'flex';
        document.getElementById('radiusText').textContent = 'Mendapatkan lokasi GPS...';

        if (!navigator.geolocation) { alert('Browser tidak mendukung GPS!'); return; }

        navigator.geolocation.getCurrentPosition(pos => {
            const userLat = pos.coords.latitude;
            const userLng = pos.coords.longitude;

            if (userMarker) map.removeLayer(userMarker);
            if (radiusCircle) map.removeLayer(radiusCircle);

            const userIcon = L.divIcon({
                html: '<div class="user-marker"></div>',
                className: '', iconSize: [18,18], iconAnchor: [9,9]
            });
            userMarker = L.marker([userLat, userLng], {icon: userIcon})
                .addTo(map).bindPopup('📍 Lokasi Kamu').openPopup();

            radiusCircle = L.circle([userLat, userLng], {
                radius: 2000, color: '#1a472a', fillColor: '#1a472a',
                fillOpacity: 0.08, dashArray: '8'
            }).addTo(map);

            map.flyTo([userLat, userLng], 14);
            userLatLng = [userLat, userLng];

            const withDistance = allData
                .filter(m => m.latitude && m.longitude)
                .map(m => ({ ...m, jarak: hitungJarak(userLat, userLng, m.latitude, m.longitude) }))
                .sort((a, b) => a.jarak - b.jarak);

            const dalam2km = withDistance.filter(m => m.jarak <= 2000);
            document.getElementById('radiusText').textContent = `${dalam2km.length} masjid dalam radius 2 km`;

            allMarkers.forEach(m => map.removeLayer(m.marker));
            allMarkers = [];

            withDistance.forEach((masjid, idx) => {
                const icon = idx === 0 ? nearestIcon : masjidIcon;
                const marker = L.marker([masjid.latitude, masjid.longitude], {icon})
                    .addTo(map).on('click', () => showDetail(masjid, masjid.jarak));
                allMarkers.push({marker, data: masjid});
            });

            if (withDistance.length > 0) showDetail(withDistance[0], withDistance[0].jarak);

        }, err => {
            document.getElementById('radiusText').textContent = 'GPS tidak tersedia!';
            setTimeout(() => radiusInfo.style.display = 'none', 2000);
        });
    }

    function resetGPS() {
        if (userMarker) map.removeLayer(userMarker);
        if (radiusCircle) map.removeLayer(radiusCircle);
        userMarker = null; radiusCircle = null; userLatLng = null;
        document.getElementById('radiusInfo').style.display = 'none';
        closeDetail();
        renderMarkers();
        map.setView([3.6833, 98.6500], 13);
    }

    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2-lat1) * Math.PI/180;
        const dLon = (lon2-lon1) * Math.PI/180;
        const a = Math.sin(dLat/2)*Math.sin(dLat/2) +
            Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*
            Math.sin(dLon/2)*Math.sin(dLon/2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    function tampilkanRute() {
        if (!userLatLng || !selectedMasjid) return;
        const url = `https://www.google.com/maps/dir/${userLatLng[0]},${userLatLng[1]}/${selectedMasjid.latitude},${selectedMasjid.longitude}`;
        window.open(url, '_blank');
    }

    document.getElementById('searchInput').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        if (keyword === '') { document.getElementById('searchResult').innerHTML = ''; return; }
        const hasil = allData.filter(m => m.nama.toLowerCase().includes(keyword));
        document.getElementById('searchResult').innerHTML = hasil.map(m => `
            <div onclick="flyToMasjid(${m.latitude}, ${m.longitude}, ${m.id})"
                style="cursor:pointer;padding:6px 10px;border-radius:6px;background:#f8f9fa;margin-bottom:4px;font-size:13px;">
                🕌 ${m.nama}<br>
                <small style="color:#888;">${m.kelurahan || ''}</small>
            </div>
        `).join('') || '<div class="text-muted small">Masjid tidak ditemukan</div>';
    });

    function flyToMasjid(lat, lng, id) {
        map.flyTo([lat, lng], 17);
        const found = allData.find(m => m.id === id);
        if (found) showDetail(found);
        document.getElementById('searchInput').value = '';
        document.getElementById('searchResult').innerHTML = '';
    }
</script>
</body>
</html>