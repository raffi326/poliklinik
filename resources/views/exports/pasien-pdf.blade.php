@extends('exports.layout-pdf', ['judul' => 'Data Pasien', 'total' => $pasiens->count()])

@section('content')
<table>
    <thead>
        <tr>
            <th class="text-center">No</th>
            <th>No. RM</th>
            <th>Nama Pasien</th>
            <th>Email</th>
            <th>No. KTP</th>
            <th>No. HP</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasiens as $pasien)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $pasien->no_rm ?? '-' }}</td>
            <td>{{ $pasien->nama }}</td>
            <td>{{ $pasien->email }}</td>
            <td>{{ $pasien->no_ktp ?? '-' }}</td>
            <td>{{ $pasien->no_hp ?? '-' }}</td>
            <td>{{ $pasien->alamat ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="7" class="empty">Belum ada data pasien</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
