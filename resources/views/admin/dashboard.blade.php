@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Dashboard</h4>
    <p class="text-muted">Selamat datang di panel admin GIS Masjid Marelan</p>
</div>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div style="width:50px;height:50px;background:#d4edda;border-radius:12px;display:flex;align-items:center;justify-content:center;" class="me-3">
                    <i class="fas fa-mosque text-success fa-lg"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $total }}</h3>
                    <small class="text-muted">Total Masjid</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div style="width:50px;height:50px;background:#cce5ff;border-radius:12px;display:flex;align-items:center;justify-content:center;" class="me-3">
                    <i class="fas fa-parking text-primary fa-lg"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $parkir }}</h3>
                    <small class="text-muted">Ada Parkir</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div style="width:50px;height:50px;background:#fff3cd;border-radius:12px;display:flex;align-items:center;justify-content:center;" class="me-3">
                    <i class="fas fa-book-open text-warning fa-lg"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $alquran }}</h3>
                    <small class="text-muted">Ada Al-Quran</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div style="width:50px;height:50px;background:#f8d7da;border-radius:12px;display:flex;align-items:center;justify-content:center;" class="me-3">
                    <i class="fas fa-pray text-danger fa-lg"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $mukena }}</h3>
                    <small class="text-muted">Ada Mukena</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat</h6>
            <a href="{{ route('admin.masjid.create') }}" class="btn btn-primary mb-2 w-100">
                <i class="fas fa-plus me-2"></i>Tambah Data Masjid
            </a>
            <a href="{{ route('admin.masjid.index') }}" class="btn btn-outline-secondary w-100">
                <i class="fas fa-list me-2"></i>Lihat Semua Data
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-info-circle text-info me-2"></i>Informasi</h6>
            <p class="text-muted small mb-1">📍 Lokasi: Kecamatan Medan Marelan</p>
            <p class="text-muted small mb-1">🏙️ Kota: Medan, Sumatera Utara</p>
            <p class="text-muted small mb-1">🗺️ Peta: OpenStreetMap + Leaflet.js</p>
            <p class="text-muted small mb-0">🗄️ Database: PostgreSQL + PostGIS</p>
        </div>
    </div>
</div>
@endsection