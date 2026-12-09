@extends('layouts.app')

@section('judul', 'Jumlah Peminjaman')

@section('isi')

<h2>Jumlah Peminjaman Anggota</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Jumlah Peminjaman</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->peminjaman_count }}</td>
    </tr>
    @endforeach
</table>

@endsection
