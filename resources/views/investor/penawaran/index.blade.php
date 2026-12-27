@extends('layouts.investor')

@section('title', 'Penawaran Saya')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $labelStatus = [
        'disetujui_pemerintah' => ['Berjalan', ''],
        'menunggu_pemerintah' => ['Menunggu Tinjauan Pemerintah', 'info'],
        'dipilih_umkm' => ['Dipilih UMKM', 'info'],
        'revisi_pemerintah' => ['Perlu Revisi', 'pending'],
        'menunggu' => ['Menunggu UMKM memilih', 'pending'],
        'ditolak_pemerintah' => ['Ditolak Pemerintah', 'rejected'],
        'tidak_dipilih' => ['Tidak Dipilih', 'muted'],
    ];

    $selesai = ['ditolak_pemerintah', 'tidak_dipilih'];
    $kelompok = collect([
        ['Masih diproses', $penawarans->reject(fn ($p) => $p->status === 'disetujui_pemerintah' || in_array($p->status, $selesai))],
        ['Sudah jadi proyek', $penawarans->where('status', 'disetujui_pemerintah')],
        ['Tidak berlanjut', $penawarans->whereIn('status', $selesai)],
    ])->filter(fn ($k) => $k[1]->isNotEmpty());
@endphp

@push('styles')
<style>
    .penawaran li {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(0, 0.9fr) minmax(0, 1.3fr) 216px;
        gap: 10px 24px;
        align-items: center;
        padding: 18px 0;
        border-top: 1px solid var(--border);
        color: var(--navy);
        font-size: 14px;
    }

    .penawaran {
        margin: 16px 0 -12px;
        padding: 0;
        list-style: none;
    }

    .penawaran li > * {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .penawaran small {
        display: block;
        color: var(--text-muted);
        font-size: 13px;
    }

    .penawaran .judul {
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
    }

    .penawaran .dana {
        font-size: 15px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .penawaran .ujung {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    @media (max-width: 1099.98px) {
        .penawaran li {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .penawaran .judul,
        .penawaran .ujung {
            grid-column: 1 / -1;
        }

        .penawaran .ujung {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Penawaran Saya</h1>
    <p>Setelah UMKM memilih penawaranmu, pemerintah meninjaunya sebelum jadi proyek.</p>
</div>

@foreach (['error' => 'danger', 'success' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@if ($penawarans->isEmpty())
    <div class="kartu kosong">
        <i class="bi bi-send" aria-hidden="true"></i>
        <h2>Belum ada penawaran</h2>
        <p>Pilih proposal yang menarik, lalu tentukan dana dan persyaratanmu.</p>
        <a href="{{ route('investor.proposal') }}" class="btn-dashboard">Lihat daftar inovasi</a>
    </div>
@else
    <div class="tumpuk">
        @foreach ($kelompok as [$judul, $isi])
            <section class="kartu">
                <h2>{{ $judul }}</h2>
                <ul class="penawaran">
                    @foreach ($isi as $pn)
                        @php
                            [$teks, $warna] = $labelStatus[$pn->status] ?? [\Illuminate\Support\Str::ucfirst(str_replace('_', ' ', (string) $pn->status)), 'muted'];
                            $berjalan = $pn->status === 'disetujui_pemerintah' && $pn->proposal;
                            $progres = $berjalan ? $pn->proposal->ringkasanProgresChecklist() : null;
                            $bisaDinilai = $berjalan && $pn->proposal->sudahSelesaiSeratusPersen() && ! $pn->proposal->ratingUmkm;
                        @endphp
                        <li>
                            <span class="judul">{{ $pn->proposal->judul ?? 'Proposal tidak ditemukan' }} <small>UMKM: {{ $pn->proposal->umkm->nama_usaha ?? 'tidak tersedia' }}</small></span>
                            <span><small>{{ $berjalan ? 'Dana disepakati' : 'Dana ditawarkan' }}</small> <span class="dana">{{ $rupiah($pn->jumlah_dana) }}</span> <small>{{ $pn->tanggal_penawaran?->locale('id')->translatedFormat('j M Y') }}</small></span>
                            <span><small>Persyaratan</small> {{ $pn->persyaratan }}</span>
                            <span class="ujung">
                                @if ($berjalan)
                                    <span>{{ $progres['total_pekerjaan'] > 0 ? 'Progres ' . $progres['persentase'] . '%' : 'Checklist belum diisi UMKM' }}</span>
                                    <a href="{{ route('investor.infografis.show', $pn->id_proposal) }}" class="tombol-daftar" aria-label="{{ $bisaDinilai ? 'Beri rating' : 'Lihat progres' }} {{ $pn->proposal->judul }}">{{ $bisaDinilai ? 'Beri rating' : 'Lihat progres' }}</a>
                                @else
                                    <span class="status-badge {{ $warna }}">{{ $teks }}</span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
@endif

@endsection
