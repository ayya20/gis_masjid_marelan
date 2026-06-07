@extends('layouts.app')

@section('title', 'Tambah Masjid')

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
    .foto-placeholder {
        width: 100%;
        height: 130px;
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
        transition: all 0.2s;
    }
    .foto-placeholder:hover { border-color: #2d6a4f; color: #2d6a4f; }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Tambah Masjid</h4>
        <p class="text-muted small">Isi data masjid dengan lengkap</p>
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

<form action="{{ route('admin.masjid.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-4">

    <!-- Kolom Kiri -->
    <div class="col-md-6">
        <div class="card p-4">
            <p class="section-title">Informasi Dasar</p>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Masjid <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control"
                    placeholder="Contoh: Masjid Al-Ikhlas" value="{{ old('nama') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="2"
                    placeholder="Jl. ...">{{ old('alamat') }}</textarea>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <label class="form-label fw-semibold">Kelurahan</label>
                    <select name="kelurahan" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="Terjun">Terjun</option>
                        <option value="Rengas Pulau">Rengas Pulau</option>
                        <option value="Tanah Enam Ratus">Tanah Enam Ratus</option>
                        <option value="Labuhan Deli">Labuhan Deli</option>
                        <option value="Paya Pasir">Paya Pasir</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Jumlah Lantai</label>
                    <input type="number" name="jumlah_lantai" class="form-control"
                        value="{{ old('jumlah_lantai', 1) }}" min="1">
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">Kapasitas Jamaah (orang)</label>
                <input type="number" name="kapasitas_jamaah" class="form-control"
                    placeholder="Contoh: 500" value="{{ old('kapasitas_jamaah') }}">
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">AC / Kipas</label>
                <select name="ac_kipas" class="form-select">
                    <option value="Tidak Ada">Tidak Ada</option>
                    <option value="Kipas">Kipas</option>
                    <option value="AC">AC</option>
                    <option value="AC & Kipas">AC & Kipas</option>
                </select>
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">Kebersihan Kamar Mandi</label>
                <select name="kebersihan_km" class="form-select">
                    <option value="Belum Dinilai">Belum Dinilai</option>
                    <option value="Bersih">Bersih</option>
                    <option value="Cukup">Cukup</option>
                    <option value="Kotor">Kotor</option>
                </select>
            </div>

            <div class="mt-3">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="2"
                    placeholder="Informasi tambahan...">{{ old('keterangan') }}</textarea>
            </div>

            {{-- FOTO --}}
            <div class="mt-3">
                <label class="form-label fw-semibold">
                    <i class="fas fa-camera me-1 text-success"></i> Foto Masjid
                </label>
                <input type="file" name="foto" id="inputFoto"
                    accept="image/*" style="display:none"
                    onchange="previewFoto(this)">
                <div class="foto-placeholder" id="fotoPlaceholder"
                    onclick="document.getElementById('inputFoto').click()">
                    <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                    <span style="font-size:13px;font-weight:600;">Klik untuk upload foto</span>
                    <small>Format JPG, PNG • Maks 2MB</small>
                </div>
                <img id="previewImg" src="" alt="Preview"
                    style="display:none;width:100%;max-height:200px;object-fit:cover;border-radius:8px;margin-top:8px;">
                <div id="fotoNama" class="text-muted small mt-1" style="display:none;"></div>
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
                            {{ old($name) ? 'checked' : '' }}>
                        <label class="form-check-label">
                            <i class="fas {{ $icon }} me-1"></i> {{ $label }}
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Peta Pilih Lokasi -->
        <div class="card p-4">
            <p class="section-title">Pilih Lokasi di Peta</p>
            <p class="text-muted small mb-2">
                <i class="fas fa-info-circle me-1"></i>
                Klik pada peta untuk menentukan koordinat masjid
            </p>
            <div id="map-picker"></div>
            <div class="row g-2 mt-2">
                <div class="col-6">
                    <label class="form-label fw-semibold">Latitude</label>
                    <input type="text" name="latitude" id="latitude"
                        class="form-control" placeholder="Contoh: 3.6921" required>
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Longitude</label>
                    <input type="text" name="longitude" id="longitude"
                        class="form-control" placeholder="Contoh: 98.6350" required>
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
                <i class="fas fa-save me-2"></i>Simpan Data
            </button>
        </div>
    </div>

</div>
</form>
@endsection

@section('scripts')
<script>
    const map = L.map('map-picker').setView([3.6833, 98.6500], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    let marker = null;

    map.on('click', function(e) {
        const { lat, lng } = e.latlng;
        document.getElementById('latitude').value = lat.toFixed(8);
        document.getElementById('longitude').value = lng.toFixed(8);
        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng]).addTo(map)
            .bindPopup('📍 Lokasi dipilih').openPopup();
    });

    function previewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('previewImg').style.display = 'block';
                document.getElementById('fotoPlaceholder').style.display = 'none';
                document.getElementById('fotoNama').textContent = '📎 ' + input.files[0].name;
                document.getElementById('fotoNama').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection