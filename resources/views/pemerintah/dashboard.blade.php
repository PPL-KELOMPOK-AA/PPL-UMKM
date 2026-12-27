@extends('layouts.pemerintah')

@section('title', 'Dashboard Pemerintah')

@php
    use App\Models\Investor;
    use App\Models\PenawaranPendanaan;
    use App\Models\Umkm;

    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $tanggal = fn ($waktu) => $waktu?->locale('id')->translatedFormat('j M Y') ?? 'Tidak tercatat';

    $jam = (int) now('Asia/Jakarta')->format('G');
    $salam = $jam < 4 ? 'Selamat malam' : ($jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam')));

    // Tiga antrean yang butuh keputusan, yang paling lama menunggu di atas
    $antreUmkm = Umkm::whereNotIn('status_verifikasi', [Umkm::STATUS_TERVERIFIKASI, Umkm::STATUS_DITOLAK])->orderBy('updated_at')->get();
    $antreInvestor = Investor::whereNotIn('status_verifikasi', ['Terverifikasi', 'Ditolak'])->orderBy('updated_at')->get();
    $antreKolaborasi = PenawaranPendanaan::with('proposal.umkm')->where('status', PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH)->orderBy('updated_at')->get();
    $totalAntre = $antreUmkm->count() + $antreInvestor->count() + $antreKolaborasi->count();

    $terlama = collect()
        ->concat($antreUmkm->take(1)->map(fn ($u) => ['nama' => $u->nama_usaha, 'waktu' => $u->updated_at, 'url' => route('pemerintah.umkm.show', $u->id_UMKM)]))
        ->concat($antreInvestor->take(1)->map(fn ($i) => ['nama' => $i->nama_investor, 'waktu' => $i->updated_at, 'url' => route('pemerintah.verifikasi.investor.show', $i->id_investor)]))
        ->concat($antreKolaborasi->take(1)->map(fn ($k) => ['nama' => $k->proposal->judul ?? 'Kolaborasi tanpa judul', 'waktu' => $k->updated_at, 'url' => route('pemerintah.kolaborasi.show', $k->id_penawaran)]))
        ->sortBy(fn ($a) => $a['waktu']?->timestamp ?? 0)->first();

    // Yang menunggu tinjauan naik ke atas
    $kolaborasiUrut = $kolaborasiTerbaru->sortBy(fn ($k) => $k->status === PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH ? 0 : 1)->values();
    $statusMeta = PenawaranPendanaan::statusMeta();

    $verifikasi = [
        ['kode' => 'umkm', 'judul' => 'UMKM menunggu verifikasi', 'ikon' => 'shop', 'jumlah' => $antreUmkm->count(), 'semua' => route('pemerintah.umkm.index', ['status' => 'menunggu']),
            'baris' => $antreUmkm->take(3)->map(fn ($u) => ['nama' => $u->nama_usaha, 'ket' => 'Bidang ' . ($u->bidang_usaha ?? 'belum diisi'), 'kolom' => ['NIB' => $u->NIB ?? 'Belum diisi', 'Data dikirim' => $tanggal($u->updated_at)], 'url' => route('pemerintah.umkm.show', $u->id_UMKM)])],
        ['kode' => 'investor', 'judul' => 'Investor menunggu verifikasi', 'ikon' => 'person', 'jumlah' => $antreInvestor->count(), 'semua' => route('pemerintah.verifikasi.investor.index', ['status' => 'menunggu']),
            'baris' => $antreInvestor->take(3)->map(fn ($i) => ['nama' => $i->nama_investor, 'ket' => 'Jenis ' . ($i->jenis_investor ?? 'belum diisi'), 'kolom' => ['Dana tersedia' => $rupiah($i->dana_tersedia), 'Data dikirim' => $tanggal($i->updated_at)], 'url' => route('pemerintah.verifikasi.investor.show', $i->id_investor)])],
    ];
@endphp

@push('styles')
<style>
    .baris-ringkas dd {
        white-space: nowrap;
    }

    .daftar-isi.tanpa-aksi li {
        grid-template-columns: 44px minmax(0, 1.6fr) minmax(0, 1fr) minmax(0, 0.8fr);
    }

    .tahap {
        display: grid;
        gap: 16px;
        margin: 18px 0 0;
        padding: 0;
        list-style: none;
        color: var(--navy);
        font-size: 14px;
    }

    .tahap li > div:first-child {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 7px;
    }

    .tahap strong {
        font-variant-numeric: tabular-nums;
    }

    @media (max-width: 767.98px) {
        .daftar-isi.tanpa-aksi li {
            grid-template-columns: 44px repeat(2, minmax(0, 1fr));
        }
    }
</style>
@endpush

@section('sapaan')
    <div class="sapaan">
        <h1>{{ $salam }}, <strong>{{ session('auth_username', 'Pemerintah') }}</strong></h1>
        <p>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}</p>
    </div>
