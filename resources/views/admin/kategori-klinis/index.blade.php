@extends('layout.main')

@section('content')
<div class="content">
    <h2>Daftar Kategori Klinis</h2>
    <table class="tabel-struktur">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori Klinis</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoriKlinis as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_kategori_klinis }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
