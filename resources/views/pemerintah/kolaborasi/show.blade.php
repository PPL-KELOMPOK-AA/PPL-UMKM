@extends('layouts.pemerintah')

@section('title', 'Tinjau Kesesuaian Kolaborasi')
@section('navbar-title', 'Tinjau Kolaborasi')

@section('content')

{{-- HEADER & BACK BUTTON --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('pemerintah.kolaborasi.index') }}" class="btn btn-outline-secondary btn-sm mb-2" style="border-radius: 8px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kolaborasi
        </a>
        <h1 class="h3 fw-bold text-dark mb-1">{{ $penawaran->proposal->judul ?? 'Tinjauan Kolaborasi' }}</h1>
        <p class="text-muted small mb-0">Periksa kesesuaian proposal, penawaran pendanaan, dan checklist kepatuhan regulasi daerah.</p>
    </div>

    <div>
        <span class="status-badge {{ $penawaran->status_badge }} fs-6 px-3 py-2">
            {{ $penawaran->status_label }}
        </span>
    </div>
</div>

{{-- VALIDATION ERRORS --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('pemerintah.kolaborasi.tinjau', $penawaran->id_penawaran) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-4">
        {{-- KOLOM KIRI: INFORMASI KOLABORASI & CHECKLIST REGULASI --}}
        <div class="col-lg-7">
            {{-- Ringkasan UMKM, Investor, dan Penawaran --}}
            <div class="dashboard-card p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color: var(--navy);">
                    <i class="bi bi-people me-2 text-primary"></i>Informasi Pihak &amp; Penawaran
                </h5>

                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr class="border-bottom">
                            <td class="text-muted py-2" style="width: 190px;">Nama UMKM</td>
                            <td class="fw-semibold py-2">
                                {{ $penawaran->proposal->umkm->nama_usaha ?? '-' }}
                                @if(!empty($penawaran->proposal->umkm->NIB))
                                    <span class="badge bg-light text-dark border ms-1">NIB: {{ $penawaran->proposal->umkm->NIB }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="text-muted py-2">Bidang Usaha</td>
                            <td class="py-2">{{ $penawaran->proposal->umkm->bidang_usaha ?? '-' }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="text-muted py-2">Investor / Penyedia</td>
                            <td class="fw-semibold py-2">
                                {{ $penawaran->investor->nama_investor ?? '-' }}
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">
                                    {{ $penawaran->investor->jenis_investor ?? 'Umum' }}
                                </span>
                            </td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="text-muted py-2">Kebutuhan Proposal</td>
                            <td class="py-2">Rp {{ number_format($penawaran->proposal->dana_dibutuhkan ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="text-muted py-2">Dana Ditawarkan</td>
                            <td class="py-2 fs-5 fw-bold text-success">
                                Rp {{ number_format($penawaran->jumlah_dana, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="text-muted py-2">Persyaratan Investor</td>
                            <td class="py-2">{{ $penawaran->persyaratan }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted py-2">Deskripsi Inovasi</td>
                            <td class="py-2 text-muted small">{{ $penawaran->proposal->deskripsi_inovasi ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Checklist Kepatuhan Regulasi (Integrasi SCRUM-21) --}}
            <div class="dashboard-card p-4">
                <h5 class="fw-bold mb-1" style="color: var(--navy);">
                    <i class="bi bi-list-check me-2 text-success"></i>Checklist Kepatuhan Regulasi
                </h5>
                <p class="text-muted small mb-3">
                    Centang regulasi yang telah dipenuhi oleh kolaborasi UMKM dan Investor ini.
                </p>

                @php
                    $checkedIds = old('regulasi_terpenuhi', $penawaran->regulasi_terpenuhi ?? []);
                @endphp

                @forelse($regulasis as $reg)
                    <div class="form-check p-3 mb-2 rounded border" style="background: #f9fbfd; padding-left: 2.3rem !important;">
                        <input class="form-check-input"
                               type="checkbox"
                               name="regulasi_terpenuhi[]"
                               value="{{ $reg->id_regulasi }}"
                               id="reg_{{ $reg->id_regulasi }}"
                               {{ in_array($reg->id_regulasi, $checkedIds) ? 'checked' : '' }}>
                        <label class="form-check-label d-block" for="reg_{{ $reg->id_regulasi }}" style="cursor: pointer;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-dark">{{ $reg->judul }}</span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $reg->jenis_regulasi }}
                                </span>
                            </div>
                            <span class="text-muted small d-block">{{ $reg->deskripsi }}</span>
                        </label>
                    </div>
                @empty
                    <div class="alert alert-light border text-muted small mb-0">
                        Belum ada daftar regulasi aktif. Tambahkan regulasi terlebih dahulu di menu <strong>Kelola Regulasi</strong>.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- KOLOM KANAN: FORM KEPUTUSAN TINJAUAN PEMERINTAH --}}
        <div class="col-lg-5">
            <div class="dashboard-card p-4">
                <h5 class="fw-bold mb-2" style="color: var(--navy);">
                    <i class="bi bi-shield-check me-2 text-primary"></i>Keputusan Kesesuaian
                </h5>
                <p class="text-muted small mb-4">
                    Tentukan hasil pemeriksaan kepatuhan proyek kolaborasi berdasarkan regulasi yang berlaku.
                </p>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="status">
                        Hasil Pemeriksaan <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" name="status" id="status" required style="border-radius: 10px;">
                        <option value="">-- Pilih Keputusan --</option>
                        <option value="{{ \App\Models\PenawaranPendanaan::STATUS_DISETUJUI }}"
                            {{ old('status', $penawaran->status) === \App\Models\PenawaranPendanaan::STATUS_DISETUJUI ? 'selected' : '' }}>
                            Setujui — Patuh (Kolaborasi Berjalan)
                        </option>
                        <option value="{{ \App\Models\PenawaranPendanaan::STATUS_REVISI }}"
                            {{ old('status', $penawaran->status) === \App\Models\PenawaranPendanaan::STATUS_REVISI ? 'selected' : '' }}>
                            Perlu Perbaikan / Revisi
                        </option>
                        <option value="{{ \App\Models\PenawaranPendanaan::STATUS_DITOLAK }}"
                            {{ old('status', $penawaran->status) === \App\Models\PenawaranPendanaan::STATUS_DITOLAK ? 'selected' : '' }}>
                            Tolak — Tidak Patuh
                        </option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold" for="catatan_pemerintah">
                        Catatan / Alasan Pemeriksaan
                    </label>
                    <textarea class="form-control"
                              name="catatan_pemerintah"
                              id="catatan_pemerintah"
                              rows="4"
                              placeholder="Wajib diisi jika memilih Perlu Revisi atau Ditolak..."
                              style="border-radius: 10px; font-size: 13px;">{{ old('catatan_pemerintah', $penawaran->catatan_pemerintah) }}</textarea>
                    <div class="form-text">Catatan wajib diisi bila kolaborasi diminta revisi atau ditolak.</div>
                </div>

                @if($penawaran->ditinjau_pada)
                    <div class="alert alert-light border small text-muted mb-4">
                        Terakhir ditinjau oleh <strong>{{ $penawaran->ditinjau_oleh ?? 'Pemerintah' }}</strong>
                        pada {{ $penawaran->ditinjau_pada->translatedFormat('d M Y, H:i') }}.
                    </div>
                @endif

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2 fw-semibold" style="background: var(--navy); border-color: var(--navy); border-radius: 10px;">
                        <i class="bi bi-check-lg me-1"></i> Simpan Keputusan Tinjauan
                    </button>
                    <a href="{{ route('pemerintah.kolaborasi.index') }}" class="btn btn-light py-2 text-muted" style="border-radius: 10px;">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- SCRUM-19: linimasa aktivitas kolaborasi ini --}}
@include('pemerintah.riwayat._timeline', ['riwayat' => $riwayat])

@endsection