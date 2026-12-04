<?php

namespace App\Http\Controllers;

use App\Models\LogAudit;
use App\Models\Perizinan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function index(): View
    {
        $antrean = Perizinan::with(['titikParkir.zona', 'titikParkir.korwil', 'titikParkir.user'])
            ->where('status', 'Pending')
            ->latest()
            ->get();

        return view('verif.index', compact('antrean'));
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'masa_berlaku' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $perizinan = Perizinan::with('titikParkir')->findOrFail($id);

        DB::transaction(function () use ($perizinan, $validated): void {
            $perizinan->update([
                'status' => 'Approved',
                'pemeriksa_id' => Auth::id(),
                'catatan' => $validated['catatan'] ?? 'Disetujui oleh verifikator Dishub.',
                'masa_berlaku' => $validated['masa_berlaku'] ?? now()->addYear()->toDateString(),
                'verified_at' => now(),
            ]);

            $perizinan->titikParkir->update([
                'status_peta' => 'hijau',
            ]);

            LogAudit::create([
                'user_id' => Auth::id(),
                'aksi' => 'APPROVE_PERIZINAN',
                'objek' => 'titik_parkir#'.$perizinan->titik_parkir_id,
                'detail_perubahan' => 'Perizinan disetujui (Approved) dan status_peta diubah menjadi hijau.',
            ]);
        });

        return redirect()->route('verifikasi.index')
            ->with('success', 'Pengajuan titik parkir berhasil disetujui (status peta: hijau).');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ]);

        $perizinan = Perizinan::with('titikParkir')->findOrFail($id);

        DB::transaction(function () use ($perizinan, $validated): void {
            $perizinan->update([
                'status' => 'Rejected',
                'pemeriksa_id' => Auth::id(),
                'catatan' => $validated['catatan'],
                'masa_berlaku' => null,
                'verified_at' => now(),
            ]);

            $perizinan->titikParkir->update([
                'status_peta' => 'merah',
            ]);

            LogAudit::create([
                'user_id' => Auth::id(),
                'aksi' => 'REJECT_PERIZINAN',
                'objek' => 'titik_parkir#'.$perizinan->titik_parkir_id,
                'detail_perubahan' => "Perizinan ditolak (Rejected) dengan catatan: {$validated['catatan']}.",
            ]);
        });

        return redirect()->route('verifikasi.index')
            ->with('success', 'Pengajuan titik parkir ditolak (status peta: merah).');
    }
}
