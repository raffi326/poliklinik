<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    /**
     * Menampilkan semua pendaftaran poli milik pasien yang sedang login,
     * diurutkan dari pendaftaran terbaru.
     */
    public function index()
    {
        $riwayats = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas',
        ])
            ->where('id_pasien', Auth::id())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat-poli.index', compact('riwayats'));
    }

    /**
     * Detail pemeriksaan: catatan dokter, daftar obat, dan total biaya.
     * Hanya bisa dibuka oleh pemilik pendaftaran dan jika sudah diperiksa.
     */
    public function show($id)
    {
        $daftarPoli = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->findOrFail($id);

        $periksa = $daftarPoli->periksas->sortByDesc('tgl_periksa')->first();

        if (! $periksa) {
            return redirect()
                ->route('pasien.riwayat.index')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat-poli.show', compact('daftarPoli', 'periksa'));
    }
}
