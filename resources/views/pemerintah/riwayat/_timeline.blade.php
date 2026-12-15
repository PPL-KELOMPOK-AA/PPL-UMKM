{{-- Linimasa aktivitas satu kolaborasi (SCRUM-19). Variabel: $riwayat (collection, terlama -> terbaru) --}}
<div class="dashboard-card p-4 mt-4">
    <h5 class="fw-bold mb-1" style="color: var(--navy);">
        <i class="bi bi-clock-history me-2"></i>Riwayat Aktivitas Kolaborasi
    </h5>
    <p class="text-muted mb-4" style="font-size: 12px;">Urutan aktivitas dari penawaran diajukan hingga keputusan pemerintah.</p>

    @forelse($riwayat as $r)
        <div class="d-flex gap-3 {{ $loop->last ? '' : 'pb-3 mb-3 border-bottom' }}">
            <div class="flex-shrink-0 text-center" style="width: 36px;">
                <span class="status-badge {{ $r->jenis_badge }}" style="padding: 8px 10px;">
                    <i class="bi {{ $r->jenis_icon }}"></i>
                </span>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <strong style="font-size: 13px;">{{ $r->jenis_label }}</strong>
                    <span class="text-muted" style="font-size: 12px;">
                        {{ $r->created_at ? $r->created_at->translatedFormat('d M Y, H:i') : '-' }}
                        @if($r->perkiraan)<em>(perkiraan)</em>@endif
                    </span>
                </div>
                <div class="text-muted" style="font-size: 12px;">
                    oleh {{ $r->aktor_nama ?? 'Sistem' }} <span class="text-uppercase">({{ $r->aktor_peran }})</span>
                </div>
                @if($r->keterangan)
                    <div style="font-size: 13px; margin-top: 4px;">{{ $r->keterangan }}</div>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted mb-0" style="font-size: 13px;">Belum ada aktivitas tercatat untuk kolaborasi ini.</p>
    @endforelse
</div>
