@extends('layouts.umkm')

@section('title', 'Tambah Inovasi')
@section('navbar-title', 'Tambah Inovasi')

@section('content')
<div class="page-heading">
    <h1>Tambah Inovasi</h1>
    <p>Tambahkan inovasi yang telah atau sedang kamu kembangkan.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('umkm.inovasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Inovasi</label>
                <input type="text" name="nama_inovasi"
                    class="form-control"
                    placeholder="Masukkan nama inovasi">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori"
                    class="form-control"
                    placeholder="Contoh: Makanan, Teknologi, Pertanian">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                    class="form-control" rows="4"
                    placeholder="Jelaskan inovasi yang kamu kembangkan"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Inovasi</label>
                <input type="file" name="gambar" class="form-control"
                    accept="image/jpeg,image/png,image/jpg,image/webp">
                    
                @error('gambar')
                <div class="text-danger small mt-1">
                    Format gambar tidak valid. Gunakan JPG, JPEG, PNG, atau WEBP (maksimal 2 MB).
                </div>
                @enderror

                <small class="text-muted">
                    Format gambar: JPG, JPEG, PNG, atau WEBP.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Inovasi</label>
                <select name="status" class="form-select">
                    <option value="">Pilih Status</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Berjalan">Berjalan</option>
                    <option value="Rencana">Rencana</option>
                </select>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('umkm.inovasi.index') }}"
                    class="btn btn-light">Batal</a>

                <button type="submit" class="btn btn-primary">
                    Simpan Inovasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection