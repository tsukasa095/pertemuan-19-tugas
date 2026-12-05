<?php

namespace App\Http\Controllers;

use App\Models\KoleksiBuku;
use App\Models\UlasanBuku;
use Illuminate\Http\Request;

class PerpusKeamananController extends Controller
{
    public function index(Request $request)
    {
        // Isi data awal buku otomatis jika tabel kosong
        if (KoleksiBuku::count() === 0) {
            $bukuAwal = [
                ['kode_buku' => 'BK-001', 'judul_buku' => 'Rekayasa Keamanan Aplikasi Web', 'penulis' => 'Septa, S.Kom., M.Kom.', 'stok' => 5],
                ['kode_buku' => 'BK-002', 'judul_buku' => 'Pemrograman Laravel Tingkat Lanjut', 'penulis' => 'Dr. Budi Santoso', 'stok' => 3],
                ['kode_buku' => 'BK-003', 'judul_buku' => 'Arsitektur Basis Data MySQL', 'penulis' => 'Rina Wijaya, M.T.', 'stok' => 4],
            ];

            foreach ($bukuAwal as $b) {
                KoleksiBuku::firstOrCreate(['kode_buku' => $b['kode_buku']], $b);
            }
        }

        // 1. Whitelist kolom pengurutan (Mencegah SQLi pada orderBy)
        $kolomValid = ['kode_buku', 'judul_buku'];
        $sortInput  = $request->query('sort', 'kode_buku');
        $sort       = in_array($sortInput, $kolomValid, true) ? $sortInput : 'kode_buku';

        // 2. Pencarian aman menggunakan Eloquent Parameter Binding
        $keyword = $request->query('q');
        $query   = KoleksiBuku::query();

        if (!empty($keyword)) {
            $query->where(function ($sub) use ($keyword) {
                $sub->where('kode_buku', 'like', '%' . $keyword . '%')
                    ->orWhere('judul_buku', 'like', '%' . $keyword . '%');
            });
        }

        $daftar_buku = $query->orderBy($sort, 'asc')->get();
        $ulasan_buku = UlasanBuku::latest()->get();

        return view('perpus_keamanan', [
            'daftar_buku' => $daftar_buku,
            'ulasan_buku' => $ulasan_buku,
            'keyword'     => $keyword,
            'sort'        => $sort,
        ]);
    }

    public function simpanUlasan(Request $request)
    {
        // Validasi ketat server-side + validasi protokol URL (http/https) anti-XSS href
        $validated = $request->validate([
            'nama_pembaca'   => 'required|string|max:80',
            'link_referensi' => 'nullable|url:http,https|max:200',
            'ulasan'         => 'required|string|max:400',
        ]);

        UlasanBuku::create($validated);

        return redirect('/perpus/keamanan')
            ->with('sukses', 'Ulasan berhasil disimpan dan dinetralkan oleh Blade Auto-Escaping!');
    }
}
