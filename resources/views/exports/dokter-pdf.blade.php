@extends('exports.layout-pdf', ['judul' => 'Data Dokter', 'total' => $dokters->count()])

@section('content')
<table>
    <thead>
        <tr>
            <th class="text-center">No</th>
            <th>Nama Dokter</th>
            <th>Email</th>
            <th>No. KTP</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th>Poli</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dokters as $dokter)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $dokter->nama }}</td>
            <td>{{ $dokter->email }}</td>
            <td>{{ $dokter->no_ktp ?? '-' }}</td>
            <td>{{ $dokter->no_hp ?? '-' }}</td>
            <td>{{ $dokter->alamat ?? '-' }}</td>
            <td>{{ $dokter->poli->nama_poli ?? 'Belum Dipilih' }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="empty">Belum ada data dokter</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
