@extends('layouts.app')

@section('judul', 'Anggota Aktif')

@section('isi')

<h2>Data Anggota Aktif</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
    </tr>
    @endforeach
</table>

@endsection
