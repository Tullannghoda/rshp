@extends('layout.main')

@section('content')
<div class="content">
    <h2>Daftar Kategori</h2>
    <table class="tabel-struktur">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategori as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_kategori }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
