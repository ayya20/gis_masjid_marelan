@extends('layouts.app')

@section('title', 'Data Masjid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Data Masjid</h4>
        <p class="text-muted small">Kecamatan Medan Marelan</p>
    </div>
    <a href="{{ route('admin.masjid.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Masjid
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama Masjid</th>
                    <th>Kelurahan</th>
                    <th>Kapasitas</th>
                    <th class="text-center">Parkir</th>
                    <th class="text-center">Mukena</th>
                    <th class="text-center">Al-Quran</th>
                    <th class="text-center">Koordinat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($masjid as $i => $m)
                <tr>
                    <td class="ps-4">{{ $masjid->firstItem() + $i }}</td>
                    <td>
                        <div class="fw-semibold">{{ $m->nama }}</div>
                        <small class="text-muted">{{ Str::limit($m->alamat, 40) }}</small>
                    </td>
                    <td>{{ $m->kelurahan ?? '-' }}</td>
                    <td>{{ $m->kapasitas_jamaah ? $m->kapasitas_jamaah.' orang' : '-' }}</td>
                    <td class="text-center">
                        @if($m->tempat_parkir)
                            <span class="badge bg-success">Ada</span>
                        @else
                            <span class="badge bg-secondary">Tidak</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($m->mukena)
                            <span class="badge bg-success">Ada</span>
                        @else
                            <span class="badge bg-secondary">Tidak</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($m->alquran)
                            <span class="badge bg-success">Ada</span>
                        @else
                            <span class="badge bg-secondary">Tidak</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($m->latitude && $m->longitude)
                            <span class="badge bg-info text-dark">✓ Ada</span>
                        @else
                            <span class="badge bg-warning text-dark">✗ Belum</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.masjid.edit', $m->id) }}"
                            class="btn btn-sm btn-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.masjid.destroy', $m->id) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus masjid ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="fas fa-mosque fa-3x mb-3 d-block"></i>
                        Belum ada data masjid.
                        <a href="{{ route('admin.masjid.create') }}">Tambah sekarang!</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($masjid->hasPages())
    <div class="card-footer">
        {{ $masjid->links() }}
    </div>
    @endif
</div>
@endsection