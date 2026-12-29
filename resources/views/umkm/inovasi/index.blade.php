@extends('layouts.umkm')

@section('title', 'Inovasi Saya')
@section('navbar-title', 'Inovasi Saya')

@php
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $tanggal = fn ($nilai) => $nilai ? \Carbon\Carbon::parse($nilai)->locale('id')->translatedFormat('j M Y') : '-';
    $terverifikasi = ($umkm->status_verifikasi ?? '') === 'Terverifikasi';

    $proyek = $inovasis->filter(fn ($i) => $i->id_proposal && $i->proposal)->values();
    $portofolio = $inovasis->reject(fn ($i) => $i->id_proposal && $i->proposal)->values();

    $labelTawaran = [
        'menunggu' => ['Menunggu kamu pilih', 'info'],
        'dipilih_umkm' => ['Kamu pilih', 'info'],
        'menunggu_pemerintah' => ['Kamu pilih', 'info'],
        'disetujui_pemerintah' => ['Disetujui', ''],
        'diterima' => ['Disetujui', ''],
        'revisi_pemerintah' => ['Perlu revisi', 'pending'],
        'perlu_revisi' => ['Perlu revisi', 'pending'],
        'ditolak_pemerintah' => ['Ditolak pemerintah', 'rejected'],
        'ditolak' => ['Ditolak', 'rejected'],
        'tidak_dipilih' => ['Tidak dipilih', 'muted'],
    ];

    // Proposal yang butuh tindakan UMKM tampil paling atas, yang sudah selesai paling bawah
    $daftarProposal = $proposals->map(function ($proposal) use ($penawarans) {
        $tawaran = $penawarans->get($proposal->id_proposal, collect())->sortByDesc(fn ($p) => (float) $p->jumlah_dana)->values();
        $ada = fn (...$status) => $tawaran->whereIn('status', $status)->isNotEmpty();

        [$urutan, $label, $warna] = match (true) {
            $ada('disetujui_pemerintah', 'diterima') => [5, 'Disetujui, sudah jadi proyek', ''],
            $ada('menunggu_pemerintah', 'dipilih_umkm') => [3, 'Ditinjau pemerintah', 'info'],
            $ada('menunggu') => [1, 'Pilih satu penawaran', 'pending'],
            $ada('revisi_pemerintah', 'perlu_revisi') => [2, 'Perlu revisi', 'pending'],
            $ada('ditolak_pemerintah', 'ditolak') => [6, 'Ditolak pemerintah', 'rejected'],
            default => [4, 'Menunggu penawaran', 'muted'],
        };

        return (object) compact('proposal', 'tawaran', 'urutan', 'label', 'warna');
    })->sortBy([['urutan', 'asc'], [fn ($a, $b) => $b->proposal->id_proposal <=> $a->proposal->id_proposal]])->values();

    $diproses = $daftarProposal->where('urutan', '<', 5);
    $diputus = $daftarProposal->where('urutan', '>=', 5);

    $pesan = (string) session('success') . session('error');
    $tabAwal = match (true) {
        str_contains($pesan, 'Inovasi') => 'portofolio',
        str_contains($pesan, 'enawaran') => 'penawaran',
        $diproses->isNotEmpty() => 'penawaran',
        $proyek->isNotEmpty() => 'proyek',
        default => 'portofolio',
    };
@endphp

