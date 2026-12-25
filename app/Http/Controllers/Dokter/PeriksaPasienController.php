<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $daftarPoli = $this->daftarPoliMilikDokter($id);

        if ($daftarPoli->periksas()->exists()) {
            return redirect()
                ->route('periksa-pasien.index')
                ->with('error', 'Pasien ini sudah diperiksa.');
        }

        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer',
        ]);

        $daftarPoli = $this->daftarPoliMilikDokter($request->id_daftar_poli);

        if ($daftarPoli->periksas()->exists()) {
            return redirect()
                ->route('periksa-pasien.index')
                ->with('error', 'Pasien ini sudah diperiksa.');
        }

        $obatIds = json_decode($request->obat_json, true);
        $obatIds = is_array($obatIds) ? array_unique(array_map('intval', $obatIds)) : [];

        // Simpan pemeriksaan, resep, dan kurangi stok obat dalam satu transaksi.
        // Jika ada stok obat yang habis, seluruh proses dibatalkan (rollback).
        DB::transaction(function () use ($request, $obatIds) {
            $obats = Obat::whereIn('id', $obatIds)->lockForUpdate()->get();

            foreach ($obats as $obat) {
                if ($obat->stok < 1) {
                    throw ValidationException::withMessages([
                        'obat_json' => "Stok obat {$obat->nama_obat} habis, silakan pilih obat lain.",
                    ]);
                }
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $request->id_daftar_poli,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                // biaya dihitung ulang dari harga obat di database + biaya jasa dokter
                'biaya_periksa' => $obats->sum('harga') + 150000,
            ]);

            foreach ($obats as $obat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $obat->id,
                ]);

                $obat->decrement('stok');
            }
        });

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }

    /**
     * Ambil data pendaftaran yang jadwalnya milik dokter yang sedang login.
     */
    private function daftarPoliMilikDokter($id): DaftarPoli
    {
        return DaftarPoli::whereHas('jadwalPeriksa', function ($query) {
            $query->where('id_dokter', Auth::id());
        })->findOrFail($id);
    }
}
