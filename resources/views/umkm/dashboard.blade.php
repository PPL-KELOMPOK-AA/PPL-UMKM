@extends('layouts.umkm')

@section('title', 'Dashboard UMKM')
@section('navbar-title', 'Dashboard')

@php
    $statusUmkm = $umkm->status_verifikasi ?? 'Menunggu Verifikasi';
    $ditolak = $statusUmkm === 'Ditolak';
    $terverifikasi = $statusUmkm === 'Terverifikasi';

    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');

    $jam = (int) now('Asia/Jakarta')->format('G');
    $salam = $jam < 4 ? 'Selamat malam' : ($jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam')));

    $semuaProposal = \App\Models\Proposal::with('penawaran.investor')
        ->where('id_UMKM', $umkm->id_UMKM)
        ->orderByDesc('id_proposal')
        ->get();
    $semuaPenawaran = $semuaProposal->flatMap->penawaran->sortByDesc('id_penawaran')->values();

    // Proposal yang belum sampai keputusan akhir. Yang butuh tindakan UMKM didahulukan.
    $proposalProses = $semuaProposal->map(function ($proposal) {
        $perStatus = $proposal->penawaran->groupBy('status');
        $masuk = $perStatus->get('menunggu', collect());
        $ditinjau = $perStatus->get('menunggu_pemerintah', collect())
            ->merge($perStatus->get('dipilih_umkm', collect()))
            ->first();
        $revisi = $perStatus->get('revisi_pemerintah', collect())->first();

        $tahap = match (true) {
            $perStatus->has('disetujui_pemerintah') => null,
            $ditinjau !== null => ['kode' => 'ditinjau', 'urutan' => 3, 'langkah' => 3, 'label' => 'Ditinjau pemerintah'],
            $masuk->isNotEmpty() => ['kode' => 'pilih', 'urutan' => 1, 'langkah' => 2, 'label' => $masuk->count() . ' penawaran, pilih satu'],
            $revisi !== null => ['kode' => 'revisi', 'urutan' => 2, 'langkah' => 3, 'label' => 'Perlu revisi'],
            $perStatus->has('ditolak_pemerintah') => null,
            default => ['kode' => 'menunggu', 'urutan' => 4, 'langkah' => 2, 'label' => 'Menunggu penawaran'],
        };

        return $tahap ? (object) ($tahap + [
            'proposal' => $proposal,
            'masuk' => $masuk,
            'terpilih' => $ditinjau ?? $revisi,
        ]) : null;
    })->filter()->sortBy('urutan')->values();

    // Panel sorotan: satu hal terpenting sesuai kondisi usaha, dengan info yang tidak ada di daftar bawah.
    $proyekJalan = $inovasis->filter(fn ($i) => $i->status === 'Berjalan' && $i->proposal)
        ->first(fn ($i) => $i->proposal->ringkasanProgresChecklist()['persentase'] < 100);
    $utama = $proposalProses->first();
    $kodeSorotan = match (true) {
        ! $terverifikasi => 'verifikasi',
        in_array($utama?->kode, ['pilih', 'revisi'], true) => $utama->kode,
        $proyekJalan !== null => 'proyek',
        default => $utama->kode ?? 'kosong',
    };

    $rincianInvestor = fn ($investor) => $investor
        ->groupBy(fn ($i) => \Illuminate\Support\Str::ucfirst(trim($i->jenis_investor)))
        ->map->count()->sortDesc()->take(3)
        ->map(fn ($jumlah, $jenis) => ['nama' => $jenis, 'nilai' => $jumlah, 'persen' => $jumlah / $investor->count() * 100])
        ->values()->all();
    $rincianSepakat = fn ($tawaran) => [
        ['nama' => 'Investor', 'isi' => $tawaran->investor->nama_investor ?? 'Investor'],
        ['nama' => 'Persyaratan', 'isi' => $tawaran->persyaratan],
        ['nama' => 'Ditawarkan', 'isi' => $tawaran->tanggal_penawaran?->locale('id')->translatedFormat('j F Y') ?? '-'],
    ];

    if ($kodeSorotan === 'verifikasi') {
        $sorotan = [
            'label' => 'Verifikasi usaha',
            'angka' => $ditolak ? 'Perlu diperbaiki' : 'Sedang diperiksa',
            'ket' => $ditolak
                ? 'Alasan: ' . ($umkm->catatan_verifikasi ?: 'data profil atau NIB belum sesuai.')
                : 'Cocokkan lagi datamu. Kalau ada yang salah, perbaiki sebelum pemerintah memutuskan.',
            'tombol' => $ditolak ? 'Perbaiki Profil' : 'Ubah Profil',
            'url' => route('umkm.profil'),
            'judulRincian' => 'Data yang diperiksa',
            'rincian' => [
                ['nama' => 'NIB', 'isi' => $umkm->NIB],
                ['nama' => 'Bidang usaha', 'isi' => $umkm->bidang_usaha],
                ['nama' => 'Alamat', 'isi' => $umkm->alamat],
            ],
        ];
    } elseif ($kodeSorotan === 'pilih') {
        $terurut = $utama->masuk->sortByDesc(fn ($p) => (float) $p->jumlah_dana)->values();
        $menutup = (int) floor($terurut[0]->jumlah_dana / max(1, $utama->proposal->dana_dibutuhkan) * 100);
        $sorotan = [
            'label' => ($terurut->count() > 1 ? 'Penawaran tertinggi untuk ' : 'Penawaran untuk ') . $utama->proposal->judul,
            'angka' => $rupiah($terurut[0]->jumlah_dana),
            'ket' => $menutup >= 100 ? 'Cukup untuk menutup semua dana yang kamu butuhkan.' : 'Menutup ' . $menutup . '% dari dana yang kamu butuhkan.',
            'tombol' => $terurut->count() > 1 ? 'Bandingkan dan pilih' : 'Lihat penawaran',
            'url' => route('umkm.penawaran.pilih', $utama->proposal->id_proposal),
            'judulRincian' => $terurut->count() > 3 ? '3 dari ' . $terurut->count() . ' penawaran' : $terurut->count() . ' penawaran masuk',
            'rincian' => $terurut->take(3)->map(fn ($p) => [
                'nama' => $p->investor->nama_investor ?? 'Investor',
                'nilai' => $rupiah($p->jumlah_dana),
                'ket' => $p->persyaratan,
            ])->all(),
        ];
    } elseif ($kodeSorotan === 'revisi') {
        $sorotan = [
            'label' => 'Tinjauan pemerintah untuk ' . $utama->proposal->judul,
            'angka' => 'Perlu revisi',
            'ket' => 'Catatan: ' . ($utama->terpilih->catatan_pemerintah ?: 'tidak ada catatan.'),
            'tombol' => 'Perbaiki proposal',
            'url' => route('umkm.proposal.revisi', $utama->proposal->id_proposal),
            'judulRincian' => 'Penawaran yang kamu pilih',
            'rincian' => $rincianSepakat($utama->terpilih),
        ];
    } elseif ($kodeSorotan === 'ditinjau') {
        $sorotan = [
            'label' => 'Dana untuk ' . $utama->proposal->judul,
            'angka' => $rupiah($utama->terpilih->jumlah_dana),
            'ket' => 'Tinggal menunggu persetujuan pemerintah. Kalau disetujui, proposalmu langsung jadi proyek.',
            'judulRincian' => 'Penawaran yang kamu pilih',
            'rincian' => $rincianSepakat($utama->terpilih),
        ];
    } elseif ($kodeSorotan === 'proyek') {
        $hitung = $proyekJalan->proposal->ringkasanProgresChecklist();
        $sisa = $proyekJalan->proposal->detailPekerjaan->where('status', '!=', 'selesai')
            ->sortBy(fn ($p) => $p->status === 'berlangsung' ? 0 : 1)->take(3);
        $danaProyek = $semuaPenawaran->first(fn ($p) => $p->id_proposal === $proyekJalan->id_proposal && $p->status === 'disetujui_pemerintah');
        $sorotan = [
            'label' => 'Progres ' . $proyekJalan->nama_inovasi,
            'angka' => $hitung['persentase'] . '%',
            'ket' => $hitung['total_unit'] > 0
                ? $hitung['unit_selesai'] . ' dari ' . $hitung['total_unit'] . ' item pekerjaan sudah selesai.'
                : 'Belum ada pekerjaan. Susun checklist supaya investor bisa ikut memantau.',
            'tombol' => $hitung['total_unit'] > 0 ? 'Perbarui checklist' : 'Buat checklist',
            'url' => route('umkm.inovasi.checklist', $proyekJalan->id_inovasi),
            'judulRincian' => $sisa->isEmpty() ? 'Pendanaan proyek ini' : 'Yang dikerjakan berikutnya',
            'rincian' => $sisa->isEmpty() ? ($danaProyek ? $rincianSepakat($danaProyek) : []) : $sisa->map(function ($pekerjaan) {
                $progres = $pekerjaan->ringkasanProgres();

                return [
                    'nama' => $pekerjaan->nama_pekerjaan,
                    'nilai' => $progres['selesai'] . ' dari ' . $progres['target'],
                    'persen' => $progres['selesai'] / max(1, $progres['target']) * 100,
                ];
            })->values()->all(),
        ];
    } else {
        $semuaInvestor = \App\Models\Investor::get(['id_investor', 'jenis_investor', 'dana_tersedia']);
        $cocok = $utama
            ? $semuaInvestor->filter(fn ($i) => (float) $i->dana_tersedia >= (float) $utama->proposal->dana_dibutuhkan)
            : $semuaInvestor;
        $tanpaPortofolio = $inovasis->whereNull('id_proposal')->isEmpty();
        $sorotan = [
            'label' => $utama ? 'Investor yang bisa menawar ' . $utama->proposal->judul : 'Investor di MitraUMKM',
            'angka' => $cocok->isNotEmpty() ? $cocok->count() . ' investor' : ($utama ? 'Belum ada' : 'Segera hadir'),
            'ket' => match (true) {
                ! $utama => 'Kirim proposalmu supaya mereka bisa mengajukan penawaran.',
                $cocok->isEmpty() => 'Dana investor yang terdaftar masih di bawah kebutuhanmu. Proposalmu tetap tampil di daftar mereka.',
                default => 'Dari ' . $semuaInvestor->count() . ' investor terdaftar, segini yang dananya cukup untuk kebutuhanmu.' . ($tanpaPortofolio ? ' Mereka melihat portofolio saat membandingkan UMKM, dan punyamu masih kosong.' : ''),
            },
            'tombol' => ! $utama ? 'Ajukan proposal' : ($tanpaPortofolio ? 'Lengkapi portofolio' : null),
            'url' => ! $utama ? route('umkm.proposal.create') : ($tanpaPortofolio ? route('umkm.inovasi.create') : null),
            'judulRincian' => 'Jenis investornya',
            'rincian' => $cocok->isEmpty() ? [] : $rincianInvestor($cocok),
        ];
    }

    // Tiga kelompok daftar. Baris tanpa 'url' memang belum punya yang bisa dibuka.
    $kelompok = collect([
        [
            'judul' => 'Proposal yang diproses',
            'ket' => 'Proposal yang belum jadi proyek.',
            'jenis' => 'proposal',
            'ikon' => 'file-earmark-text',
            'baris' => ($terverifikasi ? $proposalProses : collect())->map(fn ($item) => [
                'nama' => $item->proposal->judul,
                'kolom' => ['Dana dibutuhkan' => $rupiah($item->proposal->dana_dibutuhkan), 'Status' => $item->kode === 'pilih' ? $item->masuk->count() . ' penawaran masuk' : $item->label],
                'rinci' => 'Tahap ' . $item->langkah . ' dari 4',
                'catatan' => $item->kode === 'revisi' && ! ($kodeSorotan === 'revisi' && $item === $utama) ? ($item->terpilih->catatan_pemerintah ?: 'Tidak ada catatan.') : null,
                'aksi' => ['pilih' => 'Pilih penawaran', 'revisi' => 'Perbaiki'][$item->kode] ?? null,
                'url' => match ($item->kode) {
                    'pilih' => route('umkm.penawaran.pilih', $item->proposal->id_proposal),
                    'revisi' => route('umkm.proposal.revisi', $item->proposal->id_proposal),
                    default => null,
                },
            ]),
        ],
        [
            'judul' => 'Proyek yang didanai',
            'ket' => 'Sudah disetujui pemerintah.',
            'jenis' => 'proyek',
            'ikon' => 'kanban',
            'baris' => $inovasis->filter(fn ($i) => $i->id_proposal)->map(function ($inovasi) use ($semuaPenawaran, $rupiah, $kodeSorotan, $proyekJalan) {
                $dana = $semuaPenawaran->first(fn ($p) => $p->id_proposal === $inovasi->id_proposal && $p->status === 'disetujui_pemerintah');

                return [
                    'nama' => $inovasi->nama_inovasi,
                    'kolom' => ['Dana disepakati' => $dana ? $rupiah($dana->jumlah_dana) : 'Belum tercatat', 'Status' => $inovasi->status],
                    'rinci' => $inovasi->status === 'Berjalan' && $inovasi->proposal && ! ($kodeSorotan === 'proyek' && $inovasi === $proyekJalan) ? $inovasi->proposal->ringkasanProgresChecklist()['persentase'] . '% checklist selesai' : null,
                    'aksi' => 'Buka checklist',
                    'url' => route('umkm.inovasi.checklist', $inovasi->id_inovasi),
                ];
            }),
        ],
        [
            'judul' => 'Portofolio inovasi',
            'ket' => 'Karya usahamu yang dilihat investor.',
            'jenis' => 'portofolio',
            'ikon' => 'lightbulb',
            'baris' => $inovasis->reject(fn ($i) => $i->id_proposal)->map(fn ($inovasi) => [
                'nama' => $inovasi->nama_inovasi,
                'kolom' => ['Bidang' => $inovasi->kategori, 'Status' => $inovasi->status],
                'aksi' => null,
                'url' => null,
            ]),
        ],
    ])->filter(fn ($k) => $k['jenis'] === 'portofolio' || $k['baris']->isNotEmpty());

    // Grafik jumlah penawaran empat bulan terakhir
    $bulan = collect(range(3, 0))->map(function ($mundur) use ($semuaPenawaran) {
        $tanggal = now('Asia/Jakarta')->startOfMonth()->subMonths($mundur)->locale('id');

        return [
            'nama' => $tanggal->translatedFormat('M'),
            'total' => $semuaPenawaran
                ->filter(fn ($p) => $p->tanggal_penawaran?->format('Y-m') === $tanggal->format('Y-m'))
                ->count(),
        ];
    });
    $puncak = $bulan->max('total');
    $titik = $bulan->values()->map(fn ($b, $i) => ['x' => 25 + $i * 50, 'y' => 74 - ($puncak > 0 ? $b['total'] / $puncak * 52 : 0)]);
    $garis = 'M0 ' . $titik[0]['y'] . ' L' . $titik[0]['x'] . ' ' . $titik[0]['y'];
    foreach ($titik->slice(1) as $i => $t) {
        $garis .= ' C' . ($t['x'] - 25) . ' ' . $titik[$i - 1]['y'] . ' ' . ($t['x'] - 25) . ' ' . $t['y'] . ' ' . $t['x'] . ' ' . $t['y'];
    }
    $garis .= ' L200 ' . $titik[3]['y'];
    $indeksPuncak = $bulan->search(fn ($b) => $b['total'] === $puncak);
@endphp

@section('sapaan')
    <div class="sapaan">
        <h1>{{ $salam }}, <strong>{{ $umkm->nama_usaha }}</strong></h1>
        <p>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}</p>
    </div>
