@extends('layouts.umkm')

@php $revisi = isset($penawaran); @endphp

@section('title', $revisi ? 'Perbaiki Proposal' : 'Ajukan Proposal')
@section('navbar-title', $revisi ? 'Perbaiki Proposal' : 'Ajukan Proposal')

@push('styles')
<style>
    .kotak-dana {
        display: flex;
        align-items: center;
        border: 1px solid var(--kontrol);
        border-radius: 14px;
        background: var(--white);
    }

    [data-bs-theme='dark'] .kotak-dana {
        background: var(--isian);
    }

    .kotak-dana:focus-within {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(93, 128, 179, 0.22);
    }

    .kotak-dana span {
        white-space: nowrap;
        padding-left: 14px;
        color: var(--text-muted);
        font-weight: 600;
    }

    .kotak-dana .form-control {
        border: 0;
        background-color: transparent;
        box-shadow: none;
    }

    .currency-live-preview {
        display: none;
        margin: 6px 0 0;
        color: var(--hijau);
        font-size: 14px;
        font-weight: 700;
    }

    .upload-dropzone {
        display: block;
        padding: 30px 20px;
        border: 2px dashed var(--kontrol);
        border-radius: 20px;
        color: var(--text-muted);
        font-size: 14px;
        text-align: center;
        cursor: pointer;
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }

    .upload-dropzone:hover,
    .upload-dropzone.dragover {
        border-color: var(--aksen);
        background: var(--lembut);
    }

    #file_proposal:focus-visible + .upload-dropzone {
        outline: 3px solid var(--blue);
        outline-offset: 3px;
    }

    .upload-dropzone i {
        display: block;
        margin-bottom: 8px;
        color: var(--aksen);
        font-size: 26px;
        line-height: 1;
    }

    .upload-dropzone strong {
        display: block;
        color: var(--navy);
        font-size: 15px;
        font-weight: 700;
    }

    .file-preview-card {
        display: none;
        align-items: center;
        gap: 14px;
        margin-top: 14px;
        padding: 12px 12px 12px 16px;
        border-radius: 18px;
        background: var(--isian);
    }

    .file-preview-icon {
        font-size: 22px;
    }

    .file-preview-info {
        min-width: 0;
        flex: 1;
        color: var(--text-muted);
        font-size: 13px;
    }

    .file-preview-name {
        color: var(--navy);
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .alur {
        margin: 18px 0 0;
        padding: 0;
        list-style: none;
        counter-reset: alur;
    }

    .alur li {
        position: relative;
        padding: 3px 0 22px 46px;
        color: var(--text-muted);
        font-size: 14px;
        counter-increment: alur;
    }

    .alur li:last-child {
        padding-bottom: 0;
    }

    .alur li::before {
        content: counter(alur);
        width: 30px;
        height: 30px;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--blue-soft);
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
    }

    .alur li:not(:last-child)::after {
        content: '';
        width: 2px;
        position: absolute;
        top: 34px;
        bottom: 4px;
        left: 14px;
        background: var(--border);
    }

    .alur strong {
        display: block;
        color: var(--navy);
        font-size: 15px;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    @if ($revisi)
        <a href="{{ route('umkm.inovasi.index') }}#penawaran" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Inovasi Saya</a>
        <h1>Perbaiki proposal</h1>
        <p>{{ $proposal->judul }}</p>
    @else
        <h1>Ajukan proposal</h1>
        <p>Begitu terkirim, proposalmu langsung tampil di daftar investor.</p>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <a href="{{ route('umkm.inovasi.index') }}#penawaran" class="alert-link">Lihat statusnya</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        @if ($errors->has('revisi'))
            {{ $errors->first('revisi') }}
        @elseif ($revisi)
            Perbaikan belum terkirim. Periksa kolom yang ditandai merah. Kalau tadi mengganti dokumen, pilih ulang berkasnya.
        @else
            Proposal belum terkirim. Periksa kolom yang ditandai merah, lalu pilih ulang berkasnya.
        @endif
    </div>
@endif

<div class="dua-kolom">
    <form action="{{ $revisi ? route('umkm.proposal.kirim-revisi', $proposal->id_proposal) : route('umkm.proposal.ajukan') }}" method="POST" enctype="multipart/form-data" id="proposalForm" class="kartu">
        @csrf
        @if ($revisi)
            @method('PUT')
        @endif

        <h2>Isi proposal</h2>
        @if ($revisi)
            <p class="kotak-catatan"><strong>Catatan pemerintah:</strong> {{ $penawaran->catatan_pemerintah ?: 'Tidak ada catatan.' }}</p>
        @else
            <p>Semua kolom wajib diisi.</p>
        @endif

        <div class="isian">
            <div class="penuh">
                <label for="judul" class="form-label">Judul proyek</label>
                <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $proposal->judul ?? '') }}" placeholder="Contoh: Pengering biji kopi tenaga surya" maxlength="255" required @error('judul') aria-invalid="true" aria-describedby="judul-salah" @enderror>
                @error('judul')
                    <p class="salah" id="judul-salah">{{ $message }}</p>
                @enderror
            </div>

            @unless ($revisi)
            <div class="penuh">
                <label for="dana_dibutuhkan" class="form-label">Dana yang dibutuhkan</label>
                <div class="kotak-dana">
                    <span aria-hidden="true">Rp</span>
                    <input type="number" name="dana_dibutuhkan" id="dana_dibutuhkan" class="form-control" value="{{ old('dana_dibutuhkan') }}" min="1000" step="1" inputmode="numeric" placeholder="50000000" required @error('dana_dibutuhkan') aria-invalid="true" aria-describedby="dana_dibutuhkan-salah" @else aria-describedby="dana_dibutuhkan-bantuan" @enderror>
                </div>
                <p id="currencyPreview" class="currency-live-preview"><span id="currencyText">Rp0</span></p>
                <p class="bantuan" id="dana_dibutuhkan-bantuan">Tulis angkanya saja. Investor hanya bisa menawar kalau dananya cukup untuk jumlah ini.</p>
                @error('dana_dibutuhkan')
                    <p class="salah" id="dana_dibutuhkan-salah">{{ $message }}</p>
                @enderror
            </div>
            @endunless

            <div class="penuh">
                <label for="deskripsi_inovasi" class="form-label">Deskripsi inovasi</label>
                <textarea name="deskripsi_inovasi" id="deskripsi_inovasi" rows="6" class="form-control @error('deskripsi_inovasi') is-invalid @enderror" required @error('deskripsi_inovasi') aria-invalid="true" aria-describedby="deskripsi_inovasi-salah" @else aria-describedby="deskripsi_inovasi-bantuan" @enderror>{{ old('deskripsi_inovasi', $proposal->deskripsi_inovasi ?? '') }}</textarea>
                <p class="bantuan" id="deskripsi_inovasi-bantuan">Masalah yang kamu selesaikan, siapa pembelinya, dan dananya dipakai untuk apa.</p>
                @error('deskripsi_inovasi')
                    <p class="salah" id="deskripsi_inovasi-salah">{{ $message }}</p>
                @enderror
            </div>

            <div class="penuh">
                <span class="form-label d-block" id="labelBerkas">Dokumen proposal</span>
                <input type="file" name="file_proposal" id="file_proposal" class="visually-hidden" accept=".pdf,.docx" @required(! $revisi) aria-labelledby="labelBerkas teksBerkas" aria-describedby="fileClientErrorMessage">
                @if ($revisi)
                    <p class="bantuan mb-2">Dokumen sekarang: <a href="{{ str_starts_with($proposal->file_proposal, 'https://') ? $proposal->file_proposal : asset('storage/' . $proposal->file_proposal) }}" target="_blank" rel="noopener noreferrer" class="text-decoration-underline">buka {{ \Illuminate\Support\Str::upper(pathinfo($proposal->file_proposal, PATHINFO_EXTENSION)) }}</a></p>
                @endif
                <label for="file_proposal" class="upload-dropzone" id="dropzoneArea">
                    <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
                    <span id="teksBerkas"><strong>{{ $revisi ? 'Ganti dokumen, pilih atau seret ke sini' : 'Pilih berkas atau seret ke sini' }}</strong> PDF atau DOCX, maksimal 10 MB. {{ $revisi ? 'Kosongkan kalau dokumennya tetap.' : 'Sertakan rincian anggaran.' }}</span>
                </label>

                <div id="fileClientError" class="d-none" role="alert"><p class="salah" id="fileClientErrorMessage"></p></div>

                <div class="file-preview-card" id="filePreviewCard">
                    <div class="file-preview-icon" id="filePreviewIcon" aria-hidden="true"></div>
                    <div class="file-preview-info">
                        <div class="file-preview-name" id="fileNamePreview">-</div>
                        <div id="fileSizePreview">-</div>
                    </div>
                    <button type="button" class="tombol-daftar border-0" id="removeFileBtn">Ganti</button>
                </div>
                @error('file_proposal')
                    <p class="salah" id="file_proposal-salah">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="baris-tombol">
            <a href="{{ $revisi ? route('umkm.inovasi.index') . '#penawaran' : route('umkm.dashboard') }}" class="btn-dashboard btn-dashboard-outline">Batal</a>
            <button type="submit" class="btn-dashboard">{{ $revisi ? 'Kirim perbaikan' : 'Ajukan proposal' }}</button>
        </div>
    </form>

    @if ($revisi)
    <section class="kartu">
        <h2>Yang tidak bisa diubah</h2>
        <p>Angka dan syarat ini sudah kamu sepakati dengan investor saat memilih penawarannya.</p>
        <dl class="data-baris sempit">
            <div><dt>Dana yang kamu butuhkan</dt><dd>Rp{{ number_format((float) $proposal->dana_dibutuhkan, 0, ',', '.') }}</dd></div>
            <div><dt>Investor yang kamu pilih</dt><dd>{{ $penawaran->investor->nama_investor ?? 'Tidak tersedia' }}</dd></div>
            <div><dt>Dana dari investor</dt><dd>Rp{{ number_format((float) $penawaran->jumlah_dana, 0, ',', '.') }}</dd></div>
            <div><dt>Persyaratan investor</dt><dd>{{ $penawaran->persyaratan }}</dd></div>
        </dl>
    </section>
    @else
    <section class="kartu">
        <h2>Setelah dikirim</h2>
        <ol class="alur">
            <li><strong>Investor menawar</strong> Mereka mengirim jumlah dana dan persyaratannya.</li>
            <li><strong>Kamu pilih satu</strong> Bandingkan semua penawaran di Inovasi Saya.</li>
            <li><strong>Pemerintah meninjau</strong> Hasilnya disetujui, perlu revisi, atau ditolak.</li>
            <li><strong>Jadi proyek</strong> Isi checklist supaya investor bisa memantau.</li>
        </ol>
    </section>
    @endif
