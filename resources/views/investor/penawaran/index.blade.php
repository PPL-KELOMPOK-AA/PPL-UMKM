@extends('layouts.investor')

@section('title', 'Penawaran Saya')
@section('navbar-title', 'Penawaran Saya')

@section('content')

<style>
    .alert-box { padding: 12px 16px; margin-bottom: 14px; border-radius: 10px; font-size: 13px; }
    .alert-ok { background: #e8f6ee; color: #1f7a45; }
    .alert-err { background: #fdecec; color: #bc2c2c; }

    .pn-list { display: grid; gap: 14px; }
    .pn-card { padding: 20px 22px; border-radius: 12px; }
    .pn-top { display: flex; justify-content: space-between; gap: 10px; font-size: 12px; }
    .pn-umkm { color: var(--text-dark); font-weight: 600; }
    .pn-date { color: var(--text-muted); }
    .pn-title { margin: 10px 0 6px; color: var(--navy); font-size: 16px; font-weight: 600; }
    .pn-syarat { margin: 0 0 16px; color: var(--text-muted); font-size: 12.5px; line-height: 1.7; }

    .pn-foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 14px;
        border-top: 1px solid var(--border);
    }
    .pn-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .pn-label { color: var(--text-muted); font-size: 11px; }
    .pn-dana { color: var(--navy); font-size: 16px; font-weight: 700; }

    .badge-status { padding: 5px 13px; border-radius: 999px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; }
    .st-menunggu { background: #fff4db; color: #a8730a; }
    .st-menunggu_pemerintah, .st-dipilih_umkm { background: #eaf1fb; color: #1e4278; }
    .st-berjalan, .st-diterima, .st-disetujui_pemerintah { background: #e8f6ed; color: #1f7a45; }
    .st-revisi_pemerintah { background: #fff3dc; color: #a8751b; }
    .st-ditolak, .st-ditolak_pemerintah { background: #fdecec; color: #bc2c2c; }
    .st-tidak_dipilih { background: #f1f3f5; color: #6c757d; }

    .empty-box { padding: 50px 20px; text-align: center; color: var(--text-muted); font-size: 13px; }
</style>

<div class="page-heading">
    <h1>Penawaran Saya</h1>
    <p>Penawaran pendanaan yang sudah kamu ajukan ke UMKM.</p>
</div>

@if (session('success'))
    <div class="alert-box alert-ok">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert-box alert-err">{{ session('error') }}</div>
@endif

@if ($penawarans->count() > 0)
    <div class="pn-list">
        @foreach ($penawarans as $pn)
            @php
                $isBerjalan = $pn->status === \App\Models\PenawaranPendanaan::STATUS_DISETUJUI;
                $statusLabel = match ($pn->status) {
                    \App\Models\PenawaranPendanaan::STATUS_DISETUJUI           => 'Berjalan',
                    \App\Models\PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH => 'Menunggu Tinjauan Pemerintah',
                    \App\Models\PenawaranPendanaan::STATUS_DIPILIH_UMKM        => 'Dipilih UMKM',
                    \App\Models\PenawaranPendanaan::STATUS_REVISI              => 'Perlu Revisi',
                    \App\Models\PenawaranPendanaan::STATUS_DITOLAK             => 'Ditolak Pemerintah',
                    \App\Models\PenawaranPendanaan::STATUS_TIDAK_DIPILIH       => 'Tidak Dipilih',
                    \App\Models\PenawaranPendanaan::STATUS_MENUNGGU            => 'Menunggu',
                    default => ucfirst(str_replace('_', ' ', (string) $pn->status)),
                };
                $ringkasan = ($isBerjalan && $pn->proposal) ? $pn->proposal->ringkasanProgresChecklist() : null;
            @endphp
            <div class="dashboard-card pn-card">

                <div class="pn-top">
                    <span class="pn-umkm">{{ $pn->proposal->umkm->nama_usaha ?? '-' }}</span>
                    <span class="pn-date">
                        Diajukan {{ \Carbon\Carbon::parse($pn->tanggal_penawaran)->format('d M Y') }}
                    </span>
                </div>

                <h3 class="pn-title">{{ $pn->proposal->judul ?? 'Proposal tidak ditemukan' }}</h3>
                <p class="pn-syarat">Persyaratan: {{ $pn->persyaratan }}</p>

                @if ($isBerjalan && $ringkasan && $ringkasan['total_pekerjaan'] > 0)
                    <div class="mb-3 p-2 rounded-3" style="background: #f8fafd; border: 1px solid #e7edf6; font-size: 12px;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Progres Proyek UMKM</span>
                            <strong style="color: var(--navy);">{{ $ringkasan['persentase'] }}% ({{ $ringkasan['unit_selesai'] }}/{{ $ringkasan['total_unit'] }} item)</strong>
                        </div>
                        <div class="progress" style="height: 6px; border-radius: 99px;">
                            <div class="progress-bar {{ $ringkasan['persentase'] === 100 ? 'bg-success' : '' }}"
                                 style="width: {{ $ringkasan['persentase'] }}%; {{ $ringkasan['persentase'] < 100 ? 'background: var(--navy);' : '' }}"></div>
                        </div>
                    </div>
                @endif

                <div class="pn-foot">
                    <div>
                        <div class="pn-label">Dana yang kamu tawarkan</div>
                        <div class="pn-dana">Rp{{number_format($pn->jumlah_dana, 0, ',', '.') }}</div>
                    </div>

                    <div class="pn-actions">
                        <span class="badge-status {{ $isBerjalan ? 'st-berjalan' : 'st-' . $pn->status }}">
                            @if($isBerjalan)
                                <i class="bi bi-play-circle-fill"></i>
                            @endif
                            {{ $statusLabel }}
                        </span>

                        @if ($isBerjalan && $pn->proposal)
                            @php
                                $sudahSeratus = $pn->proposal->sudahSelesaiSeratusPersen();
                                $sudahDinilai = (bool) $pn->proposal->ratingUmkm;
                            @endphp
                            <a href="{{ route('investor.infografis.show', $pn->proposal->id_proposal) }}"
                               class="btn-dashboard"
                               style="padding: 9px 15px; font-size: 12px;">
                                <i class="bi {{ ($sudahSeratus && !$sudahDinilai) ? 'bi-star-fill' : 'bi-bar-chart-line' }}"></i>
                                {{ ($sudahSeratus && !$sudahDinilai) ? 'Lihat Progres & Beri Rating' : 'Lihat Progres' }}
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        @endforeach
    </div>
@else
    <div class="dashboard-card empty-box">
        Kamu belum mengajukan penawaran apa pun.
    </div>
@endif
@endsection
