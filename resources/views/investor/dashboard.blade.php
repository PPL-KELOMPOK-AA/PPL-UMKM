@extends('layouts.investor')

@section('title', 'Dashboard Investor')

@php
    $status = $investor->status_verifikasi ?? 'Menunggu Verifikasi';
    $dana = (float) ($investor->dana_tersedia ?? 0);
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');

    $jam = (int) now('Asia/Jakarta')->format('G');
    $salam = $jam < 4 ? 'Selamat malam' : ($jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam')));

    $penawaranSaya = \App\Models\PenawaranPendanaan::with('proposal.umkm')
        ->where('id_investor', $investor->id_investor)
        ->orderByDesc('id_penawaran')
        ->get();
    $labelProses = [
        'revisi_pemerintah' => 'UMKM perlu merevisi',
        'dipilih_umkm' => 'Dipilih UMKM',
        'menunggu_pemerintah' => 'Ditinjau pemerintah',
        'menunggu' => 'Menunggu UMKM memilih',
    ];
    $diproses = $penawaranSaya->filter(fn ($p) => isset($labelProses[$p->status]) && $p->proposal)
        ->sortBy(fn ($p) => array_search($p->status, array_keys($labelProses)))->values();

    // Proposal yang belum kamu tawar dan belum memilih investor
    $terbuka = \App\Models\Proposal::with('umkm')
        ->whereHas('umkm', fn ($q) => $q->terverifikasi())
        ->whereNotIn('id_proposal', $penawaranSaya->pluck('id_proposal'))
        ->belumMemilihInvestor()
        ->orderByDesc('id_proposal')
        ->get();
    $terjangkau = $terbuka->filter(fn ($p) => (float) $p->dana_dibutuhkan <= $dana)->values();

    // Panel sorotan: satu hal terpenting sesuai kondisi akun
    $proyekJalan = $investasiBerjalan->filter(fn ($p) => $p->proposal)
        ->first(fn ($p) => $p->proposal->ringkasanProgresChecklist()['persentase'] < 100 && $p->proposal->detailPekerjaan->isNotEmpty());

    if ($status !== 'Terverifikasi') {
        $sorotan = [
            'label' => 'Verifikasi akun',
            'angka' => $status === 'Ditolak' ? 'Perlu diperbaiki' : 'Sedang diperiksa',
            'ket' => $status === 'Ditolak'
                ? 'Alasan: ' . (($investor->catatan_verifikasi ?? null) ?: 'data profilmu belum sesuai.')
                : 'Cocokkan lagi datamu. Kalau ada yang salah, perbaiki sebelum pemerintah memutuskan.',
            'tombol' => $status === 'Ditolak' ? 'Perbaiki profil' : 'Ubah profil',
            'url' => route('investor.profil'),
            'judulRincian' => 'Data yang diperiksa',
            'rincian' => [
                ['nama' => 'Nama investor', 'isi' => $investor->nama_investor],
                ['nama' => 'Jenis investor', 'isi' => $investor->jenis_investor],
                ['nama' => 'Dana tersedia', 'isi' => $rupiah($dana)],
            ],
        ];
    } elseif ($proyekJalan) {
        $hitung = $proyekJalan->proposal->ringkasanProgresChecklist();
        $sisa = $proyekJalan->proposal->detailPekerjaan->where('status', '!=', 'selesai')
            ->sortBy(fn ($p) => $p->status === 'berlangsung' ? 0 : 1)->take(3);
        $sorotan = [
            'label' => 'Progres ' . $proyekJalan->proposal->judul,
            'angka' => $hitung['persentase'] . '%',
            'ket' => $hitung['unit_selesai'] . ' dari ' . $hitung['total_unit'] . ' item pekerjaan sudah diselesaikan ' . ($proyekJalan->proposal->umkm->nama_usaha ?? 'UMKM') . '.',
            'tombol' => 'Lihat progres',
            'url' => route('investor.infografis.show', $proyekJalan->id_proposal),
            'judulRincian' => 'Yang dikerjakan berikutnya',
            'rincian' => $sisa->map(function ($pekerjaan) {
                $progres = $pekerjaan->ringkasanProgres();

                return [
                    'nama' => $pekerjaan->nama_pekerjaan,
                    'nilai' => $progres['selesai'] . ' dari ' . $progres['target'],
                    'persen' => $progres['selesai'] / max(1, $progres['target']) * 100,
                ];
            })->values()->all(),
        ];
    } else {
        $sorotan = [
            'label' => 'Dana yang siap kamu tawarkan',
            'angka' => $rupiah($dana),
            'ket' => match (true) {
                $dana <= 0 => 'Isi dana tersedia di profil supaya kamu bisa mengajukan penawaran.',
                $terjangkau->isEmpty() => 'Belum ada proposal baru yang kebutuhannya cukup dengan danamu.',
                default => 'Cukup untuk ' . $terjangkau->count() . ' dari ' . $terbuka->count() . ' proposal yang belum kamu tawar.',
            },
            'tombol' => $dana <= 0 ? 'Isi dana tersedia' : 'Lihat daftar inovasi',
            'url' => $dana <= 0 ? route('investor.profil') : route('investor.proposal'),
            'judulRincian' => 'Bidang usahanya',
            'rincian' => $terjangkau->pluck('umkm.bidang_usaha')->unique()->count() < 2 ? [] : $terjangkau->groupBy('umkm.bidang_usaha')->map->count()->sortDesc()->take(3)
                ->map(fn ($jumlah, $bidang) => ['nama' => $bidang, 'nilai' => $jumlah . ' proposal', 'persen' => $jumlah / $terjangkau->count() * 100])
                ->values()->all(),
        ];
    }

    // Tiga kelompok daftar, urut dari yang paling butuh dipantau
    $kelompok = [
        [
            'judul' => 'Penawaran yang diproses',
            'ket' => 'Belum jadi proyek.',
            'jenis' => 'proposal',
            'ikon' => 'send',
            'semua' => $diproses->count() > 4 ? ['Lihat semua (' . $diproses->count() . ')', route('investor.penawaran.index')] : null,
            'baris' => $diproses->take(4)->map(fn ($p) => [
                'nama' => $p->proposal->judul,
                'usaha' => $p->proposal->umkm->nama_usaha ?? 'tidak tersedia',
                'kolom' => ['Dana ditawarkan' => $rupiah($p->jumlah_dana), 'Status' => $labelProses[$p->status]],
            ]),
        ],
        [
            'judul' => 'Proyek yang kamu danai',
            'ket' => 'Sudah disetujui pemerintah.',
            'jenis' => 'proyek',
            'ikon' => 'kanban',
            'semua' => $investasiBerjalanCount > 4 ? ['Lihat semua (' . $investasiBerjalanCount . ')', route('investor.infografis.index')] : null,
            'baris' => $investasiBerjalan->filter(fn ($p) => $p->proposal)->take(4)->map(function ($p) use ($rupiah) {
                $hitung = $p->proposal->ringkasanProgresChecklist();

                return [
                    'nama' => $p->proposal->judul,
                    'usaha' => $p->proposal->umkm->nama_usaha ?? 'tidak tersedia',
                    'kolom' => ['Dana disepakati' => $rupiah($p->jumlah_dana), 'Progres' => $hitung['total_pekerjaan'] > 0 ? $hitung['persentase'] . '%' : 'UMKM belum mengisi checklist'],
                    'aksi' => 'Lihat progres',
                    'url' => route('investor.infografis.show', $p->id_proposal),
                ];
            }),
        ],
        [
            'judul' => 'Inovasi yang cukup dengan danamu',
            'ket' => $penawaranTerbanyak
                ? 'Paling banyak ditawar: ' . $penawaranTerbanyak->judul . ', ' . $penawaranTerbanyak->jumlah_penawaran . ' penawaran.'
                : 'Belum ada investor yang menawar.',
            'jenis' => 'portofolio',
            'ikon' => 'lightbulb',
            'semua' => ['Lihat semua inovasi', route('investor.proposal', ['tab' => 'semua'])],
            'baris' => $terjangkau->take(3)->map(fn ($p) => [
                'nama' => $p->judul,
                'usaha' => $p->umkm->nama_usaha,
                'kolom' => ['Dana dibutuhkan' => $rupiah($p->dana_dibutuhkan), 'Bidang usaha' => $p->umkm->bidang_usaha],
                'aksi' => 'Lihat proposal',
                'url' => route('investor.proposal.show', $p->id_proposal),
            ]),
        ],
    ];
@endphp

@section('sapaan')
    <div class="sapaan">
        <h1>{{ $salam }}, <strong>{{ $investor->nama_investor }}</strong></h1>
        <p>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}</p>
    </div>
