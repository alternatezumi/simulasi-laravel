<?php

namespace App\Http\Controllers;

use App\Helpers\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RetribusiController extends Controller
{
    /**
     * Menampilkan daftar tagihan retribusi.
     */
    public function index(Request $request)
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

        if ($request->filled('status')) {
            $query->where(
                'tr.status',
                $request->status
            );
        }

        if ($request->filled('periode')) {
            $query->where(
                'tr.periode',
                $request->periode
            );
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where(
                    'tr.kode_referensi',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'tp.nama_titik',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'u.name',
                    'like',
                    "%{$search}%"
                );
            });
        }

        $tagihan = $query
            ->paginate(15)
            ->withQueryString();

        return view(
            'retribusi.index',
            compact('tagihan')
        );
    }

    /**
     * Form penerbitan tagihan.
     */
    public function create()
    {
        $titikParkir = DB::table('titik_parkir as tp')
            ->leftJoin(
                'zona as z',
                'z.id',
                '=',
                'tp.zona_id'
            )
            ->select([
                'tp.id',
                'tp.nama_titik',
                'tp.jenis_kendaraan',
                'tp.status_peta',
                'z.nama_ruas',
                'z.kecamatan',
                'z.tarif_retribusi',
            ])
            ->where(
                'tp.status_peta',
                'hijau'
            )
            ->orderBy('tp.nama_titik')
            ->get();

        return view(
            'retribusi.create',
            compact('titikParkir')
        );
    }

    /**
     * Menerbitkan tagihan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titik_parkir_id' => [
                'required',
                'integer',
                'exists:titik_parkir,id',
            ],

            'periode' => [
                'required',
                'string',
                'max:50',
            ],

            'nominal' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        /*
         * Pastikan titik parkir tersedia.
         */
        $titikParkir = DB::table('titik_parkir as tp')
            ->leftJoin(
                'zona as z',
                'z.id',
                '=',
                'tp.zona_id'
            )
            ->select([
                'tp.id',
                'tp.nama_titik',
                'tp.status_peta',
                'z.tarif_retribusi',
            ])
            ->where(
                'tp.id',
                $validated['titik_parkir_id']
            )
            ->first();

        if (!$titikParkir) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Titik parkir tidak ditemukan.'
                );
        }

        /*
         * Retribusi hanya untuk titik parkir
         * yang sudah Approved / hijau.
         */
        if ($titikParkir->status_peta !== 'hijau') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Tagihan hanya dapat diterbitkan untuk titik parkir berstatus hijau.'
                );
        }

        /*
         * Cegah tagihan ganda pada periode yang sama.
         */
        $existing = DB::table('tagihan_retribusi')
            ->where(
                'titik_parkir_id',
                $validated['titik_parkir_id']
            )
            ->where(
                'periode',
                $validated['periode']
            )
            ->exists();

        if ($existing) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Tagihan untuk titik parkir dan periode tersebut sudah ada.'
                );
        }

        /*
         * Generate kode referensi unik.
         */
        do {
            $kodeReferensi =
                'RET-' .
                now()->format('Ym') .
                '-' .
                strtoupper(
                    Str::random(8)
                );
        } while (
            DB::table('tagihan_retribusi')
                ->where(
                    'kode_referensi',
                    $kodeReferensi
                )
                ->exists()
        );

        $id = DB::table('tagihan_retribusi')
            ->insertGetId([
                'titik_parkir_id' =>
                    $validated['titik_parkir_id'],

                'kode_referensi' =>
                    $kodeReferensi,

                'periode' =>
                    $validated['periode'],

                'nominal' =>
                    $validated['nominal'],

                'status' =>
                    'Belum Lunas',

                'petugas_id' =>
                    auth()->id(),

                'tanggal_bayar' =>
                    null,
            ]);

        AuditLogger::log(
            'CREATE',
            'tagihan_retribusi',
            [
                'id' => $id,
                'kode_referensi' => $kodeReferensi,
                'titik_parkir_id' =>
                    $validated['titik_parkir_id'],
                'periode' =>
                    $validated['periode'],
                'nominal' =>
                    $validated['nominal'],
            ]
        );

        return redirect()
            ->route('retribusi.index')
            ->with(
                'success',
                "Tagihan {$kodeReferensi} berhasil diterbitkan."
            );
    }

    /**
     * Menampilkan detail tagihan.
     */
    public function show(int $id)
    {
        $tagihan = DB::table('tagihan_retribusi as tr')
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
                'tp.kapasitas',
                'tp.latitude',
                'tp.longitude',
                'u.name as nama_pemilik',
                'u.email as email_pemilik',
                'z.nama_ruas',
                'z.kecamatan',
            ])
            ->where(
                'tr.id',
                $id
            )
            ->first();

        abort_if(!$tagihan, 404);

        return view(
            'retribusi.show',
            compact('tagihan')
        );
    }

    /**
     * Mengubah status Belum Lunas menjadi Lunas.
     */
    public function lunas(int $id)
    {
        $tagihan = DB::table('tagihan_retribusi')
            ->where('id', $id)
            ->first();

        abort_if(!$tagihan, 404);

        if ($tagihan->status === 'Lunas') {
            return back()
                ->with(
                    'error',
                    'Tagihan tersebut sudah berstatus Lunas.'
                );
        }

        DB::table('tagihan_retribusi')
            ->where('id', $id)
            ->update([
                'status' => 'Lunas',
                'tanggal_bayar' => now(),
            ]);

        AuditLogger::log(
            'UPDATE_STATUS',
            'tagihan_retribusi',
            [
                'id' => $id,
                'status_sebelum' =>
                    $tagihan->status,

                'status_sesudah' =>
                    'Lunas',

                'tanggal_bayar' =>
                    now()->toDateTimeString(),
            ]
        );

        return back()
            ->with(
                'success',
                'Status tagihan berhasil diubah menjadi Lunas.'
            );
    }
}