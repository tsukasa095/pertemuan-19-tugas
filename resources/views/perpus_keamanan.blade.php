<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Keamanan E-Perpustakaan (Anti-XSS &amp; Anti-SQLi)</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; padding: 25px; color: #1e293b; }
        .banner { max-width: 1100px; margin: 0 auto 20px; background: #1e3a8a; color: white; padding: 18px 24px; border-radius: 10px; }
        .grid { display: flex; gap: 20px; max-width: 1100px; margin: auto; align-items: flex-start; flex-wrap: wrap; }
        .card { flex: 1; min-width: 340px; background: white; padding: 22px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h3 { margin-top: 0; color: #1e3a8a; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 9px; margin: 6px 0 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background: #1e3a8a; color: white; border: none; padding: 9px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 9px; text-align: left; }
        th { background: #1e3a8a; color: white; }
        .alert-ok { background: #dcfce7; color: #15803d; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; }
        .alert-err { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; }
        .ulasan-box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 12px; border-radius: 6px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="banner">
        <h2 style="margin:0;">Portal E-Perpustakaan Kampus — Uji Mitigasi XSS &amp; SQL Injection</h2>
    </div>

    <div class="grid">
        <!-- PANEL 1: PENCARIAN KATALOG ANTI-SQL INJECTION -->
        <div class="card">
            <h3>1. Pencarian Katalog Buku (Eloquent Binding)</h3>
            <form method="GET" action="{{ url('/perpus/keamanan') }}">
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari Kode/Judul (Uji: ' OR '1'='1)">
                <select name="sort">
                    <option value="kode_buku" {{ $sort === 'kode_buku' ? 'selected' : '' }}>Urutkan: Kode Buku</option>
                    <option value="judul_buku" {{ $sort === 'judul_buku' ? 'selected' : '' }}>Urutkan: Judul Buku</option>
                </select>
                <button type="submit">Cari Katalog</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar_buku as $b)
                        <tr>
                            <td><b>{{ $b->kode_buku }}</b></td>
                            <td>{{ $b->judul_buku }}</td>
                            <td>{{ $b->penulis }}</td>
                            <td>{{ $b->stok }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Data buku tidak ditemukan (Payload SQLi berhasil ditangkal).</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PANEL 2: ULASAN PEMBACA ANTI-XSS & VALIDASI URL -->
        <div class="card">
            <h3>2. Forum Ulasan Buku (Blade Escaping &amp; @csrf)</h3>

            @if (session('sukses'))
                <div class="alert-ok">{{ session('sukses') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-err">
                    @foreach ($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ url('/perpus/keamanan/ulasan') }}">
                @csrf
                <input type="text" name="nama_pembaca" value="{{ old('nama_pembaca') }}" placeholder="Nama Pembaca" required>
                <input type="text" name="link_referensi" value="{{ old('link_referensi') }}" placeholder="Link Referensi Opsional (https://...)">
                <textarea name="ulasan" rows="3" placeholder="Tulis ulasan atau uji payload XSS..." required>{{ old('ulasan') }}</textarea>
                <button type="submit">Kirim Ulasan</button>
            </form>

            @foreach ($ulasan_buku as $u)
                <div class="ulasan-box">
                    <b>{{ $u->nama_pembaca }}</b>
                    @if ($u->link_referensi)
                        — <a href="{{ $u->link_referensi }}" target="_blank" rel="noopener noreferrer">Referensi</a>
                    @endif
                    <br>
                    {{ $u->ulasan }}
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
