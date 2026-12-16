@extends('layouts.umkm')

@section('title', 'Edit Inovasi')
@section('navbar-title', 'Edit Inovasi')

@section('content')
<div class="page-heading">
    <h1>Edit Inovasi</h1>
    <p>Perbarui informasi inovasi yang telah kamu tambahkan.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('umkm.inovasi.update', $inovasi->id_inovasi) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Inovasi</label>
                <input type="text"
                    name="nama_inovasi"
                    class="form-control"
                    value="{{ old('nama_inovasi', $inovasi->nama_inovasi) }}"
                    placeholder="Masukkan nama inovasi">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text"
                    name="kategori"
                    class="form-control"
                    value="{{ old('kategori', $inovasi->kategori) }}"
                    placeholder="Masukkan kategori inovasi">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                    class="form-control"
                    rows="4"
                    placeholder="Jelaskan inovasi yang kamu kembangkan">{{ old('deskripsi', $inovasi->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Inovasi</label>

                @if($inovasi->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $inovasi->gambar) }}"
                        alt="Gambar Inovasi"
                        style="width: 150px; height: 120px; object-fit: cover;"
                        class="rounded">
                </div>
                @endif

                <input type="file"
                    name="gambar"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                    onchange="validasiFormatGambar(this)">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, atau WEBP.
                </small>

                <div id="pesan-format" class="text-danger small mt-1"></div>

                @error('gambar')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Status Inovasi</label>
        <select name="status" class="form-select">
            <option value="">Pilih Status</option>

            <option value="Selesai"
                {{ old('status', $inovasi->status) == 'Selesai' ? 'selected' : '' }}>
                Selesai
            </option>

            <option value="Berjalan"
                {{ old('status', $inovasi->status) == 'Berjalan' ? 'selected' : '' }}>
                Berjalan
            </option>

            <option value="Rencana"
                {{ old('status', $inovasi->status) == 'Rencana' ? 'selected' : '' }}>
                Rencana
            </option>
        </select>
    </div>

    <div class="d-flex gap-2 justify-content-end mt-4">
        <a href="{{ route('umkm.inovasi.index') }}"
            class="btn btn-light">
            Batal
        </a>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>
    </div>

    </form>
</div>
</div>
@endsection