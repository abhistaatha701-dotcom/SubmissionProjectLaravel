<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;

class BeritaController extends Controller
{
    // Menampilkan semua data berita
    public function index()
    {
        $beritas = Berita::latest()->get();

        return view('berita.index', compact('beritas'));
    }

    // Menampilkan form tambah berita
    public function create()
    {
        return view('berita.create');
    }

    // Menyimpan berita ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul_berita' => 'required',
            'isi_berita' => 'required',
            'kategori_berita' => 'required',
        ]);

        Berita::create($request->only([
            'judul_berita',
            'isi_berita',
            'kategori_berita',
        ]));

        return redirect('/berita')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
