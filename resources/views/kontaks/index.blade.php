<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontakly - Daftar Kontak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="app-topbar">
        <div class="app-topbar-inner">
            <a href="{{ route('kontaks.index') }}" class="app-brand">📞 Kontak<span class="brand-accent">ly</span></a>
            <div class="topbar-actions">
                @auth
                    <a href="{{ route('profile.edit') }}" class="topbar-user">Halo, {{ Auth::user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="dashboard-shell">
        <div class="dashboard-head">
            <div>
                <div class="eyebrow" style="color:#5b4cf0; margin-bottom:10px;">CONTACT DIRECTORY</div>
                <h1>Daftar kontak</h1>
                <p>Satu ruang sederhana untuk semua orang penting dalam hidupmu.</p>
            </div>
            <a href="{{ route('kontaks.create') }}" class="btn btn-primary">＋ Tambah kontak</a>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="stats-grid">
            <div class="stat-card"><span class="stat-icon">👥</span><small>Total kontak</small><strong>{{ $totalKontak }}</strong></div>
            <div class="stat-card"><span class="stat-icon">✓</span><small>Ditampilkan</small><strong>{{ $kontaks->count() }}</strong></div>
            <div class="stat-card"><span class="stat-icon">🔎</span><small>Status pencarian</small><strong>{{ $search !== '' ? 'Aktif' : 'Semua' }}</strong></div>
        </div>

        <section class="data-card">
            <div class="data-card-head">
                <div>
                    <h2>Semua kontak</h2>
                    <p>{{ $kontaks->total() }} kontak tersedia di direktori</p>
                </div>
            </div>
            <form method="GET" action="{{ route('kontaks.index') }}" class="search-bar">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari berdasarkan nama atau nomor telepon...">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('kontaks.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>

            @if ($kontaks->isEmpty())
                <div class="empty-state"><div style="font-size:42px;">📭</div><strong>Belum ada kontak</strong><span>Tambahkan kontak pertama untuk mulai membangun direktori.</span></div>
            @else
                <div class="table-wrap">
                    <table class="contact-table">
                        <thead><tr><th>Nama</th><th>Nomor telepon</th><th>Alamat</th><th>Aksi</th></tr></thead>
                        <tbody>
                        @foreach ($kontaks as $kontak)
                            <tr>
                                <td><div class="contact-person"><span class="avatar">{{ strtoupper(substr($kontak->nama, 0, 1)) }}</span>{{ $kontak->nama }}</div></td>
                                <td>{{ $kontak->no_telepon }}</td>
                                <td>{{ $kontak->alamat }}</td>
                                <td><div class="action-group"><a class="action-link" href="{{ route('kontaks.edit', $kontak) }}">Edit</a><form method="POST" action="{{ route('kontaks.destroy', $kontak) }}">@csrf @method('DELETE')<button class="action-link delete" onclick="return confirm('Hapus kontak ini?')" type="submit">Hapus</button></form></div></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($kontaks->hasPages())
                <div class="pagination">
                    @if ($kontaks->onFirstPage()) <span>‹</span> @else <a href="{{ $kontaks->previousPageUrl() }}">‹</a> @endif
                    @for ($page = 1; $page <= $kontaks->lastPage(); $page++)
                        @if ($page === $kontaks->currentPage()) <span class="active">{{ $page }}</span> @else <a href="{{ $kontaks->url($page) }}">{{ $page }}</a> @endif
                    @endfor
                    @if ($kontaks->hasMorePages()) <a href="{{ $kontaks->nextPageUrl() }}">›</a> @else <span>›</span> @endif
                </div>
            @endif
        </section>
    </main>
</body>
</html>
