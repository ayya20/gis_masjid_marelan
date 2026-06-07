@extends('layouts.app')

@section('title', 'Edit Masjid')

@section('styles')
<style>
    #map-picker { height: 350px; border-radius: 12px; }
    .form-check-input:checked { background-color: #2d6a4f; border-color: #2d6a4f; }
    .section-title {
        font-weight: 700;
        color: #1a472a;
        border-left: 4px solid #2d6a4f;
        padding-left: 10px;
        margin-bottom: 15px;
    }
    .foto-preview {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 10px;
    }
    .foto-placeholder {
        width: 100%;
        height: 150px;
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        cursor: pointer;
        margin-top: 8px;
    }
    .foto-placeholder:hover { border-color: #2d6a4f; color: #2d6a4f; }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Edit Masjid</h4>
        <p class="text-muted small">{{ $masjid->nama }}</p>
    </div>
    <a href="{{ route('admin.masjid.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.masjid.update', $masjid->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')
<div class="row g-4">

    <!-- Kolom Kiri -->
    <div class="col-md-6">
        <div class="card p-4">
            <p class="section-title">Informasi Dasar</p>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Masjid <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control"
                    value="{{ old('nama', $masjid->nama) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $masjid->alamat) }}</textarea>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <label class="form-label fw-semibold">Kelurahan</label>
                    <select name="kelurahan" class="form-select">
                        <option value="">-- Pilih --</option>
                        @foreach(['Terjun', 'Rengas Pulau', 'Tanah Enam Ratus', 'Labuhan Deli', 'Paya Pasir'] as $kel)
                        <option value="{{ $kel }}"
                            {{ old('kelurahan', $masjid->kelurahan) == $kel ? 'selected' : '' }}>
                            {{ $kel }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Jumlah Lantai</label>
                    <input type="number" name="jumlah_lantai" class="form-control"
                        value="{{ old('jumlah_lantai', $masjid->jumlah_lantai) }}" min="1">
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">Kapasitas Jamaah (orang)</label>
                <input type="number" name="kapasitas_jamaah" class="form-control"
                    value="{{ old('kapasitas_jamaah', $masjid->kapasitas_jamaah) }}">
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">AC / Kipas</label>
                <select name="ac_kipas" class="form-select">
                    @foreach(['Tidak Ada', 'Kipas', 'AC', 'AC & Kipas'] as $ac)
                    <option value="{{ $ac }}"
                        {{ old('ac_kipas', $masjid->ac_kipas) == $ac ? 'selected' : '' }}>
                        {{ $ac }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">Kebersihan Kamar Mandi</label>
                <select name="kebersihan_km" class="form-select">
                    @foreach(['Belum Dinilai', 'Bersih', 'Cukup', 'Kotor'] as $km)
                    <option value="{{ $km }}"
                        {{ old('kebersihan_km', $masjid->kebersihan_km) == $km ? 'selected' : '' }}>
                        {{ $km }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $masjid->keterangan) }}</textarea>
            </div>

            <!-- FOTO -->
            <div class="mt-3">
                <label class="form-label fw-semibold">Foto Masjid</label>
                <input type="file" name="foto" id="inputFoto"
                    class="form-control" accept="image/*"
                    onchange="previewFoto(this)" style="display:none">

                @if($masjid->foto)
                    <img id="previewImg" class="foto-preview"
                        src="{{ asset($masjid->foto) }}" alt="Foto Masjid">
                    <small class="text-muted d-block mt-1">
                        <i class="fas fa-info-circle me-1"></i>
                        Foto saat ini. Klik tombol di bawah untuk mengganti.
                    </small>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2"
                        onclick="document.getElementById('inputFoto').click()">
                        <i class="fas fa-camera me-1"></i> Ganti Foto
                    </button>
                @else
                    <div class="foto-placeholder" onclick="document.getElementById('inputFoto').click()">
                        <i class="fas fa-camera fa-2x mb-2"></i>
                        <span style="font-size:13px;">Klik untuk upload foto</span>
                        <small>JPG, PNG, max 2MB</small>
                    </div>
                    <img id="previewImg" class="foto-preview" src="" alt="Preview"
                        style="display:none;">
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan -->
    <div class="col-md-6">

        <!-- Fasilitas -->
        <div class="card p-4 mb-4">
            <p class="section-title">Fasilitas</p>
            <div class="row g-2">
                @foreach([
                    ['tempat_parkir', 'Tempat Parkir', 'fa-parking'],
                    ['kamar_mandi', 'Kamar Mandi', 'fa-restroom'],
                    ['tempat_wudhu', 'Tempat Wudhu', 'fa-water'],
                    ['mukena', 'Mukena', 'fa-pray'],
                    ['alquran', 'Al-Quran', 'fa-book-open'],
                    ['sound_system', 'Sound System', 'fa-volume-up'],
                ] as [$name, $label, $icon])
                <div class="col-6">
                    <div class="form-check form-switch p-3 border rounded">
                        <input class="form-check-input" type="checkbox"
                            name="{{ $name }}" value="1"
                            {{ old($name, $masjid->$name) ? 'checked' : '' }}>
                        <label class="form-check-label">
                            <i class="fas {{ $icon }} me-1"></i> {{ $label }}
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Peta -->
        <div class="card p-4">
            <p class="section-title">Ubah Lokasi di Peta</p>
            <p class="text-muted small mb-2">
                <i class="fas fa-info-circle me-1"></i>
                Klik peta untuk mengubah koordinat
            </p>
            <div id="map-picker"></div>
            <div class="row g-2 mt-2">
                <div class="col-6">
                    <label class="form-label fw-semibold">Latitude</label>
                    <input type="text" name="latitude" id="latitude"
                        class="form-control"
                        value="{{ old('latitude', $masjid->latitude) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Longitude</label>
                    <input type="text" name="longitude" id="longitude"
                        class="form-control"
                        value="{{ old('longitude', $masjid->longitude) }}" required>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit -->
    <div class="col-12">
        <div class="card p-3 d-flex flex-row justify-content-end gap-2">
            <a href="{{ route('admin.masjid.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>Batal
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Update Data
            </button>
        </div>
    </div>

</div>
</form>
@endsection

@section('scripts')
<script>
    const lat = {{ $masjid->latitude ?? 3.6833 }};
    const lng = {{ $masjid->longitude ?? 98.6500 }};

    const map = L.map('map-picker').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    let marker = L.marker([lat, lng]).addTo(map)
        .bindPopup('📍 Lokasi saat ini').openPopup();

    map.on('click', function(e) {
        const { lat, lng } = e.latlng;
        document.getElementById('latitude').value = lat.toFixed(8);
        document.getElementById('longitude').value = lng.toFixed(8);
        marker.setLatLng([lat, lng]);
    });

    function previewFoto(input) {
        const img = document.getElementById('previewImg');
        const placeholder = document.querySelector('.foto-placeholder');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                img.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection