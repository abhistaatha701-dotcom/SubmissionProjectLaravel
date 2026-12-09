@extends('layouts.app')

@section('judul', 'Left Join')

@section('isi')

<h2>Left Join: Data Semua Anggota</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->tanggal_pinjam ?? 'Belum meminjam' }}</td>
    </tr>
    @endforeach
</table>

@endsection
