@extends('exports.layout-pdf', ['judul' => 'Data Obat', 'total' => $obats->count()])

@section('content')
<table>
    <thead>
        <tr>
            <th class="text-center">No</th>
            <th>Nama Obat</th>
            <th>Kemasan</th>
            <th class="text-right">Harga</th>
            <th class="text-center">Stok</th>
        </tr>
    </thead>
    <tbody>
        @forelse($obats as $obat)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $obat->nama_obat }}</td>
            <td>{{ $obat->kemasan ?? '-' }}</td>
            <td class="text-right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
            <td class="text-center">{{ $obat->stok }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="empty">Belum ada data obat</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
