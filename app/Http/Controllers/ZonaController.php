<?php

namespace App\Http\Controllers;

use App\Helpers\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ZonaController extends Controller
{
    /**
     * Menampilkan daftar zona.
     */
    public function index(Request $request)
    {
        $query = DB::table('zona')
            ->orderBy('nama_ruas');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_ruas', 'like', "%{$search}%")
                    ->orWhere('kecamatan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status_zona')) {
            $query->where(
                'status_zona',
                $request->status_zona
            );
        }

        $zona = $query
            ->paginate(15)
            ->withQueryString();

        return view('zona.index', compact('zona'));
    }

    /**
     * Menampilkan form tambah zona.
     */
    public function create()
    {
        return view('zona.create');
    }

    /**
     * Menyimpan zona baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruas' => [
                'required',
                'string',
                'max:255',
            ],

            'kecamatan' => [
                'required',
                'string',
                'max:255',
            ],

            'status_zona' => [
                'required',
                'in:diizinkan,dilarang',
            ],

            'jam_mulai' => [
                'required',
                'date_format:H:i',
            ],

            'jam_selesai' => [
                'required',
                'date_format:H:i',
            ],

            'tarif_retribusi' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $id = DB::table('zona')
            ->insertGetId($validated);

        AuditLogger::log(
            'CREATE',
            'zona',
            [
                'id' => $id,
                'data' => $validated,
            ]
        );

        return redirect()
            ->route('zona.index')
            ->with(
                'success',
                'Zona berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan form edit zona.
     */
    public function edit(int $id)
    {
        $zona = DB::table('zona')
            ->where('id', $id)
            ->first();

        abort_if(!$zona, 404);

        return view(
            'zona.edit',
            compact('zona')
        );
    }

    /**
     * Memperbarui zona.
     */
    public function update(
        Request $request,
        int $id
    ) {
        $zona = DB::table('zona')
            ->where('id', $id)
            ->first();

        abort_if(!$zona, 404);

        $validated = $request->validate([
            'nama_ruas' => [
                'required',
                'string',
                'max:255',
            ],

            'kecamatan' => [
                'required',
                'string',
                'max:255',
            ],

            'status_zona' => [
                'required',
                'in:diizinkan,dilarang',
            ],

            'jam_mulai' => [
                'required',
                'date_format:H:i',
            ],

            'jam_selesai' => [
                'required',
                'date_format:H:i',
            ],

            'tarif_retribusi' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        DB::table('zona')
            ->where('id', $id)
            ->update($validated);

        AuditLogger::log(
            'UPDATE',
            'zona',
            [
                'id' => $id,
                'sebelum' => (array) $zona,
                'sesudah' => $validated,
            ]
        );

        return redirect()
            ->route('zona.index')
            ->with(
                'success',
                'Zona berhasil diperbarui.'
            );
    }

    /**
     * Menghapus zona.
     */
    public function destroy(int $id)
    {
        $zona = DB::table('zona')
            ->where('id', $id)
            ->first();

        abort_if(!$zona, 404);

        /*
         * Jangan hapus zona yang masih digunakan
         * oleh titik parkir.
         */
        $digunakan = DB::table('titik_parkir')
            ->where('zona_id', $id)
            ->exists();

        if ($digunakan) {
            return redirect()
                ->route('zona.index')
                ->with(
                    'error',
                    'Zona tidak dapat dihapus karena masih digunakan oleh titik parkir.'
                );
        }

        DB::table('zona')
            ->where('id', $id)
            ->delete();

        AuditLogger::log(
            'DELETE',
            'zona',
            [
                'id' => $id,
                'data' => (array) $zona,
            ]
        );

        return redirect()
            ->route('zona.index')
            ->with(
                'success',
                'Zona berhasil dihapus.'
            );
    }
}