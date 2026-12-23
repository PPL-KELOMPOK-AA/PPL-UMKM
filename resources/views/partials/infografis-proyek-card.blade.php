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

    // Hitung stroke-dashoffset untuk SVG donut (radius 60 -> keliling ~ 376.99)
    $keliling = 376.99;
    $offset = $keliling - (($persentase / 100) * $keliling);

    $pctSelesai = $totalPekerjaan > 0 ? round(($selesai->count() / $totalPekerjaan) * 100, 1) : 0;
    $pctBerlangsung = $totalPekerjaan > 0 ? round(($berlangsung->count() / $totalPekerjaan) * 100, 1) : 0;
    $pctBelum = $totalPekerjaan > 0 ? max(0, 100 - $pctSelesai - $pctBerlangsung) : 0;

    $penawaranDisetujui = $proposal->penawaranDisetujui;
@endphp

@once
<style>
    .infografis-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(16, 32, 55, 0.03);
        overflow: hidden;
        margin-bottom: 28px;
    }

    .infografis-header {
        background: linear-gradient(135deg, #102037 0%, #243f65 100%);
        color: #ffffff;
        padding: 26px 28px;
    }

    .infografis-kpi {
        background: #f8fafd;
        border: 1px solid #e6edf6;
        border-radius: 12px;
        padding: 16px 14px;
        text-align: center;
        height: 100%;
    }

    .infografis-kpi-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1.1;
    }

    .infografis-kpi-label {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    .donut-wrap {
        position: relative;
        width: 156px;
        height: 156px;
        margin: 0 auto;
    }

    .donut-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .donut-percent {
        font-size: 28px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1;
    }

    .donut-caption {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .job-bar-row {
        padding: 14px 16px;
        border: 1px solid #edf1f6;
        border-radius: 12px;
        background: #fcfdff;
    }

    .sub-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 11.5px;
        border: 1px solid #e3e9f2;
        background: #ffffff;
        color: var(--text-dark);
    }

    .sub-chip.done {
        background: #e8f6ed;
        border-color: #bfe4cb;
        color: #25663e;
    }
</style>
@endonce

<div class="infografis-card">
    {{-- HEADER IDENTITAS PROYEK --}}
    <div class="infografis-header">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <span class="badge px-3 py-1" style="background: rgba(255,255,255,0.16); color: #eaf1fb; font-size: 11px;">
                        <i class="bi bi-patch-check-fill me-1"></i> Identitas Proyek Disetujui Pemerintah
                    </span>
                    @if (! $canEditChecklist)
                        <span class="badge px-2 py-1" style="background: rgba(154,230,180,0.2); color: #b9f5cf; font-size: 11px;">
                            <i class="bi bi-eye me-1"></i> Mode Pantau (Hanya Lihat)
                        </span>
                    @endif
                </div>
                <h2 class="h4 fw-bold mb-1 text-white">{{ $proposal->judul }}</h2>
                <p class="mb-0 small" style="color: #cbd9ec; max-width: 760px;">
                    {{ $proposal->deskripsi_inovasi }}
                </p>
            </div>

            @if ($canEditChecklist && $proposal->inovasi)
                <a href="{{ route('umkm.inovasi.checklist', $proposal->inovasi->id_inovasi) }}"
                   class="btn btn-light btn-sm fw-semibold px-3 py-2"
                   style="border-radius: 10px; color: var(--navy);">
                    <i class="bi bi-check2-square me-1"></i> Kelola Checklist Program
                </a>
            @endif
        </div>

        <div class="row g-3 mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.14);">
            <div class="col-6 col-md-3">
                <small class="d-block" style="color: #b7c8df; font-size: 11px;">Nama UMKM</small>
                <strong class="small">{{ $proposal->umkm->nama_usaha ?? '-' }}</strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="d-block" style="color: #b7c8df; font-size: 11px;">Investor Mitra</small>
                <strong class="small">{{ $penawaranDisetujui->investor->nama_investor ?? '-' }}</strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="d-block" style="color: #b7c8df; font-size: 11px;">Dana Dibutuhkan</small>
                <strong class="small">Rp{{number_format($proposal->dana_dibutuhkan, 0, ',', '.') }}</strong>
            </div>
            <div class="col-6 col-md-3">
                <small class="d-block" style="color: #b7c8df; font-size: 11px;">Dana Disepakati</small>
                <strong class="small" style="color: #9ae6b4;">
                    Rp{{number_format($penawaranDisetujui->jumlah_dana ?? $proposal->dana_dibutuhkan, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    <div class="p-4">
        {{-- VISUALISASI INFOGRAFIS UTAMA: DONUT PROGRES & KPI --}}
        <div class="row g-4 align-items-center mb-4">
            <div class="col-md-4 col-lg-3 text-center">
                <div class="donut-wrap">
                    <svg width="156" height="156" viewBox="0 0 156 156" style="transform: rotate(-90deg);">
                        <circle cx="78" cy="78" r="60" fill="none" stroke="#e9edf4" stroke-width="14" />
                        <circle cx="78" cy="78" r="60" fill="none"
                                stroke="{{ $persentase === 100 ? '#2b7a4b' : '#102037' }}"
                                stroke-width="14"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $keliling }}"
                                stroke-dashoffset="{{ $offset }}" />
                    </svg>
                    <div class="donut-center">
                        <span class="donut-percent">{{ $persentase }}%</span>
                        <span class="donut-caption">Progres Proyek</span>
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-lg-9">
                <h3 class="h6 fw-bold mb-3" style="color: var(--navy);">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>Target dan Pencapaian Proyek
                </h3>

                <div class="row g-3 mb-3">
                    <div class="col-6 col-sm-3">
                        <div class="infografis-kpi">
                            <div class="infografis-kpi-value">{{ $totalPekerjaan }}</div>
                            <div class="infografis-kpi-label">Total Target Pekerjaan</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="infografis-kpi">
                            <div class="infografis-kpi-value text-success">{{ $totalSelesai }}</div>
                            <div class="infografis-kpi-label">Pekerjaan Tercapai</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="infografis-kpi">
                            <div class="infografis-kpi-value text-primary">{{ $ringkasan['total_unit'] }}</div>
                            <div class="infografis-kpi-label">Total Item Checklist</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="infografis-kpi">
                            <div class="infografis-kpi-value" style="color: #2b7a4b;">{{ $ringkasan['unit_selesai'] }}</div>
                            <div class="infografis-kpi-label">Checklist Selesai</div>
                        </div>
                    </div>
                </div>

                {{-- BAR DISTRIBUSI STATUS PEKERJAAN --}}
                <div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Distribusi Status Pekerjaan</span>
                        <span class="fw-semibold" style="color: var(--navy);">
                            {{ $selesai->count() }} Selesai &bull; {{ $berlangsung->count() }} Berlangsung &bull; {{ $belumDikerjakan->count() }} Belum
                        </span>
                    </div>
                    <div class="progress" style="height: 14px; border-radius: 99px; background: #edf1f6;">
                        @if ($totalPekerjaan > 0)
                            <div class="progress-bar bg-success" style="width: {{ $pctSelesai }}%;" title="Selesai"></div>
                            <div class="progress-bar bg-primary" style="width: {{ $pctBerlangsung }}%;" title="Berlangsung"></div>
                            <div class="progress-bar bg-secondary opacity-50" style="width: {{ $pctBelum }}%;" title="Belum Dikerjakan"></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- RINCIAN GRAFIK PER PEKERJAAN & SUB-PEKERJAAN --}}
        <div class="mb-4">
            <h3 class="h6 fw-bold mb-3" style="color: var(--navy);">
                <i class="bi bi-bar-chart-steps me-2 text-primary"></i>Progres Detail Pekerjaan &amp; Sub Pekerjaan
            </h3>

            @if ($pekerjaan->isNotEmpty())
                <div class="d-flex flex-column gap-3">
                    @foreach ($pekerjaan as $item)
                        @php
                            $prog = $item->ringkasanProgres();
                        @endphp
                        <div class="job-bar-row">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <div>
                                    <strong style="color: var(--navy);">{{ $item->nama_pekerjaan }}</strong>
                                    <span class="badge bg-light text-dark border ms-2" style="font-size: 11px;">
                                        Jumlah Pekerjaan: {{ $item->jumlah_pekerjaan ?? $prog['target'] }}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small text-muted">
                                        {{ $prog['selesai'] }}/{{ $prog['target'] }} item selesai
                                    </span>
                                    <span class="badge {{ $item->status === 'selesai' ? 'bg-success' : ($item->status === 'berlangsung' ? 'bg-primary' : 'bg-secondary') }}">
                                        {{ $prog['persentase'] }}%
                                    </span>
                                </div>
                            </div>

                            <div class="progress mb-2" style="height: 9px; border-radius: 99px; background: #e6ecf5;">
                                <div class="progress-bar {{ $prog['persentase'] === 100 ? 'bg-success' : 'bg-primary' }}"
                                     style="width: {{ $prog['persentase'] }}%;"></div>
                            </div>

                            @if ($item->subPekerjaan->isNotEmpty())
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($item->subPekerjaan as $sub)
                                        <span class="sub-chip {{ $sub->is_selesai ? 'done' : '' }}">
                                            <i class="bi {{ $sub->is_selesai ? 'bi-check-circle-fill text-success' : 'bi-circle text-secondary' }}"></i>
                                            {{ $sub->nama_sub_pekerjaan }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-light border text-center py-4 mb-0">
                    <p class="text-muted small mb-0">
                        @if ($canEditChecklist)
                            Belum ada checklist pekerjaan yang dibuat untuk proyek ini.
                        @else
                            UMKM belum menambahkan rincian checklist pekerjaan untuk proyek ini.
                        @endif
                    </p>
                    @if ($canEditChecklist && $proposal->inovasi)
                        <a href="{{ route('umkm.inovasi.checklist', $proposal->inovasi->id_inovasi) }}" class="btn btn-sm btn-primary mt-2">
                            <i class="bi bi-plus-circle me-1"></i> Buat Checklist Program Sekarang
                        </a>
                    @endif
                </div>
            @endif
        </div>

        {{-- RINGKASAN 3 KELOMPOK STATUS --}}
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="border rounded-3 p-3 h-100" style="background: #f6fcf8; border-color: #d2eedb !important;">
                    <h4 class="h6 fw-bold text-success mb-3">
                        Pekerjaan Selesai ({{ $selesai->count() }})
                    </h4>
                    @forelse ($selesai as $item)
                        <div class="border-bottom py-2 small">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>{{ $item->nama_pekerjaan }}</strong>
                            <span class="text-muted">({{ $item->jumlah_pekerjaan ?? 1 }})</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada pekerjaan yang selesai.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4">
                <div class="border rounded-3 p-3 h-100" style="background: #f5f9ff; border-color: #d4e3f7 !important;">
                    <h4 class="h6 fw-bold text-primary mb-3">
                        Pekerjaan Sedang Berlangsung ({{ $berlangsung->count() }})
                    </h4>
                    @forelse ($berlangsung as $item)
                        <div class="border-bottom py-2 small">
                            <i class="bi bi-arrow-repeat text-primary me-2"></i>
                            <strong>{{ $item->nama_pekerjaan }}</strong>
                            <span class="text-muted">({{ $item->jumlah_pekerjaan ?? 1 }})</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada pekerjaan yang berlangsung.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4">
                <div class="border rounded-3 p-3 h-100" style="background: #f8f9fb; border-color: #e4e8ee !important;">
                    <h4 class="h6 fw-bold text-secondary mb-3">
                        Pekerjaan Belum Dikerjakan ({{ $belumDikerjakan->count() }})
                    </h4>
                    @forelse ($belumDikerjakan as $item)
                        <div class="border-bottom py-2 small">
                            <i class="bi bi-circle text-secondary me-2"></i>
                            <strong>{{ $item->nama_pekerjaan }}</strong>
                            <span class="text-muted">({{ $item->jumlah_pekerjaan ?? 1 }})</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Tidak ada pekerjaan yang belum dikerjakan.</p>
                    @endforelse
                    
                </div>
            </div>
        </div>
                {{-- HASIL RATING INVESTOR (JIKA SUDAH DINILAI) --}}
        @if ($proposal->ratingUmkm)
            <div class="mt-4 p-3 rounded-3" style="background: #fffbeb; border: 1px solid #fde68a;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-award-fill text-warning fs-5"></i>
                        <strong style="color: var(--navy); font-size: 14px;">Penilaian Investor untuk UMKM</strong>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        @for ($bintang = 1; $bintang <= 5; $bintang++)
                            <i class="bi {{ $bintang <= $proposal->ratingUmkm->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                        @endfor
                        <span class="fw-bold ms-1 small" style="color: var(--navy);">
                            {{ $proposal->ratingUmkm->rating }}/5
                        </span>
                    </div>
                </div>

                @if ($proposal->ratingUmkm->ulasan)
                    <p class="mb-1 small text-dark fst-italic">
                        "{{ $proposal->ratingUmkm->ulasan }}"
                    </p>
                @else
                    <p class="mb-1 small text-muted fst-italic">
                        Tidak ada deskripsi tambahan.
                    </p>
                @endif

                <small class="text-muted" style="font-size: 11px;">
                    Dinilai pada {{ $proposal->ratingUmkm->created_at?->format('d M Y, H:i') }}
                </small>
            </div>
        @endif
    </div>
</div>