@endsection

@section('navbar-aksi')
    <div class="navbar-aksi">
        <div class="wadah-cari">
        <label class="kotak-cari">
            <span class="visually-hidden">Cari proposal atau inovasi</span>
            <input type="search" id="cariDaftar" placeholder="Cari proposal" autocomplete="off">
            <i class="bi bi-search" aria-hidden="true"></i>
        </label>
        <div class="hasil-cari" id="hasilCari" role="status" hidden></div>
        </div>
    </div>
@endsection

@section('content')

@foreach (['error' => 'danger', 'success' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show mb-4" role="alert" style="border-radius: 20px;">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

<div class="beranda">

    {{-- SOROTAN --}}
    <section class="panel-utama {{ $sorotan['rincian'] ? '' : 'tanpa-rincian' }}" aria-labelledby="judulSorotan">
        <div class="sorotan-kiri">
            <h2 id="judulSorotan">{{ $sorotan['label'] }}</h2>
            <p class="sorotan-angka {{ mb_strlen($sorotan['angka']) > 13 ? 'panjang' : '' }}">{{ $sorotan['angka'] }}</p>
            <p>{{ $sorotan['ket'] }}</p>
            @if (! empty($sorotan['url']))
                <a href="{{ $sorotan['url'] }}">{{ $sorotan['tombol'] }}</a>
            @endif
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
                                @isset($rinci['persen'])
                                    <div class="jalur" aria-hidden="true"><i style="width: {{ round($rinci['persen']) }}%"></i></div>
                                @endisset
                                @isset($rinci['ket'])
                                    <small class="dua-baris">{{ $rinci['ket'] }}</small>
                                @endisset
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
                <div><i class="bi bi-hourglass" aria-hidden="true"></i><dt>Proposal diproses</dt><dd>{{ $terverifikasi ? $proposalProses->count() : 0 }}</dd></div>
                <div><i class="bi bi-play" aria-hidden="true"></i><dt>Proyek berjalan</dt><dd>{{ $inovasiBerjalan ?? 0 }}</dd></div>
                <div><i class="bi bi-lightbulb" aria-hidden="true"></i><dt>Total inovasi</dt><dd>{{ $totalInovasi ?? 0 }}</dd></div>
            </dl>
        </section>
    </aside>

</div>

<div class="beranda-bawah {{ $puncak === 0 ? 'satu' : '' }}">

    {{-- DAFTAR PROPOSAL, PROYEK, DAN PORTOFOLIO --}}
    <div class="daftar" id="isiDaftar">
        @foreach ($kelompok as $grup)
            <section class="kartu" aria-labelledby="judul-{{ $grup['jenis'] }}">
                <div class="daftar-kepala">
                    <div>
                        <h2 id="judul-{{ $grup['jenis'] }}">{{ $grup['judul'] }}</h2>
                        <p>{{ $grup['ket'] }}</p>
                    </div>
                    @if ($grup['jenis'] === 'portofolio')
                        <a href="{{ route('umkm.inovasi.index') }}" class="tombol-daftar">
                            {{ $grup['baris']->count() > 4 ? 'Lihat semua (' . $grup['baris']->count() . ')' : 'Kelola portofolio' }}
                        </a>
                    @endif
                </div>

                @if ($grup['baris']->isEmpty())
                    <p class="daftar-kosong">
                        Belum ada portofolio. <a href="{{ route('umkm.inovasi.create') }}">Tambah portofolio pertama</a>
                    </p>
                @else
                    <ul class="daftar-isi">
                        @foreach ($grup['baris']->values() as $baris)
                            <li id="{{ $grup['jenis'] }}-{{ $loop->iteration }}" data-nama="{{ mb_strtolower($baris['nama'] . ' ' . $grup['judul'] . ' ' . implode(' ', $baris['kolom'])) }}"
                                data-url="{{ $baris['url'] ?? ($grup['jenis'] === 'portofolio' ? route('umkm.inovasi.index') : '#' . $grup['jenis'] . '-' . $loop->iteration) }}"
                                @if ($grup['jenis'] === 'portofolio' && $loop->index >= 4) hidden @endif>
                                <span class="ubin {{ $grup['jenis'] }}"><i class="bi bi-{{ $grup['ikon'] }}" aria-hidden="true"></i></span>
                                <strong class="nama">{{ $baris['nama'] }}</strong>
                                @foreach ($baris['kolom'] as $label => $nilai)
                                    <span class="kolom"><small>{{ $label }}</small> <span>{{ $nilai }}</span>@if ($loop->last && ! empty($baris['rinci'])) <small>{{ $baris['rinci'] }}</small>@endif</span>
                                @endforeach
                                @if ($baris['url'])
                                    <a href="{{ $baris['url'] }}" class="tombol-daftar {{ $grup['jenis'] === 'proposal' ? 'penting' : '' }}" aria-label="{{ $baris['aksi'] }}: {{ $baris['nama'] }}">{{ $baris['aksi'] }}</a>
                                @endif
                                @if (! empty($baris['catatan']))
                                    <p class="catatan"><strong>Catatan pemerintah:</strong> {{ $baris['catatan'] }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </div>

    @if ($puncak > 0)
    <div class="daftar">
        <section class="kartu">
            <h2>Jumlah penawaran</h2>
            <p>4 bulan terakhir</p>

            <div class="grafik">
                <svg viewBox="0 0 200 88" preserveAspectRatio="none" role="img"
                     aria-label="{{ $bulan->map(fn ($b) => $b['nama'] . ' ' . $b['total'] . ' penawaran')->join(', ') }}">
                    <defs>
                        <linearGradient id="isiGrafik" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" style="stop-color: var(--blue)" stop-opacity="0.34"/>
                            <stop offset="1" style="stop-color: var(--blue)" stop-opacity="0.04"/>
                        </linearGradient>
                    </defs>
                    <path d="{{ $garis }} L200 88 L0 88 Z" fill="url(#isiGrafik)"/>
                    <path d="{{ $garis }}" fill="none" style="stroke: var(--blue)" stroke-width="2" vector-effect="non-scaling-stroke"/>
                </svg>

                    <span class="gelembung" style="left: {{ min(70, $titik[$indeksPuncak]['x'] / 2) }}%; top: {{ $titik[$indeksPuncak]['y'] - 8 }}px;">{{ $puncak }} penawaran</span>

                <div class="bulan" aria-hidden="true">
                    @foreach ($bulan as $b)
                        <span>{{ $b['nama'] }}</span>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
    @endif

</div>

@endsection

@push('scripts')
<script>
    (function () {
        const cari = document.getElementById('cariDaftar');
        const hasil = document.getElementById('hasilCari');
        const baris = Array.from(document.querySelectorAll('#isiDaftar [data-nama]'));

        cari.addEventListener('input', function () {
            const kata = cari.value.trim().toLowerCase();
            const cocok = baris.filter((item) => item.dataset.nama.includes(kata)).slice(0, 5);

            hasil.hidden = kata === '';
            hasil.replaceChildren(...(cocok.length ? cocok.map(function (item) {
                const tautan = document.createElement('a');
                const nama = document.createElement('strong');
                tautan.href = item.dataset.url;
                nama.textContent = item.querySelector('.nama').textContent;
                tautan.append(nama, item.querySelector('.kolom:nth-of-type(3) > span').textContent);
                return tautan;
            }) : [Object.assign(document.createElement('p'), { textContent: 'Tidak ada proposal atau inovasi yang cocok.' })]));
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !hasil.hidden) {
                hasil.hidden = true;
                cari.focus();
            }
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.wadah-cari')) {
                hasil.hidden = true;
            }
        });
    })();
</script>
@endpush
