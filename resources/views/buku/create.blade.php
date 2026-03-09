@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="page-header">
    <div>
        <h1>Tambah Buku</h1>
        <p>Daftarkan buku baru ke koleksi perpustakaan</p>
    </div>
    <a href="{{ route('buku.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Formulir Data Buku</span>
    </div>

    @if($errors->any())
    <div style="margin:1.25rem 1.75rem 0;">
        <div class="alert alert-error">
            <span>✕</span>
            <div>
                <strong>Mohon perbaiki kesalahan berikut:</strong>
                <ul style="margin-top:0.3rem; padding-left:1.2rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div class="form-grid">

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn"
                       value="{{ old('isbn') }}"
                       placeholder="Contoh: 978-602-123-456-7"
                       class="{{ $errors->has('isbn') ? 'is-invalid' : '' }}"
                       maxlength="20">
                @error('isbn') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit"
                       value="{{ old('tahun_terbit') }}"
                       placeholder="Contoh: 2023"
                       class="{{ $errors->has('tahun_terbit') ? 'is-invalid' : '' }}"
                       min="1900" max="{{ date('Y') }}">
                @error('tahun_terbit') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group full">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul"
                       value="{{ old('judul') }}"
                       placeholder="Contoh: Pemrograman Laravel untuk Pemula"
                       class="{{ $errors->has('judul') ? 'is-invalid' : '' }}">
                @error('judul') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis"
                       value="{{ old('penulis') }}"
                       placeholder="Contoh: Budi Santoso"
                       class="{{ $errors->has('penulis') ? 'is-invalid' : '' }}">
                @error('penulis') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit"
                       value="{{ old('penerbit') }}"
                       placeholder="Contoh: Gramedia Pustaka Utama"
                       class="{{ $errors->has('penerbit') ? 'is-invalid' : '' }}">
                @error('penerbit') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="{{ $errors->has('kategori') ? 'is-invalid' : '' }}">
                    <option value="">-- Pilih Kategori --</option>
                    @php
                        $kategoriList = ['Teknologi & Komputer','Sains & Matematika','Sosial & Humaniora','Ekonomi & Bisnis','Kesehatan & Kedokteran','Hukum','Pendidikan','Sastra & Fiksi','Sejarah & Budaya','Agama & Filsafat','Lainnya'];
                    @endphp
                    @foreach($kategoriList as $k)
                        <option value="{{ $k }}" {{ old('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kategori') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok</label>
                <input type="number" id="stok" name="stok"
                       value="{{ old('stok', 1) }}"
                       placeholder="Contoh: 5"
                       class="{{ $errors->has('stok') ? 'is-invalid' : '' }}"
                       min="0">
                @error('stok') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

        </div>
        <div class="form-footer">
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">📥 Simpan Buku</button>
        </div>
    </form>
</div>

@endsection