@endsection

@section('navbar-aksi')
    <form action="{{ route('pemerintah.kolaborasi.index') }}" method="GET" class="navbar-aksi" role="search">
        <div class="wadah-cari">
            <div class="kotak-cari">
                <input type="search" name="q" aria-label="Cari kolaborasi dari nama UMKM, investor, atau inovasi" placeholder="Cari kolaborasi" autocomplete="off">
                <button type="submit" aria-label="Cari"><i class="bi bi-search" aria-hidden="true"></i></button>
            </div>
        </div>
    </form>
@endsection

@section('content')

<div class="beranda">

    {{-- SOROTAN --}}
    <section class="panel-utama {{ $totalAntre > 0 ? '' : 'tanpa-rincian' }}" aria-labelledby="judulSorotan">
        <div class="sorotan-kiri">
            @if ($totalAntre > 0)
                <h2 id="judulSorotan">Menunggu keputusanmu</h2>
                <p class="sorotan-angka">{{ $totalAntre }}</p>
                <p>Paling lama: {{ $terlama['nama'] }}{{ $terlama['waktu'] ? ', dikirim ' . $terlama['waktu']->locale('id')->diffForHumans() : '' }}.</p>
                <a href="{{ $terlama['url'] }}">Tinjau yang paling lama</a>
            @else
                <h2 id="judulSorotan">Dana yang sudah disepakati</h2>
                <p class="sorotan-angka {{ $danaDisepakati >= 1_000_000_000 ? 'panjang' : '' }}">{{ $rupiah($danaDisepakati) }}</p>
                <p>Dari {{ $kolaborasiBerjalan }} kolaborasi. Tidak ada yang menunggu keputusanmu sekarang.</p>
                <a href="{{ route('pemerintah.kolaborasi.index') }}">Lihat kolaborasi</a>
            @endif
        </div>

        @if ($totalAntre > 0)
            <div class="sorotan-kanan">
                <h3>Isi antreannya</h3>
                <ul>
                    @foreach (['Verifikasi UMKM' => $antreUmkm, 'Verifikasi investor' => $antreInvestor, 'Tinjauan kolaborasi' => $antreKolaborasi] as $nama => $antrean)
                        <li>
                            <div><strong>{{ $nama }}</strong> <span>{{ $antrean->count() }}</span></div>
                            <div class="jalur" aria-hidden="true"><i style="width: {{ round($antrean->count() / $totalAntre * 100) }}%"></i></div>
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
                <div><i class="bi bi-shop" aria-hidden="true"></i><dt>UMKM terdaftar</dt><dd>{{ $totalUmkm }}</dd></div>
                <div><i class="bi bi-play" aria-hidden="true"></i><dt>Proyek disetujui</dt><dd>{{ $kolaborasiBerjalan }}</dd></div>
                @if ($totalAntre > 0)
                    <div><i class="bi bi-cash-stack" aria-hidden="true"></i><dt>Total dana</dt><dd title="{{ $rupiah($danaDisepakati) }}">{{ str_replace('Rp ', 'Rp', $danaRingkas) }}</dd></div>
                @else
                    <div><i class="bi bi-lightbulb" aria-hidden="true"></i><dt>Inovasi UMKM</dt><dd>{{ $totalInovasi }}</dd></div>
                @endif
            </dl>
        </section>
    </aside>

</div>

