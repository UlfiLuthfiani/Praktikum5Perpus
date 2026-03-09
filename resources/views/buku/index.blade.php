@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('content')

<div class="page-header">
    <div>
        <h1>Koleksi Buku</h1>
        <p>Kelola seluruh koleksi buku perpustakaan</p>
    </div>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Semua Buku</span>
        <span class="badge badge-isbn">{{ $bukus->total() }} judul</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $buku)
                <tr>
                    <td style="color:var(--muted); font-family:'JetBrains Mono',monospace; font-size:0.78rem;">
                        {{ $loop->iteration + ($bukus->currentPage() - 1) * $bukus->perPage() }}
                    </td>
                    <td><span class="badge badge-isbn">{{ $buku->isbn }}</span></td>
                    <td>
                        <div style="font-weight:600; color:var(--brown-dk);">{{ $buku->judul }}</div>
                        <div style="font-size:0.78rem; color:var(--muted); margin-top:2px;">{{ $buku->penerbit }}</div>
                    </td>
                    <td style="color:var(--muted);">{{ $buku->penulis }}</td>
                    <td><span class="badge badge-kategori">{{ $buku->kategori }}</span></td>
                    <td style="font-family:'JetBrains Mono',monospace; font-size:0.82rem; color:var(--muted);">{{ $buku->tahun_terbit }}</td>
                    <td>
                        @if($buku->stok > 0)
                            <span class="badge badge-stok-ada">{{ $buku->stok }} tersedia</span>
                        @else
                            <span class="badge badge-stok-habis">Habis</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('buku.show', $buku) }}" class="btn btn-secondary btn-sm">Lihat</a>
                            <a href="{{ route('buku.edit', $buku) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="{{ route('buku.destroy', $buku) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="icon">📭</div>
                            <h3>Belum ada koleksi buku</h3>
                            <p>Klik "Tambah Buku" untuk menambahkan buku pertama.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bukus->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-info">
            Menampilkan {{ $bukus->firstItem() }}–{{ $bukus->lastItem() }} dari {{ $bukus->total() }} buku
        </div>
        <div class="pagination">{{ $bukus->links() }}</div>
    </div>
    @endif
</div>

@endsection