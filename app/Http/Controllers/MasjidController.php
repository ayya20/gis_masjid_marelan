<?php

namespace App\Http\Controllers;

use App\Models\Masjid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasjidController extends Controller
{
    public function index()
    {
        return view('home');
    }

    // API data masjid untuk Leaflet
    public function getMapData()
    {
        $masjid = DB::select("
            SELECT id, nama, alamat, kelurahan, kecamatan,
                jumlah_lantai, kapasitas_jamaah,
                tempat_parkir, kamar_mandi, kebersihan_km,
                tempat_wudhu, mukena, alquran, sound_system,
                ac_kipas, foto, keterangan,
                ST_Y(lokasi::geometry) AS latitude,
                ST_X(lokasi::geometry) AS longitude
            FROM masjid
            WHERE lokasi IS NOT NULL
        ");
        return response()->json($masjid);
    }

    public function dashboard()
    {
        $total   = Masjid::count();
        $parkir  = Masjid::where('tempat_parkir', true)->count();
        $mukena  = Masjid::where('mukena', true)->count();
        $alquran = Masjid::where('alquran', true)->count();
        return view('admin.dashboard', compact('total', 'parkir', 'mukena', 'alquran'));
    }

    public function adminIndex()
    {
        $masjid = Masjid::orderBy('nama')->paginate(10);
        return view('admin.masjid.index', compact('masjid'));
    }

    public function create()
    {
        return view('admin.masjid.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required',
            'alamat'    => 'required',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $file     = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $uploadPath = public_path('uploads/masjid');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $file->move($uploadPath, $filename);
            $foto = 'uploads/masjid/' . $filename;
        }

        DB::statement("
            INSERT INTO masjid (
                nama, alamat, kelurahan, kecamatan, kota, provinsi,
                jumlah_lantai, kapasitas_jamaah,
                tempat_parkir, kamar_mandi, kebersihan_km,
                tempat_wudhu, mukena, alquran, sound_system,
                ac_kipas, foto, keterangan, lokasi,
                latitude, longitude
            ) VALUES (
                :nama, :alamat, :kelurahan, :kecamatan, :kota, :provinsi,
                :jumlah_lantai, :kapasitas_jamaah,
                :tempat_parkir, :kamar_mandi, :kebersihan_km,
                :tempat_wudhu, :mukena, :alquran, :sound_system,
                :ac_kipas, :foto, :keterangan,
                ST_SetSRID(ST_MakePoint(:longitude, :latitude), 4326),
                :latitude2, :longitude2
            )
        ", [
            'nama'             => $request->nama,
            'alamat'           => $request->alamat,
            'kelurahan'        => $request->kelurahan,
            'kecamatan'        => $request->kecamatan ?? 'Medan Marelan',
            'kota'             => $request->kota ?? 'Medan',
            'provinsi'         => $request->provinsi ?? 'Sumatera Utara',
            'jumlah_lantai'    => $request->jumlah_lantai ?? 1,
            'kapasitas_jamaah' => $request->kapasitas_jamaah,
            'tempat_parkir'    => $request->has('tempat_parkir') ? 'true' : 'false',
            'kamar_mandi'      => $request->has('kamar_mandi') ? 'true' : 'false',
            'kebersihan_km'    => $request->kebersihan_km ?? 'Belum Dinilai',
            'tempat_wudhu'     => $request->has('tempat_wudhu') ? 'true' : 'false',
            'mukena'           => $request->has('mukena') ? 'true' : 'false',
            'alquran'          => $request->has('alquran') ? 'true' : 'false',
            'sound_system'     => $request->has('sound_system') ? 'true' : 'false',
            'ac_kipas'         => $request->ac_kipas ?? 'Tidak Ada',
            'foto'             => $foto,
            'keterangan'       => $request->keterangan,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'latitude2'        => $request->latitude,
            'longitude2'       => $request->longitude,
        ]);

        return redirect()->route('admin.masjid.index')
            ->with('success', 'Data masjid berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $masjid = DB::selectOne("
            SELECT *,
                ST_Y(lokasi::geometry) AS lat,
                ST_X(lokasi::geometry) AS lng
            FROM masjid WHERE id = ?
        ", [$id]);

        if (!$masjid) abort(404);

        // Buat object dengan latitude longitude
        $masjid->latitude  = $masjid->lat ?? $masjid->latitude;
        $masjid->longitude = $masjid->lng ?? $masjid->longitude;

        return view('admin.masjid.edit', compact('masjid'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'      => 'required',
            'alamat'    => 'required',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $masjid = DB::selectOne("SELECT * FROM masjid WHERE id = ?", [$id]);
        if (!$masjid) abort(404);

        $foto = $masjid->foto;

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($foto && file_exists(public_path($foto))) {
                unlink(public_path($foto));
            }
            $file     = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $uploadPath = public_path('uploads/masjid');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $file->move($uploadPath, $filename);
            $foto = 'uploads/masjid/' . $filename;
        }

        DB::statement("
            UPDATE masjid SET
                nama=:nama, alamat=:alamat, kelurahan=:kelurahan,
                kecamatan=:kecamatan, kota=:kota, provinsi=:provinsi,
                jumlah_lantai=:jumlah_lantai, kapasitas_jamaah=:kapasitas_jamaah,
                tempat_parkir=:tempat_parkir, kamar_mandi=:kamar_mandi,
                kebersihan_km=:kebersihan_km, tempat_wudhu=:tempat_wudhu,
                mukena=:mukena, alquran=:alquran, sound_system=:sound_system,
                ac_kipas=:ac_kipas, foto=:foto, keterangan=:keterangan,
                lokasi=ST_SetSRID(ST_MakePoint(:longitude, :latitude), 4326),
                latitude=:latitude2, longitude=:longitude2,
                updated_at=NOW()
            WHERE id=:id
        ", [
            'id'               => $id,
            'nama'             => $request->nama,
            'alamat'           => $request->alamat,
            'kelurahan'        => $request->kelurahan,
            'kecamatan'        => $request->kecamatan ?? 'Medan Marelan',
            'kota'             => $request->kota ?? 'Medan',
            'provinsi'         => $request->provinsi ?? 'Sumatera Utara',
            'jumlah_lantai'    => $request->jumlah_lantai ?? 1,
            'kapasitas_jamaah' => $request->kapasitas_jamaah,
            'tempat_parkir'    => $request->has('tempat_parkir') ? 'true' : 'false',
            'kamar_mandi'      => $request->has('kamar_mandi') ? 'true' : 'false',
            'kebersihan_km'    => $request->kebersihan_km ?? 'Belum Dinilai',
            'tempat_wudhu'     => $request->has('tempat_wudhu') ? 'true' : 'false',
            'mukena'           => $request->has('mukena') ? 'true' : 'false',
            'alquran'          => $request->has('alquran') ? 'true' : 'false',
            'sound_system'     => $request->has('sound_system') ? 'true' : 'false',
            'ac_kipas'         => $request->ac_kipas ?? 'Tidak Ada',
            'foto'             => $foto,
            'keterangan'       => $request->keterangan,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'latitude2'        => $request->latitude,
            'longitude2'       => $request->longitude,
        ]);

        return redirect()->route('admin.masjid.index')
            ->with('success', 'Data masjid berhasil diupdate!');
    }

    public function destroy($id)
    {
        $masjid = DB::selectOne("SELECT * FROM masjid WHERE id = ?", [$id]);
        if ($masjid && $masjid->foto && file_exists(public_path($masjid->foto))) {
            unlink(public_path($masjid->foto));
        }
        DB::statement("DELETE FROM masjid WHERE id = ?", [$id]);
        return redirect()->route('admin.masjid.index')
            ->with('success', 'Data masjid berhasil dihapus!');
    }
}