@push('styles')
<style>
    .tab-inovasi {
        flex-wrap: nowrap;
        margin-bottom: 24px;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .tab-inovasi .nav-link {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .tab-inovasi .nav-link:focus-visible {
        outline-offset: -3px;
    }

    .tab-inovasi .jumlah {
        min-width: 24px;
        padding: 2px 7px;
        border-radius: 999px;
        background: var(--blue-soft);
        color: var(--navy);
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    .kepala-proposal {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px 20px;
    }

    .kepala-proposal > div {
        min-width: 0;
        flex: 1 1 320px;
    }

    .kepala-proposal h3 {
        margin: 8px 0 2px;
        color: var(--navy);
        font-size: 18px;
        font-weight: 700;
        letter-spacing: -0.02em;
        overflow-wrap: anywhere;
    }

    .kepala-proposal p {
        margin: 0;
        color: var(--text-muted);
        font-size: 14px;
    }

    .tabel-tawaran {
        margin: 16px 0 -8px;
        padding: 0;
        list-style: none;
    }

    .tabel-tawaran li {
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr) minmax(0, 1.6fr) 150px;
        gap: 6px 20px;
        align-items: center;
        padding: 14px 0;
        border-top: 1px solid var(--border);
        color: var(--navy);
        font-size: 14px;
    }

    .tabel-tawaran small {
        display: block;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 400;
    }

    .tabel-tawaran span {
        overflow-wrap: anywhere;
    }

    .tabel-tawaran .dana {
        font-size: 15px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .tabel-tawaran .lencana {
        justify-self: end;
    }

    .sudah-diputus > summary {
        min-height: 44px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--navy);
        font-weight: 600;
        cursor: pointer;
        list-style: none;
    }

    .sudah-diputus > summary::-webkit-details-marker {
        display: none;
    }

    .sudah-diputus > summary i {
        transition: transform 0.16s ease;
    }

    .sudah-diputus[open] > summary i {
        transform: rotate(180deg);
    }

    .sudah-diputus .tumpuk {
        margin-top: 12px;
    }

    .kartu-proyek {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(240px, 320px);
        gap: 20px 36px;
        align-items: center;
    }

    .kartu-proyek dl {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 32px;
        margin: 16px 0 0;
    }

    .kartu-proyek dt {
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 400;
    }

    .kartu-proyek dd {
        margin: 0;
        color: var(--navy);
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .progres-proyek .angka {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 8px;
        color: var(--text-muted);
        font-size: 13px;
    }

    .progres-proyek .angka strong {
        color: var(--navy);
        font-size: 26px;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }

    .progres-proyek .tombol {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 16px;
    }

    .progres-proyek .tombol > * {
        flex: 1;
    }

    .kepala-tab {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px 24px;
        margin-bottom: 18px;
    }

    .kepala-tab p {
        margin: 0;
        color: var(--text-muted);
        font-size: 14px;
    }

    .deret-portofolio {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr));
        gap: 24px;
    }

    .kartu-portofolio .aksi {
        display: flex;
        gap: 10px;
        margin-top: auto;
        padding-top: 18px;
    }

    .tombol-hapus {
        min-height: 40px;
        padding: 6px 16px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: var(--merah);
        font-size: 13px;
        font-weight: 700;
    }

    .tombol-hapus:hover {
        background: var(--merah-soft);
    }

    @media (max-width: 991.98px) {
        .kartu-proyek {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 767.98px) {
        .tabel-tawaran li {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .tabel-tawaran .syarat,
        .tabel-tawaran .lencana {
            grid-column: 1 / -1;
            justify-self: start;
        }

        .kepala-proposal > .btn-dashboard {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Inovasi Saya</h1>
    <p>Pilih penawaran investor, jalankan proyek yang sudah disetujui, dan rapikan portofoliomu.</p>
</div>

@foreach (['error' => 'danger', 'success' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

<ul class="nav nav-tabs tab-inovasi" role="tablist">
    @foreach (['penawaran' => ['Penawaran investor', $diproses->count()], 'proyek' => ['Proyek yang didanai', $proyek->count()], 'portofolio' => ['Portofolio', $portofolio->count()]] as $kode => [$nama, $jumlah])
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $tabAwal === $kode ? 'active' : '' }}" id="tab-{{ $kode }}" type="button" role="tab"
                    data-bs-toggle="tab" data-bs-target="#isi-{{ $kode }}" aria-controls="isi-{{ $kode }}" aria-selected="{{ $tabAwal === $kode ? 'true' : 'false' }}">
                {{ $nama }} <span class="jumlah">{{ $jumlah }}</span>
            </button>
        </li>
    @endforeach
</ul>

<div class="tab-content">

    {{-- PENAWARAN INVESTOR --}}
    <div class="tab-pane {{ $tabAwal === 'penawaran' ? 'show active' : '' }}" id="isi-penawaran" role="tabpanel" aria-labelledby="tab-penawaran">
        <div class="tumpuk">
            @if ($diproses->isEmpty())
                <div class="kartu kosong">
                    <i class="bi bi-inbox" aria-hidden="true"></i>
                    <h2>Tidak ada proposal yang diproses</h2>
                    <p>{{ $terverifikasi ? 'Ajukan proposal supaya investor bisa mengirim penawaran.' : 'Kamu bisa mengajukan proposal setelah usahamu diverifikasi pemerintah.' }}</p>
                    @if ($terverifikasi)
                        <a href="{{ route('umkm.proposal.create') }}" class="btn-dashboard">Ajukan proposal</a>
                    @endif
                </div>
            @endif

            @foreach ([$diproses, $diputus] as $bagian)
                @if ($loop->last && $bagian->isNotEmpty())
                    <details class="sudah-diputus">
                        <summary><i class="bi bi-chevron-down" aria-hidden="true"></i> Sudah diputuskan pemerintah ({{ $bagian->count() }})</summary>
                        <div class="tumpuk">
                @endif

                @foreach ($bagian as $item)
                    <section class="kartu" aria-labelledby="proposal-{{ $item->proposal->id_proposal }}">
                        <div class="kepala-proposal">
                            <div>
                                <span class="status-badge {{ $item->warna }}">{{ $item->label }}</span>
                                <h3 id="proposal-{{ $item->proposal->id_proposal }}">{{ $item->proposal->judul }}</h3>
                                <p>Butuh {{ $rupiah($item->proposal->dana_dibutuhkan) }}, diajukan {{ $tanggal($item->proposal->tanggal_pengajuan) }}</p>
                            </div>
                            @if ($item->urutan === 1 && $terverifikasi)
                                <a href="{{ route('umkm.penawaran.pilih', $item->proposal->id_proposal) }}" class="btn-dashboard" aria-label="Pilih penawaran untuk {{ $item->proposal->judul }}">Pilih penawaran</a>
                            @elseif ($item->urutan === 2 && $terverifikasi)
                                <a href="{{ route('umkm.proposal.revisi', $item->proposal->id_proposal) }}" class="btn-dashboard" aria-label="Perbaiki proposal {{ $item->proposal->judul }}">Perbaiki proposal</a>
                            @endif
                        </div>

                        @if ($item->tawaran->isEmpty())
                            <p class="kotak-catatan">Belum ada investor yang menawar. Proposalmu sudah tampil di daftar mereka.</p>
                        @else
                            <ul class="tabel-tawaran">
                                @foreach ($item->tawaran as $tawaran)
                                    @php [$teks, $warna] = $labelTawaran[$tawaran->status] ?? [\Illuminate\Support\Str::ucfirst(str_replace('_', ' ', (string) $tawaran->status)), 'muted']; @endphp
                                    <li>
                                        <span><small>Investor</small><strong>{{ $tawaran->nama_investor }}</strong></span>
                                        <span><small>Dana ditawarkan</small><span class="dana">{{ $rupiah($tawaran->jumlah_dana) }}</span></span>
                                        <span class="syarat"><small>Persyaratan</small>{{ $tawaran->persyaratan }}</span>
                                        <span class="lencana"><span class="status-badge {{ $warna }}">{{ $teks }}</span></span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @foreach ($item->tawaran->whereIn('status', ['revisi_pemerintah', 'perlu_revisi']) as $tawaran)
                            <p class="kotak-catatan"><strong>Catatan pemerintah:</strong> {{ $tawaran->catatan_pemerintah ?: 'Tidak ada catatan.' }}</p>
                        @endforeach
                    </section>
                @endforeach

                @if ($loop->last && $bagian->isNotEmpty())
                        </div>
                    </details>
                @endif
            @endforeach
        </div>
    </div>

    {{-- PROYEK YANG DIDANAI --}}
    <div class="tab-pane {{ $tabAwal === 'proyek' ? 'show active' : '' }}" id="isi-proyek" role="tabpanel" aria-labelledby="tab-proyek">
        <div class="tumpuk">
            @forelse ($proyek as $inovasi)
                @php
                    $progres = $inovasi->proposal->ringkasanProgresChecklist();
                    $disepakati = $inovasi->proposal->penawaranDisetujui;
                @endphp
                <section class="kartu kartu-proyek" aria-labelledby="proyek-{{ $inovasi->id_inovasi }}">
                    <div class="kepala-proposal">
                        <div>
                            <span class="status-badge {{ $inovasi->status === 'Selesai' ? '' : 'info' }}">{{ $inovasi->status }}</span>
                            <h3 id="proyek-{{ $inovasi->id_inovasi }}">{{ $inovasi->nama_inovasi }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($inovasi->deskripsi, 160) }}</p>
                            <dl>
                                <div><dt>Investor</dt><dd>{{ $disepakati->investor->nama_investor ?? '-' }}</dd></div>
                                <div><dt>Dana disepakati</dt><dd>{{ $disepakati ? $rupiah($disepakati->jumlah_dana) : '-' }}</dd></div>
                            </dl>
                        </div>
                    </div>

                    <div class="progres-proyek">
                        <div class="angka">
                            <strong>{{ $progres['persentase'] }}%</strong>
                            <span>{{ $progres['total_unit'] > 0 ? $progres['unit_selesai'] . ' dari ' . $progres['total_unit'] . ' item selesai' : 'Checklist belum dibuat' }}</span>
                        </div>
                        <div class="batang" aria-hidden="true"><i style="width: {{ $progres['persentase'] }}%"></i></div>
                        <div class="tombol">
                            <a href="{{ route('umkm.inovasi.checklist', $inovasi->id_inovasi) }}" class="btn-dashboard" aria-label="{{ $progres['total_unit'] > 0 ? 'Buka' : 'Buat' }} checklist {{ $inovasi->nama_inovasi }}">{{ $progres['total_unit'] > 0 ? 'Buka' : 'Buat' }} checklist</a>
                            @if ($terverifikasi)
                                <a href="{{ route('umkm.infografis.index') }}#proyek-{{ $inovasi->id_proposal }}" class="btn-dashboard btn-dashboard-outline" aria-label="Lihat infografis {{ $inovasi->nama_inovasi }}">Infografis</a>
                            @endif
                        </div>
                    </div>
                </section>
            @empty
                <div class="kartu kosong">
                    <i class="bi bi-kanban" aria-hidden="true"></i>
                    <h2>Belum ada proyek</h2>
                    <p>Proposal berubah jadi proyek di sini setelah penawaran yang kamu pilih disetujui pemerintah.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- PORTOFOLIO --}}
    <div class="tab-pane {{ $tabAwal === 'portofolio' ? 'show active' : '' }}" id="isi-portofolio" role="tabpanel" aria-labelledby="tab-portofolio">
        @if ($portofolio->isEmpty())
            <div class="kartu kosong">
                <i class="bi bi-lightbulb" aria-hidden="true"></i>
                <h2>Belum ada portofolio</h2>
                <p>Tambahkan karya usahamu. Investor melihatnya saat membandingkan UMKM.</p>
                <a href="{{ route('umkm.inovasi.create') }}" class="btn-dashboard">Tambah portofolio</a>
            </div>
        @else
            <div class="kepala-tab">
                <p>Dilihat investor saat membandingkan usahamu dengan UMKM lain.</p>
                <a href="{{ route('umkm.inovasi.create') }}" class="btn-dashboard"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah portofolio</a>
            </div>

            <div class="deret-portofolio">
                @foreach ($portofolio as $inovasi)
                    <article class="kartu-portofolio">
                        <div class="gambar">
                            @if ($inovasi->gambar)
                                <img src="{{ str_starts_with($inovasi->gambar, 'https://') ? $inovasi->gambar : asset('storage/' . $inovasi->gambar) }}" alt="" loading="lazy">
                            @else
                                <span><i class="bi bi-image" aria-hidden="true"></i> Belum ada gambar</span>
                            @endif
                        </div>
                        <div class="isi">
                            <div class="atas">
                                <span>{{ $inovasi->kategori }}</span>
                                <span class="status-badge {{ ['Selesai' => '', 'Berjalan' => 'info'][$inovasi->status] ?? 'pending' }}">{{ $inovasi->status }}</span>
                            </div>
                            <h3>{{ $inovasi->nama_inovasi }}</h3>
                            <p>{{ $inovasi->deskripsi }}</p>
                            <div class="aksi">
                                <a href="{{ route('umkm.inovasi.edit', $inovasi->id_inovasi) }}" class="tombol-daftar" aria-label="Edit {{ $inovasi->nama_inovasi }}">Edit</a>
                                <form action="{{ route('umkm.inovasi.destroy', $inovasi->id_inovasi) }}" method="POST"
                                      data-nama="{{ $inovasi->nama_inovasi }}"
                                      onsubmit="return confirm('Hapus &quot;' + this.dataset.nama + '&quot; dari portofolio? Ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol-hapus" aria-label="Hapus {{ $inovasi->nama_inovasi }}">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

</div>

@endsection

@push('scripts')
<script>
    // Tautan seperti /umkm/inovasi#portofolio langsung membuka tab yang dimaksud
    (function () {
        const daftarTab = document.querySelector('.tab-inovasi');

        function bukaTab() {
            const tab = document.getElementById('tab-' + location.hash.slice(1));

            if (tab) {
                bootstrap.Tab.getOrCreateInstance(tab).show();
            }
        }

        document.querySelectorAll('.tab-inovasi [role=tab]').forEach(function (tab) {
            tab.addEventListener('shown.bs.tab', function () {
                history.replaceState(null, '', '#' + tab.id.slice(4));
                daftarTab.scrollLeft = tab.offsetLeft - 24;
            });
        });

        window.addEventListener('hashchange', bukaTab);
        bukaTab();
    })();
</script>
@endpush
