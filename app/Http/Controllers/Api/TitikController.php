<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TitikParkir;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TitikController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = TitikParkir::query()->with('zona:id,nama_ruas,kecamatan');

        if ($request->filled('kecamatan')) {
            $query->whereHas('zona', function ($q) use ($request) {
                $q->where('kecamatan', $request->string('kecamatan'));
            });
        }

        if ($request->filled('zona_id')) {
            $query->where('zona_id', $request->integer('zona_id'));
        }

        if ($request->filled('status_peta')) {
            $query->where('status_peta', $request->string('status_peta'));
        }

        $data = $query->get()->map(function (TitikParkir $titik) {
            return [
                'id' => $titik->id,
                'nama_titik' => $titik->nama_titik,
                'jenis_kendaraan' => $titik->jenis_kendaraan,
                'latitude' => (float) $titik->latitude,
                'longitude' => (float) $titik->longitude,
                'jam_operasional' => $titik->jam_operasional,
                'status_peta' => $titik->status_peta,
                'nama_ruas' => $titik->zona?->nama_ruas,
                'kecamatan' => $titik->zona?->kecamatan,
            ];
        });

        return response()->json([
            'data' => $data,
        ]);
    }
}
