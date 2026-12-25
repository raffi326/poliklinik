<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DaftarPoli extends Model
{
    protected $table = 'daftar_poli';

    protected $fillable = [
        'id_pasien',
        'id_jadwal',
        'keluhan',
        'no_antrian'
    ];

    public function pasien()
    {
        return $this->belongsTo(User::class, 'id_pasien');
    }

    public function jadwalPeriksa()
    {
        return $this->belongsTo(JadwalPeriksa::class, 'id_jadwal');
    }

    public function periksas()
    {
        return $this->hasMany(Periksa::class, 'id_daftar_poli');
    }

    /**
     * Tanggal jadwal periksa: tanggal hari praktik dokter (Senin, Selasa, dst.)
     * yang paling dekat sejak tanggal pendaftaran.
     */
    public function getTanggalJadwalAttribute(): ?Carbon
    {
        $hariMap = [
            'minggu' => Carbon::SUNDAY, 'senin' => Carbon::MONDAY, 'selasa' => Carbon::TUESDAY,
            'rabu' => Carbon::WEDNESDAY, 'kamis' => Carbon::THURSDAY, 'jumat' => Carbon::FRIDAY,
            "jum'at" => Carbon::FRIDAY, 'sabtu' => Carbon::SATURDAY,
        ];

        $hari = strtolower(trim($this->jadwalPeriksa->hari ?? ''));

        if (! isset($hariMap[$hari]) || ! $this->created_at) {
            return null;
        }

        $tanggal = $this->created_at->copy()->startOfDay();

        return $tanggal->dayOfWeek === $hariMap[$hari] ? $tanggal : $tanggal->next($hariMap[$hari]);
    }
}