@endsection

@section('navbar-aksi')
    <form action="{{ route('investor.proposal') }}" method="GET" class="navbar-aksi" role="search">
        <input type="hidden" name="tab" value="semua">
        <div class="wadah-cari">
            <div class="kotak-cari">
                <input type="search" name="q" aria-label="Cari judul inovasi" placeholder="Cari inovasi" autocomplete="off">
                <button type="submit" aria-label="Cari"><i class="bi bi-search" aria-hidden="true"></i></button>
            </div>
        </div>
    </form>
@endsection

@section('content')

<div class="beranda">

    {{-- SOROTAN --}}
    <section class="panel-utama {{ $sorotan['rincian'] ? '' : 'tanpa-rincian' }}" aria-labelledby="judulSorotan">
        <div class="sorotan-kiri">
            <h2 id="judulSorotan">{{ $sorotan['label'] }}</h2>
            <p class="sorotan-angka {{ mb_strlen($sorotan['angka']) > 13 ? 'panjang' : '' }}">{{ $sorotan['angka'] }}</p>
            <p>{{ $sorotan['ket'] }}</p>
            <a href="{{ $sorotan['url'] }}">{{ $sorotan['tombol'] }}</a>
        </div>

        @if ($sorotan['rincian'])
            <div class="sorotan-kanan">
                <h3>{{ $sorotan['judulRincian'] }}</h3>
                <ul>
                    @foreach ($sorotan['rincian'] as $rinci)
                        <li>
                            @isset($rinci['isi'])
                                <small>{{ $rinci['nama'] }}</small>
                                <strong>{{ $rinci['isi'] }}</strong>
                            @else
                                <div><strong>{{ $rinci['nama'] }}</strong> <span>{{ $rinci['nilai'] }}</span></div>
                                <div class="jalur" aria-hidden="true"><i style="width: {{ round($rinci['persen']) }}%"></i></div>
                            @endisset
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    <aside class="beranda-samping" aria-label="Ringkasan">
        <section class="kartu">
            <h2>Ringkasan</h2>
            <dl class="baris-ringkas">
                <div><i class="bi bi-hourglass" aria-hidden="true"></i><dt>Penawaran diproses</dt><dd>{{ $diproses->count() }}</dd></div>
                <div><i class="bi bi-play" aria-hidden="true"></i><dt>Proyek didanai</dt><dd>{{ $investasiBerjalanCount }}</dd></div>
                <div><i class="bi bi-lightbulb" aria-hidden="true"></i><dt>Inovasi terbuka</dt><dd>{{ $totalInovasi }}</dd></div>
            </dl>
        </section>
    </aside>

