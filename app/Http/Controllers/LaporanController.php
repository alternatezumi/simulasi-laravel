<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Query utama laporan retribusi.
     */
    private function buildRetribusiQuery(Request $request)
    {
        $query = DB::table('tagihan_retribusi as tr')
            ->join(
                'titik_parkir as tp',
                'tp.id',
                '=',
                'tr.titik_parkir_id'
            )
            ->leftJoin(
                'users as u',
                'u.id',
                '=',
                'tp.user_id'
            )
            ->leftJoin(
                'zona as z',
                'z.id',
                '=',
                'tp.zona_id'
            )
            ->select([
                'tr.*',
                'tp.nama_titik',
                'tp.jenis_kendaraan',
                'u.name as nama_pemilik',
                'z.nama_ruas',
                'z.kecamatan',
            ])
            ->orderByDesc('tr.id');

        if ($request->filled('periode')) {
            $query->where(
                'tr.periode',
                $request->periode
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'tr.status',
                $request->status
            );
        }

        return $query;
    }

    /**
     * Halaman laporan retribusi.
     */
    public function retribusi(Request $request)
    {
        $tagihan = $this
            ->buildRetribusiQuery($request)
            ->get();

        $totalTagihan = $tagihan->sum('nominal');

        $totalLunas = $tagihan
            ->where('status', 'Lunas')
            ->sum('nominal');

        $totalBelumLunas = $tagihan
            ->where('status', 'Belum Lunas')
            ->sum('nominal');

        return view(
            'laporan.retribusi',
            compact(
                'tagihan',
                'totalTagihan',
                'totalLunas',
                'totalBelumLunas'
            )
        );
    }

    /**
     * Export laporan retribusi ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $tagihan = $this
            ->buildRetribusiQuery($request)
            ->get();

        $totalTagihan = $tagihan->sum('nominal');

        $totalLunas = $tagihan
            ->where('status', 'Lunas')
            ->sum('nominal');

        $totalBelumLunas = $tagihan
            ->where('status', 'Belum Lunas')
            ->sum('nominal');

        $pdf = Pdf::loadView(
            'laporan.retribusi-pdf',
            compact(
                'tagihan',
                'totalTagihan',
                'totalLunas',
                'totalBelumLunas'
            )
        );

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-retribusi-' .
            now()->format('Y-m-d-His') .
            '.pdf'
        );
    }
}