</div>

{{-- SCRIPT INTERAKTIF DRAG & DROP SERTA FORMATTER RUPIAH --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('file_proposal');
        const dropzoneArea = document.getElementById('dropzoneArea');
        const filePreviewCard = document.getElementById('filePreviewCard');
        const fileNamePreview = document.getElementById('fileNamePreview');
        const fileSizePreview = document.getElementById('fileSizePreview');
        const filePreviewIcon = document.getElementById('filePreviewIcon');
        const removeFileBtn = document.getElementById('removeFileBtn');
        const fileClientError = document.getElementById('fileClientError');
        const fileClientErrorMessage = document.getElementById('fileClientErrorMessage');

        const MAX_FILE_SIZE = 10 * 1024 * 1024; // 10 MB (10.485.760 bytes)
        const ALLOWED_EXTENSIONS = ['pdf', 'docx'];

        function showFileError(msg) {
            if (fileClientError && fileClientErrorMessage) {
                fileClientErrorMessage.textContent = msg;
                fileClientError.classList.remove('d-none');
                fileClientError.classList.add('d-flex');
            }
            if (dropzoneArea) {
                dropzoneArea.style.borderColor = 'var(--merah)';
                dropzoneArea.style.backgroundColor = 'var(--merah-soft)';
            }
        }

        function hideFileError() {
            if (fileClientError) {
                fileClientError.classList.add('d-none');
                fileClientError.classList.remove('d-flex');
            }
            if (dropzoneArea) {
                dropzoneArea.style.borderColor = '';
                dropzoneArea.style.backgroundColor = '';
            }
        }

        function resetFileInput() {
            if (fileInput) {
                fileInput.value = '';
            }
            if (filePreviewCard) {
                filePreviewCard.style.display = 'none';
            }
        }

        // Validasi instan saat berkas dipilih atau di-drop
        function validateAndPreviewFile(file) {
            hideFileError();

            if (!file) {
                resetFileInput();
                return false;
            }

            const ext = file.name.split('.').pop().toLowerCase();

            // 1. Cek format ekstensi
            if (!ALLOWED_EXTENSIONS.includes(ext)) {
                resetFileInput();
                showFileError('Format berkas tidak didukung (.' + ext + '). Pilih berkas PDF atau DOCX.');
                return false;
            }

            // 2. Cek batas ukuran maksimal 10 mb
            if (file.size > MAX_FILE_SIZE) {
                const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                resetFileInput();
                showFileError('Ukuran berkas melebihi batas maksimal 10 MB (' + sizeInMB + ' MB). Pilih berkas yang lebih kecil.');
                return false;
            }

            // Jika valid, tampilkan pratinjau berkas
            fileNamePreview.textContent = file.name;
            const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
            fileSizePreview.textContent = `${sizeInMB} MB`;

            if (ext === 'pdf') {
                filePreviewIcon.innerHTML = '<i class="bi bi-file-earmark-pdf text-danger"></i>';
            } else {
                filePreviewIcon.innerHTML = '<i class="bi bi-file-earmark-word text-primary"></i>';
            }

            filePreviewCard.style.display = 'flex';
            return true;
        }

        // Format live Rupiah
        const danaInput = document.getElementById('dana_dibutuhkan');
        const currencyPreview = document.getElementById('currencyPreview');
        const currencyText = document.getElementById('currencyText');

        function formatRupiah(val) {
            if (!val || isNaN(val)) return 'Rp0';
            return 'Rp' + Number(val).toLocaleString('id-ID');
        }

        function updateCurrencyPreview() {
            const val = danaInput.value;
            if (val && Number(val) > 0) {
                currencyText.textContent = formatRupiah(val);
                currencyPreview.style.display = 'block';
            } else {
                currencyPreview.style.display = 'none';
            }
        }

        if (danaInput) {
            danaInput.addEventListener('input', updateCurrencyPreview);
            updateCurrencyPreview();
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                if (fileInput.files && fileInput.files.length > 0) {
                    const valid = validateAndPreviewFile(fileInput.files[0]);
                    if (!valid) {
                        fileInput.value = '';
                    }
                }
            });
        }

        if (removeFileBtn) {
            removeFileBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                resetFileInput();
                hideFileError();
                fileInput.click();
            });
        }

        // Drag & drop handlers
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzoneArea.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzoneArea.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzoneArea.addEventListener(eventName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzoneArea.classList.remove('dragover');
            }, false);
        });

        dropzoneArea.addEventListener('drop', function (e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0) {
                const valid = validateAndPreviewFile(files[0]);
                if (valid) {
                    fileInput.files = files;
                } else {
                    resetFileInput();
                }
            }
        });

        // Pengamanan saat form disubmit
        const proposalForm = document.getElementById('proposalForm');
        if (proposalForm) {
            proposalForm.addEventListener('submit', function (e) {
                if (fileInput.files && fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    if (file.size > MAX_FILE_SIZE) {
                        e.preventDefault();
                        showFileError('Ukuran berkas melebihi batas 10 MB. Pilih berkas yang lebih kecil.');
                        return false;
                    }
                }
            });
        }
    });
</script>

@endsection
