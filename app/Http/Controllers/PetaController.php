<?php

namespace App\Http\Controllers;

use App\Models\TitikParkir;
use App\Models\Zona;
use Illuminate\View\View;

class PetaController extends Controller
{
    public function index(): View
    {
        $zonas = Zona::orderBy('nama_ruas')->get();
        $kecamatans = Zona::distinct()->orderBy('kecamatan')->pluck('kecamatan');

        return view('peta.index', compact('zonas', 'kecamatans'));
    }

    public function detail(int $id): View
    {
        $titik = TitikParkir::with(['zona', 'korwil', 'perizinan'])->findOrFail($id);

        return view('peta.detail', compact('titik'));
    }
}
