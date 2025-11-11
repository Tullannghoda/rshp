@extends('layout.main')

@section('content')
<div class="content">
    <h2>Daftar Jenis Hewan</h2>
    <table class="tabel-struktur"> <!-- Gunakan class tabel-struktur dari CSS-mu -->
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jenis Hewan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jenisHewan as $index => $hewan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $hewan->nama_jenis_hewan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
