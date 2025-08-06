@include('layout.header')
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
                @endforeach
            </tbody>
        </table>
        @include('layout.footer')
