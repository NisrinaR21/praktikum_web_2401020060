<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuController extends Controller
{
    // Fungsi untuk menampilkan daftar buku dan fitur pencarian
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        
        // Memfilter data dari Model berdasarkan input pencarian (case-insensitive)
        $buku = array_values(array_filter(Buku::contoh(), 
            fn ($item) => $cari === '' || stripos($item['judul'], $cari) !== false
        ));
        
        return view('buku.index', compact('buku', 'cari'));
    }

    // Fungsi untuk menampilkan detail spesifik 1 buku
    public function show(string $kode): View
    {
        foreach (Buku::contoh() as $item) {
            if ($item['kode'] === $kode) {
                return view('buku.show', ['buku' => $item]);
            }
        }
        
        // Jika kode buku tidak ditemukan di dalam array, tampilkan error 404
        abort(404);
    }
}