</div>

<div class="daftar">
    @foreach ($kelompok as $grup)
        @continue($grup['baris']->isEmpty() && $grup['jenis'] !== 'portofolio')
        <section class="kartu" aria-labelledby="judul-{{ $grup['jenis'] }}">
            <div class="daftar-kepala">
                <div>
                    <h2 id="judul-{{ $grup['jenis'] }}">{{ $grup['judul'] }}</h2>
                    <p>{{ $grup['ket'] }}</p>
                </div>
                @if ($grup['semua'])
                    <a href="{{ $grup['semua'][1] }}" class="tombol-daftar">{{ $grup['semua'][0] }}</a>
                @endif
            </div>

            @if ($grup['baris']->isEmpty())
                <p class="daftar-kosong">
                    @if ($dana <= 0)
                        Dana tersediamu masih Rp0. <a href="{{ route('investor.profil') }}">Isi dana di profil</a>
                    @else
                        Tidak ada proposal baru yang cukup dengan danamu sekarang.
                    @endif
                </p>
            @else
                <ul class="daftar-isi">
                    @foreach ($grup['baris'] as $baris)
                        <li>
                            <span class="ubin {{ $grup['jenis'] }}"><i class="bi bi-{{ $grup['ikon'] }}" aria-hidden="true"></i></span>
                            <strong class="nama">{{ $baris['nama'] }} <small>UMKM: {{ $baris['usaha'] }}</small></strong>
                            @foreach ($baris['kolom'] as $label => $nilai)
                                <span class="kolom"><small>{{ $label }}</small> {{ $nilai }}</span>
                            @endforeach
                            @isset($baris['url'])
                                <a href="{{ $baris['url'] }}" class="tombol-daftar" aria-label="{{ $baris['aksi'] }}: {{ $baris['nama'] }}, {{ $baris['usaha'] }}">{{ $baris['aksi'] }}</a>
                            @endisset
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endforeach
</div>

@endsection
