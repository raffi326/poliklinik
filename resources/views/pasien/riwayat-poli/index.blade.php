<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>

        <a href="{{ route('pasien.daftar') }}" class="inline-flex items-center gap-2 px-5 py-2.5
                  bg-primary hover:bg-primary/90
                  text-white text-sm font-semibold
                  rounded-xl transition">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli
        </a>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2 border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    {{-- Head --}}
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4">Tanggal Daftar</th>
                            <th class="px-6 py-4">No Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Body --}}
                    <tbody>
                        @forelse($riwayats as $riwayat)
                        @php
                            $jadwal = $riwayat->jadwalPeriksa;
                            $sudahDiperiksa = $riwayat->periksas->isNotEmpty();
                        @endphp
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    {{ $jadwal->dokter->poli->nama_poli ?? '-' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $jadwal->dokter->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                @if($jadwal)
                                <div class="font-semibold text-slate-700">
                                    {{ $jadwal->hari }}, {{ optional($riwayat->tanggal_jadwal)->format('d/m/Y') ?? '-' }}
                                </div>
                                <div class="text-xs">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                    - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                </div>
                                @else
                                -
                                @endif
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ optional($riwayat->created_at)->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-100 font-bold text-slate-700">
                                    {{ $riwayat->no_antrian }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if($sudahDiperiksa)
                                <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                    <i class="fas fa-circle-check mr-1"></i>Sudah Diperiksa
                                </span>
                                @else
                                <span class="badge bg-amber-100 text-amber-700 border border-amber-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                    <i class="fas fa-hourglass-half mr-1"></i>Belum Diperiksa
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                @if($sudahDiperiksa)
                                <a href="{{ route('pasien.riwayat.show', $riwayat->id) }}"
                                    class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                                @else
                                <span class="text-xs text-slate-400">Menunggu pemeriksaan</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-inbox text-3xl"></i>
                                    <span>Belum ada riwayat pendaftaran poli</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>
