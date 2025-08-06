<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Manajemen Data Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Manajemen Data Buku</h1>

        <!-- Navigasi -->
        <div class="nav">
            <ul>
                <li><a href="{{ url('/kategori') }}">Kategori</a></li>
                <li><a href="{{ url('/penerbit') }}">Penerbit</a></li>
                <li><a href="{{ url('/buku') }}">Buku</a></li>
            </ul>
        </div>

        <h3>Daftar Kategori</h3>
        <a href="{{ route('kategori.create') }}" class="tombol">+ Tambah Kategori</a>

        <!-- Pesan sukses -->
        @if(session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif

        <!-- Tabel Kategori -->
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->nama_kategori }}</td>
                    <td>
                        <a href="{{ route('kategori.show', $r->id) }}" class="btn detail">Detail</a> |
                        <a href="{{ route('kategori.edit', $r->id) }}" class="btn edit">Edit</a> |
                        <form action="{{ route('kategori.destroy', $r->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn hapus" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align:center;">Belum ada kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer"> &copy; 2024 Hari Aspriyono </div>
    </div>
</body>
</html>