<div class="daftar">
    @foreach ($verifikasi as $grup)
        @continue($grup['jumlah'] === 0)
        <section class="kartu" aria-labelledby="judul-{{ $grup['kode'] }}">
            <div class="daftar-kepala">
                <h2 id="judul-{{ $grup['kode'] }}">{{ $grup['judul'] }}</h2>
                @if ($grup['jumlah'] > 3)
                    <a href="{{ $grup['semua'] }}" class="tombol-daftar">Lihat semua ({{ $grup['jumlah'] }})</a>
                @endif
            </div>
            <ul class="daftar-isi">
                @foreach ($grup['baris'] as $baris)
                    <li>
                        <span class="ubin portofolio"><i class="bi bi-{{ $grup['ikon'] }}" aria-hidden="true"></i></span>
                        <strong class="nama">{{ $baris['nama'] }} <small>{{ $baris['ket'] }}</small></strong>
                        @foreach ($baris['kolom'] as $label => $nilai)
                            <span class="kolom"><small>{{ $label }}</small> {{ $nilai }}</span>
                        @endforeach
                        <a href="{{ $baris['url'] }}" class="tombol-daftar penting" aria-label="Tinjau {{ $baris['nama'] }}">Tinjau</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach

    <section class="kartu" aria-labelledby="judul-kolaborasi">
        <div class="daftar-kepala">
            <div>
                <h2 id="judul-kolaborasi">Kolaborasi terbaru</h2>
                <p>Penawaran yang sudah dipilih UMKM.</p>
            </div>
            <a href="{{ route('pemerintah.kolaborasi.index') }}" class="tombol-daftar">Lihat semua</a>
        </div>
        @if ($kolaborasiUrut->isEmpty())
            <p class="daftar-kosong">Belum ada data kolaborasi untuk ditampilkan.</p>
        @else
            <ul class="daftar-isi">
                @foreach ($kolaborasiUrut as $k)
                    @php $perluTinjau = $k->status === PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH; @endphp
                    <li>
                        <span class="ubin proposal"><i class="bi bi-people" aria-hidden="true"></i></span>
                        <strong class="nama">{{ $k->proposal->judul ?? 'Proposal tidak tersedia' }} <small>UMKM: {{ $k->proposal->umkm->nama_usaha ?? 'tidak tersedia' }}</small></strong>
                        <span class="kolom"><small>Investor</small> {{ $k->investor->nama_investor ?? 'Tidak tersedia' }} <small>{{ $rupiah($k->jumlah_dana) }}</small></span>
                        <span class="kolom"><small>Status</small> {{ $k->status_label }}</span>
                        <a href="{{ route('pemerintah.kolaborasi.show', $k->id_penawaran) }}" class="tombol-daftar {{ $perluTinjau ? 'penting' : '' }}"
                           aria-label="{{ $perluTinjau ? 'Tinjau' : 'Lihat detail' }} {{ $k->proposal->judul ?? 'kolaborasi' }}, {{ $k->proposal->umkm->nama_usaha ?? 'UMKM' }}">{{ $perluTinjau ? 'Tinjau' : 'Lihat detail' }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <div class="dua-kolom">
        <section class="kartu" aria-labelledby="judul-inovasi">
            <h2 id="judul-inovasi">Inovasi terbaru</h2>
            @if ($inovasiTerbaru->isEmpty())
                <p class="daftar-kosong">Belum ada data inovasi untuk ditampilkan.</p>
            @else
                <p>{{ $totalInovasi }} inovasi: {{ $inovasiPerStatus['Berjalan'] ?? 0 }} berjalan, {{ $inovasiPerStatus['Selesai'] ?? 0 }} selesai, {{ $inovasiPerStatus['Rencana'] ?? 0 }} rencana.</p>
                <ul class="daftar-isi tanpa-aksi">
                    @foreach ($inovasiTerbaru as $inovasi)
                        <li>
                            <span class="ubin portofolio"><i class="bi bi-lightbulb" aria-hidden="true"></i></span>
                            <strong class="nama">{{ $inovasi->nama_inovasi }} <small>UMKM: {{ $inovasi->umkm->nama_usaha ?? 'tidak tersedia' }}</small></strong>
                            <span class="kolom"><small>Kategori</small> {{ $inovasi->kategori }}</span>
                            <span class="kolom"><small>Status</small> {{ $inovasi->status }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="kartu" aria-labelledby="judul-tahap">
            <h2 id="judul-tahap">Penawaran per tahap</h2>
            @if ($totalPenawaran === 0)
                <p class="daftar-kosong">Belum ada penawaran dari investor.</p>
            @else
                <p>{{ $totalPenawaran }} penawaran dari investor.</p>
                <ul class="tahap">
                    @foreach ($ringkasan as $status => $data)
                        @continue($data['jumlah'] === 0)
                        <li>
                            <div><span>{{ $statusMeta[$status]['label'] }}</span> <strong>{{ $data['jumlah'] }}</strong></div>
                            <div class="batang" aria-hidden="true"><i style="width: {{ round($data['jumlah'] / $totalPenawaran * 100) }}%"></i></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>

@endsection
