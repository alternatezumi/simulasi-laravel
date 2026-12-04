<?php

namespace App\Http\Controllers;

use App\Models\Korwil;
use App\Models\LogAudit;
use App\Models\Perizinan;
use App\Models\TitikParkir;
use App\Models\Zona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function create(): View
    {
        $zonas = Zona::orderBy('nama_ruas')->get();
        $korwils = Korwil::orderBy('nama_korwil')->get();
        $riwayat = TitikParkir::with(['zona', 'perizinan'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('jukir.daftar', compact('zonas', 'korwils', 'riwayat'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'zona_id' => ['required', 'exists:zona,id'],
            'korwil_id' => ['nullable', 'exists:korwil,id'],
            'nama_titik' => ['required', 'string', 'max:255'],
            'jenis_kendaraan' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'jam_operasional' => ['required', 'string', 'max:100'],
            'foto_titik' => ['nullable', 'image', 'max:2048'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_titik')) {
            $fotoPath = $request->file('foto_titik')->store('titik', 'public');
        }

        DB::transaction(function () use ($validated, $fotoPath): void {
            $titik = TitikParkir::create([
                'user_id' => Auth::id(),
                'korwil_id' => $validated['korwil_id'] ?? Auth::user()->korwil_id,
                'zona_id' => $validated['zona_id'],
                'nama_titik' => $validated['nama_titik'],
                'jenis_kendaraan' => $validated['jenis_kendaraan'],
                'kapasitas' => $validated['kapasitas'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'foto_titik' => $fotoPath,
                'jam_operasional' => $validated['jam_operasional'],
                'status_peta' => 'kuning',
            ]);

            Perizinan::create([
                'titik_parkir_id' => $titik->id,
                'status' => 'Pending',
            ]);

            LogAudit::create([
                'user_id' => Auth::id(),
                'aksi' => 'PENGAJUAN_TITIK',
                'objek' => 'titik_parkir#'.$titik->id,
                'detail_perubahan' => "Pengajuan titik baru '{$titik->nama_titik}' (status_peta: kuning, perizinan: Pending).",
            ]);
        });

        return redirect()->route('pendaftaran.create')
            ->with('success', 'Pengajuan titik parkir berhasil dikirim dan menunggu verifikasi Dishub.');
    }
}
