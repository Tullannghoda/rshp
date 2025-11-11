@extends('layout.main')

@section('content')
<div class="content">
    <h2>Daftar Role</h2>
    <table class="tabel-struktur">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($role as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_role }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
