@php
    $canEditChecklist = $canEditChecklist ?? false;

    $pekerjaan = $proposal->detailPekerjaan;
    $ringkasan = $proposal->ringkasanProgresChecklist();

    $selesai = $pekerjaan->where('status', 'selesai');
    $berlangsung = $pekerjaan->where('status', 'berlangsung');
    $belumDikerjakan = $pekerjaan->where('status', 'belum_dikerjakan');

    $totalPekerjaan = $ringkasan['total_pekerjaan'];
    $totalSelesai = $ringkasan['pekerjaan_selesai'];
    $persentase = $ringkasan['persentase'];

    $penawaranDisetujui = $proposal->penawaranDisetujui;
    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
    $keliling = 326.73; // 2 x pi x jari-jari 52

    $kelompok = [
        ['Pekerjaan Sedang Berlangsung', $berlangsung, 'jalan'],
        ['Pekerjaan Belum Dikerjakan', $belumDikerjakan, 'belum'],
        ['Pekerjaan Selesai', $selesai, 'tuntas'],
    ];
@endphp

@once
<style>
    .infografis-card {
        margin-bottom: 40px;
        scroll-margin-top: 24px;
    }

    .infografis-atas {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
        gap: 28px;
        padding: 28px;
        border-radius: 30px;
        background: var(--sorot, linear-gradient(115deg, #1b3254 0%, #243f65 45%, #34588a 100%));
        color: var(--sorot-teks, #ffffff);
    }

    .infografis-utama {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 26px;
    }

    .infografis-cincin {
        width: 136px;
        height: 136px;
        position: relative;
        flex-shrink: 0;
    }

    .infografis-cincin svg {
        width: 100%;
        height: 100%;
        display: block;
        transform: rotate(-90deg);
    }

    .infografis-cincin strong {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
        letter-spacing: -0.04em;
    }

    .infografis-utama h2 {
        margin: 0 0 6px;
        color: inherit;
        font-size: 21px;
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .infografis-utama p {
        margin: 0;
        color: var(--sorot-redup, #dbe5f1);
        font-size: 14px;
    }

    .infografis-utama a {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        margin-top: 16px;
        padding: 8px 22px;
        border-radius: 999px;
        background: var(--sorot-tombol, #ffffff);
        color: var(--sorot-tombol-teks, #102037);
        font-size: 14px;
        font-weight: 700;
    }

    .infografis-utama a:hover {
        background: var(--sorot-tombol-hover, #dfe9f6);
    }

    .infografis-utama a:focus-visible {
        outline-color: var(--sorot-teks, #ffffff);
    }

    .infografis-fakta {
        min-width: 0;
        display: grid;
        align-content: center;
        gap: 12px;
        margin: 0;
        padding: 20px 22px;
        border: 1px solid var(--sorot-garis, rgba(255, 255, 255, 0.24));
        border-radius: 22px;
        background: var(--sorot-kotak, rgba(16, 32, 55, 0.28));
        font-size: 14px;
    }

    .infografis-fakta div {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 16px;
    }

    .infografis-fakta dt {
        flex-shrink: 0;
        color: var(--sorot-redup, #dbe5f1);
        font-weight: 400;
    }

    .infografis-fakta dd {
        min-width: 0;
        margin: 0;
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .infografis-bawah {
        margin-top: 24px;
        padding: 24px;
        border: 1px solid var(--border, #cfd8e4);
        border-radius: 28px;
        background: var(--white, #ffffff);
    }

    .infografis-bagian {
        height: 12px;
        display: flex;
        gap: 3px;
        overflow: hidden;
        border-radius: 999px;
    }

    .infografis-bagian i,
    .infografis-tanda::before {
        background: var(--jalur-bg, #cdd7e4);
    }

    .infografis-bagian .jalan,
    .infografis-tanda.jalan::before {
        background: var(--aksen, #35588a);
    }

    .infografis-bagian .tuntas,
    .infografis-tanda.tuntas::before {
        background: var(--hijau, #25663e);
    }

    .infografis-kelompok {
        margin-top: 28px;
    }

    .infografis-tanda {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        color: var(--navy, #102037);
        font-size: 16px;
        font-weight: 700;
    }

    .infografis-tanda::before {
        content: '';
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .infografis-kelompok ul {
        margin: 10px 0 0;
        padding: 0;
        list-style: none;
    }

    .infografis-pekerjaan {
        padding: 14px 0;
        border-top: 1px solid var(--border, #cfd8e4);
    }

    .infografis-pekerjaan .baris {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(120px, 260px) 150px;
        gap: 6px 20px;
        align-items: center;
        color: var(--navy, #102037);
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .infografis-pekerjaan .baris > span:last-child {
        color: var(--infografis-redup, var(--text-muted, #4a5769));
        font-size: 14px;
        font-weight: 400;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .infografis-jalur {
        height: 8px;
        overflow: hidden;
        border-radius: 999px;
        background: var(--jalur-bg, #e0e7f0);
    }

    .infografis-jalur i {
        height: 100%;
        display: block;
        border-radius: inherit;
        background: var(--aksen, #35588a);
    }

    .infografis-jalur .tuntas {
        background: var(--hijau, #25663e);
    }

    .infografis-pekerjaan .rinci {
        display: flex;
        flex-wrap: wrap;
        gap: 4px 18px;
        margin-top: 8px;
        color: var(--infografis-redup, var(--text-muted, #4a5769));
        font-size: 14px;
    }

    .infografis-pekerjaan .rinci i {
        margin-right: 4px;
    }

    .infografis-pekerjaan .rinci .beres i {
        color: var(--hijau, #25663e);
    }

    .infografis-kosong {
        margin: 0;
        color: var(--infografis-redup, var(--text-muted, #4a5769));
        font-size: 14px;
    }

    .infografis-judul {
        margin: 0;
        color: var(--navy, #102037);
        font-size: 16px;
        font-weight: 700;
    }

    .infografis-nilai .bintang-hasil {
        display: flex;
        align-items: center;
        gap: 4px;
        margin: 10px 0 0;
        color: var(--navy, #102037);
        font-size: 15px;
        font-weight: 700;
    }

    .infografis-nilai .bintang-hasil i {
        color: var(--kuning, #7d5510);
        font-size: 18px;
    }

    .infografis-nilai .bintang-hasil span {
        margin-left: 6px;
    }

    .infografis-nilai p {
        margin: 8px 0 0;
        color: var(--infografis-redup, var(--text-muted, #4a5769));
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    @media (max-width: 1099.98px) {
        .infografis-atas {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 575.98px) {
        .infografis-atas,
        .infografis-bawah {
            padding: 20px;
        }

        .infografis-utama {
            align-items: flex-start;
            flex-direction: column;
            gap: 18px;
        }

        .infografis-pekerjaan .baris {
            grid-template-columns: minmax(0, 1fr);
        }

        .infografis-pekerjaan .baris > span:last-child {
            text-align: left;
        }
    }
</style>
@endonce

<article class="infografis-card" id="proyek-{{ $proposal->id_proposal }}">
    {{-- PROGRES DAN PENDANAAN --}}
    <div class="infografis-atas">
        <div class="infografis-utama">
            <div class="infografis-cincin">
                <svg viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="52" fill="none" style="stroke: var(--sorot-jalur, rgba(255, 255, 255, 0.24))" stroke-width="12"/>
                    @if ($persentase > 0)
                        <circle cx="60" cy="60" r="52" fill="none" style="stroke: var(--sorot-teks, #ffffff)" stroke-width="12" stroke-linecap="round"
                                stroke-dasharray="{{ $keliling }}" stroke-dashoffset="{{ $keliling * (1 - $persentase / 100) }}"/>
                    @endif
                </svg>
                <strong>{{ $persentase }}%</strong>
            </div>

            <div>
                <h2>{{ $proposal->judul }}</h2>
                <p>
                    @if ($totalPekerjaan > 0)
                        {{ $ringkasan['unit_selesai'] }} dari {{ $ringkasan['total_unit'] }} item checklist selesai.
                    @elseif ($canEditChecklist)
                        Belum ada checklist, jadi progresnya masih kosong.
                    @else
                        UMKM belum mengisi checklist pekerjaan.
                    @endif
                </p>
                @if ($canEditChecklist && $proposal->inovasi)
                    <a href="{{ route('umkm.inovasi.checklist', $proposal->inovasi->id_inovasi) }}">{{ $totalPekerjaan > 0 ? 'Perbarui checklist' : 'Buat checklist' }}</a>
                @endif
            </div>
        </div>

        <dl class="infografis-fakta">
            @if ($canEditChecklist)
                <div><dt>Investor</dt><dd>{{ $penawaranDisetujui->investor->nama_investor ?? '-' }}</dd></div>
            @else
                <div><dt>UMKM</dt><dd>{{ $proposal->umkm->nama_usaha ?? '-' }}</dd></div>
            @endif
            <div><dt>Dana disepakati</dt><dd>{{ $penawaranDisetujui ? $rupiah($penawaranDisetujui->jumlah_dana) : '-' }}</dd></div>
            <div><dt>Dana dibutuhkan</dt><dd>{{ $rupiah($proposal->dana_dibutuhkan) }}</dd></div>
            <div><dt>Pekerjaan tuntas</dt><dd>{{ $totalSelesai }} dari {{ $totalPekerjaan }}</dd></div>
        </dl>
    </div>

    {{-- PEKERJAAN MENURUT STATUS --}}
    @if ($totalPekerjaan > 0)
        <div class="infografis-bawah">
            <div class="infografis-bagian" aria-hidden="true">
                @foreach ([[$selesai, 'tuntas'], [$berlangsung, 'jalan'], [$belumDikerjakan, 'belum']] as [$isi, $jenis])
                    @if ($isi->isNotEmpty())
                        <i class="{{ $jenis }}" style="flex: {{ $isi->count() }}"></i>
                    @endif
                @endforeach
            </div>

            @foreach ($kelompok as [$nama, $isi, $jenis])
                @if ($isi->isNotEmpty())
                    <section class="infografis-kelompok">
                        <h3 class="infografis-tanda {{ $jenis }}">{{ $nama }} ({{ $isi->count() }})</h3>
                        <ul>
                            @foreach ($isi as $item)
                                @php $prog = $item->ringkasanProgres(); @endphp
                                <li class="infografis-pekerjaan">
                                    <div class="baris">
                                        <span>{{ $item->nama_pekerjaan }}</span>
                                        <span class="infografis-jalur" aria-hidden="true"><i class="{{ $jenis }}" style="width: {{ $prog['persentase'] }}%"></i></span>
                                        <span>{{ $prog['selesai'] }} dari {{ $prog['target'] }} ({{ $prog['persentase'] }}%)</span>
                                    </div>
                                    @if ($item->subPekerjaan->isNotEmpty())
                                        <div class="rinci">
                                            @foreach ($item->subPekerjaan as $sub)
                                                <span class="{{ $sub->is_selesai ? 'beres' : '' }}"><i class="bi bi-{{ $sub->is_selesai ? 'check-circle-fill' : 'circle' }}" role="img" aria-label="{{ $sub->is_selesai ? 'Selesai' : 'Belum' }}"></i> {{ $sub->nama_sub_pekerjaan }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endforeach
        </div>
    @endif

    {{-- PENILAIAN INVESTOR --}}
    @if ($proposal->ratingUmkm)
        <div class="infografis-bawah infografis-nilai">
            <h3 class="infografis-judul">Penilaian Investor</h3>
            <div class="bintang-hasil">
                @for ($bintang = 1; $bintang <= 5; $bintang++)
                    <i class="bi {{ $bintang <= $proposal->ratingUmkm->rating ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                @endfor
                <span>{{ $proposal->ratingUmkm->rating }} dari 5</span>
            </div>
            <p>{{ $proposal->ratingUmkm->ulasan ?: 'Investor tidak menulis ulasan.' }}</p>
            <p>Dinilai {{ $proposal->ratingUmkm->created_at?->locale('id')->translatedFormat('j M Y') }}</p>
        </div>
    @endif
</article>
