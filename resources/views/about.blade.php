<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - GIS Masjid Marelan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }

        .header {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .header h5 { margin: 0; font-weight: 700; }

        .hero {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        .hero-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 50px;
        }

        .card-info {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .card-info .card-header {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            color: white;
            border-radius: 16px 16px 0 0 !important;
            padding: 15px 20px;
            font-weight: 700;
        }
        .info-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-item:last-child { border-bottom: none; }
        .info-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #d4edda;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
        }
        .tech-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin: 4px;
            background: #d4edda;
            color: #1a472a;
            border: 1.5px solid #1a472a;
        }
        .back-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1.5px solid white;
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .back-btn:hover {
            background: white;
            color: #1a472a;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div class="d-flex align-items-center gap-3">
        <i class="fas fa-mosque fa-lg"></i>
        <h5>GIS Masjid Medan Marelan</h5>
    </div>
    <a href="/" class="back-btn">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Peta
    </a>
</div>

<!-- Hero -->
<div class="hero">
    <div style="width:120px;height:120px;border-radius:50%;border:4px solid white;overflow:hidden;margin:0 auto 20px;">
    <img src="{{ asset('images/foto-profil.jpg') }}" alt="Foto Profil"
        style="width:100%;height:100%;object-fit:cover;">
</div>
    <h2 class="fw-bold mt-3">Amelia Cahya Nabila</h2>
    <p style="opacity:0.85;">Mahasiswa Teknik Informatika</p>
    <p style="opacity:0.7;font-size:14px;">
        <i class="fas fa-university me-1"></i> Politeknik Negeri Medan
    </p>
</div>

<!-- Content -->
<div class="container py-4" style="max-width: 800px;">

    <!-- Tentang Pembuat -->
    <div class="card card-info">
        <div class="card-header">
            <i class="fas fa-user me-2"></i>Tentang Pembuat
        </div>
        <div class="card-body">
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-user text-success"></i></div>
                <div>
                    <small class="text-muted">Nama Lengkap</small>
                    <div class="fw-semibold">Amelia Cahya Nabila</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-id-card text-success"></i></div>
                <div>
                    <small class="text-muted">NIM</small>
                    <div class="fw-semibold">2305181065</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-graduation-cap text-success"></i></div>
                <div>
                    <small class="text-muted">Program Studi</small>
                    <div class="fw-semibold">Teknik Rekayasa Perangkat Lunak</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-university text-success"></i></div>
                <div>
                    <small class="text-muted">Institusi</small>
                    <div class="fw-semibold">Politeknik Negeri Medan</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-envelope text-success"></i></div>
                <div>
                    <small class="text-muted">Email</small>
                    <div class="fw-semibold">amelcahyanabila@gmail.com</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tentang Project -->
    <div class="card card-info">
        <div class="card-header">
            <i class="fas fa-project-diagram me-2"></i>Tentang Project
        </div>
        <div class="card-body">
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-mosque text-success"></i></div>
                <div>
                    <small class="text-muted">Judul Project</small>
                    <div class="fw-semibold">Sistem Informasi Geografis Persebaran Masjid Kecamatan Medan Marelan</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-bullseye text-success"></i></div>
                <div>
                    <small class="text-muted">Tujuan</small>
                    <div class="fw-semibold">Memetakan dan menampilkan informasi persebaran masjid di Kecamatan Medan Marelan berbasis web GIS</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-map-marker-alt text-success"></i></div>
                <div>
                    <small class="text-muted">Wilayah</small>
                    <div class="fw-semibold">Kecamatan Medan Marelan, Kota Medan, Sumatera Utara</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-calendar text-success"></i></div>
                <div>
                    <small class="text-muted">Tahun</small>
                    <div class="fw-semibold">2026</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teknologi -->
    <div class="card card-info">
        <div class="card-header">
            <i class="fas fa-code me-2"></i>Teknologi yang Digunakan
        </div>
        <div class="card-body pt-3">
            <span class="tech-badge"><i class="fab fa-php me-1"></i>PHP Laravel</span>
            <span class="tech-badge"><i class="fas fa-database me-1"></i>PostgreSQL</span>
            <span class="tech-badge"><i class="fas fa-globe me-1"></i>PostGIS</span>
            <span class="tech-badge"><i class="fas fa-map me-1"></i>Leaflet.js</span>
            <span class="tech-badge"><i class="fas fa-map-marked me-1"></i>OpenStreetMap</span>
            <span class="tech-badge"><i class="fab fa-bootstrap me-1"></i>Bootstrap 5</span>
            <span class="tech-badge"><i class="fab fa-js me-1"></i>JavaScript</span>
            <span class="tech-badge"><i class="fas fa-server me-1"></i>XAMPP</span>
        </div>
    </div>

    <!-- Fitur -->
    <div class="card card-info">
        <div class="card-header">
            <i class="fas fa-star me-2"></i>Fitur Aplikasi
        </div>
        <div class="card-body">
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-map text-success"></i></div>
                <div><div class="fw-semibold">Peta Interaktif Persebaran Masjid</div></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-filter text-success"></i></div>
                <div><div class="fw-semibold">Filter berdasarkan Kelurahan & Fasilitas</div></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-search text-success"></i></div>
                <div><div class="fw-semibold">Pencarian Masjid</div></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-location-arrow text-success"></i></div>
                <div><div class="fw-semibold">Pencarian Masjid Terdekat (GPS)</div></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-directions text-success"></i></div>
                <div><div class="fw-semibold">Navigasi ke Masjid via Google Maps</div></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-info-circle text-success"></i></div>
                <div><div class="fw-semibold">Detail Informasi & Fasilitas Masjid</div></div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-lock text-success"></i></div>
                <div><div class="fw-semibold">Panel Admin (CRUD Data Masjid)</div></div>
            </div>
        </div>
    </div>

</div>

<!-- Footer -->
<div class="text-center py-4 text-muted" style="font-size:13px;">
    <i class="fas fa-mosque me-1"></i>
    GIS Persebaran Masjid Medan Marelan © 2026
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>