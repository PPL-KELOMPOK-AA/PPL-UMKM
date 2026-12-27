@extends('layouts.umkm')

@section('title', 'Edit portofolio')
@section('navbar-title', 'Inovasi Saya')

@php
    $gambarLama = $inovasi->gambar;

    // File baru berupa link Cloudinary, file lama berupa path di storage
    if ($gambarLama && ! str_starts_with($gambarLama, 'https://')) {
        $gambarLama = asset('storage/' . $gambarLama);
    }
    $statusLama = old('status', $inovasi->status);
@endphp

@section('content')

<div class="page-heading">
    <a href="{{ route('umkm.inovasi.index') }}#portofolio" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Inovasi Saya</a>
    <h1>Edit portofolio</h1>
    <p>Portofolio dilihat investor saat membandingkan usahamu dengan UMKM lain.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Belum tersimpan. Periksa kolom yang ditandai merah.</div>
@endif

<div class="dua-kolom">
    <form action="{{ route('umkm.inovasi.update', $inovasi->id_inovasi) }}" method="POST" enctype="multipart/form-data" class="kartu" id="formInovasi">
        @csrf
        @method('PUT')

        <h2>Isi portofolio</h2>

        <div class="isian">
                <div>
                    <label for="nama_inovasi" class="form-label">Nama inovasi</label>
                    <input type="text" id="nama_inovasi" name="nama_inovasi" class="form-control @error('nama_inovasi') is-invalid @enderror" value="{{ old('nama_inovasi', $inovasi->nama_inovasi) }}" maxlength="255" required @error('nama_inovasi') aria-invalid="true" aria-describedby="nama_inovasi-salah" @enderror>
                    @error('nama_inovasi')
                        <p class="salah" id="nama_inovasi-salah">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $inovasi->kategori) }}" placeholder="Contoh: Makanan" maxlength="255" required @error('kategori') aria-invalid="true" aria-describedby="kategori-salah" @enderror>
                    @error('kategori')
                        <p class="salah" id="kategori-salah">{{ $message }}</p>
                    @enderror
                </div>

                <div class="penuh">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Apa yang kamu buat, untuk siapa, dan apa hasilnya" required @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-salah" @enderror>{{ old('deskripsi', $inovasi->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="salah" id="deskripsi-salah">{{ $message }}</p>
                    @enderror
                </div>

                <fieldset class="penuh">
                    <legend>Status</legend>
                    <div class="pilihan-status">
                        @foreach (['Rencana' => 'Belum dimulai', 'Berjalan' => 'Sedang dikerjakan', 'Selesai' => 'Sudah jadi atau dipakai'] as $nilai => $arti)
                            <label>
                                <input type="radio" name="status" value="{{ $nilai }}" class="form-check-input" required @checked($statusLama === $nilai)>
                                <span><strong>{{ $nilai }}</strong> {{ $arti }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="salah" id="status-salah">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="penuh">
                    <label for="gambar" class="form-label">Gambar <span class="fw-normal">(boleh kosong)</span></label>
                    <input type="file" id="gambar" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp" aria-describedby="gambar-bantuan pesan-format">
                    <p class="bantuan" id="gambar-bantuan">Kosongkan kalau gambarnya tidak diganti. JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                    <p class="salah" id="pesan-format" role="alert">@error('gambar'){{ $message }}@enderror</p>
                </div>
        </div>

        <div class="baris-tombol">
            <a href="{{ route('umkm.inovasi.index') }}#portofolio" class="btn-dashboard btn-dashboard-outline">Batal</a>
            <button type="submit" class="btn-dashboard">Simpan perubahan</button>
        </div>
    </form>

    <aside aria-label="Pratinjau">
        <p class="bantuan mt-0 mb-2">Pratinjau kartunya di Inovasi Saya</p>
        <div class="kartu-portofolio">
            <div class="gambar">
                <img id="pratinjauGambar" alt="" @if ($gambarLama) src="{{ $gambarLama }}" @else hidden @endif>
                <span id="tanpaGambar" @if ($gambarLama) hidden @endif><i class="bi bi-image" aria-hidden="true"></i> Belum ada gambar</span>
            </div>
            <div class="isi">
                <div class="atas"><span data-pratinjau="kategori">Kategori</span> <span class="status-badge info" id="pratinjauStatus">Status</span></div>
                <h3 data-pratinjau="nama_inovasi">Nama inovasi</h3>
                <p data-pratinjau="deskripsi">Deskripsi singkat</p>
            </div>
        </div>
    </aside>
</div>

@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('formInovasi');
        const gambar = document.getElementById('gambar');
        const pesan = document.getElementById('pesan-format');
        const foto = document.getElementById('pratinjauGambar');
        const tanpaFoto = document.getElementById('tanpaGambar');
        const fotoAwal = foto.getAttribute('src');
        const warnaStatus = { Rencana: 'pending', Berjalan: 'info', Selesai: '' };

        document.querySelectorAll('[data-pratinjau]').forEach(function (tujuan) {
            const sumber = document.getElementById(tujuan.dataset.pratinjau);
            const awal = tujuan.textContent;
            const tulis = () => { tujuan.textContent = sumber.value.trim() || awal; };

            sumber.addEventListener('input', tulis);
            tulis();
        });

        function tulisStatus() {
            const terpilih = form.querySelector('[name=status]:checked');
            const lencana = document.getElementById('pratinjauStatus');

            lencana.textContent = terpilih ? terpilih.value : 'Status';
            lencana.className = 'status-badge ' + (terpilih ? warnaStatus[terpilih.value] : 'muted');
        }

        form.addEventListener('change', tulisStatus);
        tulisStatus();

        gambar.addEventListener('change', function () {
            const file = gambar.files[0];
            let salah = '';

            if (file && !/\.(jpe?g|png|webp)$/i.test(file.name)) {
                salah = 'Format gambar harus JPG, PNG, atau WEBP.';
            } else if (file && file.size > 2 * 1024 * 1024) {
                salah = 'Ukuran gambar lebih dari 2 MB. Pilih yang lebih kecil.';
            }

            pesan.textContent = salah;
            gambar.classList.toggle('is-invalid', salah !== '');

            if (salah) {
                gambar.value = '';
            }

            const alamat = file && !salah ? URL.createObjectURL(file) : fotoAwal;
            foto.hidden = !alamat;
            tanpaFoto.hidden = !!alamat;

            if (alamat) {
                foto.src = alamat;
            }
        });
    })();
</script>
@endpush
