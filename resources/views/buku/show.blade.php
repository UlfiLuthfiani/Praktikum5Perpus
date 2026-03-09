@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

<div class="page-header">
    <div>
        <h1>Detail Buku</h1>
        <p>Informasi lengkap koleksi buku</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">← Kembali</a>
        <a href="{{ route('buku.edit', $buku) }}" class="btn btn-primary">✏️ Edit</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title" style="font-style:italic;">{{ $buku->judul }}</span>
        <span class="badge badge-isbn">{{ $buku->isbn }}</span>
    </div>

    <div class="detail-grid">
        <div class="detail-item">
            <div class="detail-label">ISBN</div>
            <div class="detail-value">
                <span class="badge badge-isbn" style="font-size:0.85rem;">{{ $buku->isbn }}</span>
            </div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Judul Buku</div>
            <div class="detail-value" style="font-family:'Lora',serif; font-weight:600; color:var(--brown-dk);">
                {{ $buku->judul }}
            </div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Penulis</div>
            <div class="detail-value">{{ $buku->penulis }}</div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Penerbit</div>
            <div class="detail-value">{{ $buku->penerbit }}</div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Tahun Terbit</div>
            <div class="detail-value" style="font-family:'JetBrains Mono',monospace;">{{ $buku->tahun_terbit }}</div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Kategori</div>
            <div class="detail-value">
                <span class="badge badge-kategori" style="font-size:0.82rem;">{{ $buku->kategori }}</span>
            </div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Stok Tersedia</div>
            <div class="detail-value">
                @if($buku->stok > 0)
                    <span class="badge badge-stok-ada" style="font-size:0.85rem;">{{ $buku->stok }}</span>
                @else
                    <span class="badge badge-stok-habis" style="font-size:0.85rem;">Stok Habis</span>
                @endif
            </div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Ditambahkan</div>
            <div class="detail-value" style="font-size:0.85rem; color:var(--muted);">
                {{ $buku->created_at ? $buku->created_at->format('d F Y, H:i') : '-' }}
            </div>
        </div>
    </div>
</div>

<div class="danger-zone">
    <div class="danger-zone-text">
        <h4>Hapus Buku Ini</h4>
        <p>Data buku akan dihapus permanen dan tidak dapat dipulihkan kembali.</p>
    </div>
    <form action="{{ route('buku.destroy', $buku) }}" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus buku ini? Tindakan ini tidak bisa dibatalkan.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">🗑️ Hapus Buku</button>
    </form>
</div>

@endsection