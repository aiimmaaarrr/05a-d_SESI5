<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Menampilkan daftar resource
    public function index()
    {
        $data_buku = [
            ['id' => 1, 'judul' => 'Belajar Laravel', 'pengarang' => 'Budi', 'tahun' => 2023],
            ['id' => 2, 'judul' => 'Pemrograman PHP', 'pengarang' => 'Ani', 'tahun' => 2022],
            ['id' => 3, 'judul' => 'Database MySQL', 'pengarang' => 'Citra', 'tahun' => 2024],
        ];
        return view('perpus_index', compact('data_buku'));
    }

    // Menampilkan form untuk membuat resource baru
    public function create()
    {
        //
    }

    // Menyimpan resource baru ke database
    public function store(Request $request)
    {
        //
    }

    // Menampilkan resource tertentu
    public function show($id)
    {
        return "Anda sedang melihat detail buku dengan Kode: " . $id;
    }

    // Menampilkan form untuk mengedit resource
    public function edit($id)
    {
        //
    }

    // Mengupdate resource tertentu
    public function update(Request $request, $id)
    {
        //
    }

    // Menghapus resource tertentu
    public function destroy($id)
    {
        //
    }
}