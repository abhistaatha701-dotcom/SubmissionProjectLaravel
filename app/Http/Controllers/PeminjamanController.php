<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // 1. INNER JOIN
    public function inner()
    {
        $data = Peminjaman::join(
            'anggotas',
            'anggotas.id',
            '=',
            'peminjamans.anggota_id'
        )
        ->join(
            'bukus',
            'bukus.id',
            '=',
            'peminjamans.buku_id'
        )
        ->select(
            'anggotas.nama',
            'bukus.judul',
            'peminjamans.tanggal_pinjam'
        )
        ->get();

        return view('join.inner', compact('data'));
    }

    // 2. LEFT JOIN
    public function left()
    {
        $data = Anggota::leftJoin(
            'peminjamans',
            'anggotas.id',
            '=',
            'peminjamans.anggota_id'
        )
        ->select(
            'anggotas.nama',
            'peminjamans.tanggal_pinjam'
        )
        ->get();

        return view('join.left', compact('data'));
    }

    // 3. RELASI ELOQUENT
    public function relasi()
    {
        $data = Peminjaman::with([
            'anggota',
            'buku'
        ])->get();

        return view('join.relasi', compact('data'));
    }

    // 4. HAS
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    // 5. WITH COUNT
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }
}
