{{-- Linimasa aktivitas satu kolaborasi (SCRUM-19). Variabel: $riwayat (collection, terlama -> terbaru) --}}
@once
    @push('styles')
    <style>
        .linimasa {
            margin: 20px 0 0;
            padding: 0;
            list-style: none;
        }

        .linimasa li {
            position: relative;
            display: grid;
            grid-template-columns: 40px minmax(0, 1fr);
            gap: 16px;
            padding-bottom: 22px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .linimasa li:last-child {
            padding-bottom: 0;
        }

        .linimasa li:not(:last-child)::before {
            content: '';
            width: 1px;
            position: absolute;
            top: 44px;
            bottom: 4px;
            left: 20px;
            background: var(--border);
        }

        .linimasa li > i {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--blue-soft);
            color: var(--aksen);
            font-size: 17px;
        }

        .linimasa strong {
            display: block;
            color: var(--navy);
            font-size: 15px;
            font-weight: 600;
        }

        .linimasa p {
            max-width: 43.9em;
            margin: 4px 0 0;
            color: var(--text-dark);
            overflow-wrap: anywhere;
        }
    </style>
    @endpush
@endonce

<section class="kartu" aria-labelledby="judulLinimasa">
    <h2 id="judulLinimasa">Riwayat Aktivitas Kolaborasi</h2>

    @if ($riwayat->isEmpty())
        <p class="daftar-kosong">Belum ada aktivitas tercatat untuk kolaborasi ini.</p>
    @else
        <ol class="linimasa">
            @foreach ($riwayat as $r)
                <li>
                    <i class="bi {{ $r->jenis_icon }}" aria-hidden="true"></i>
                    <div>
                        <strong>{{ $r->jenis_label }}</strong>
                        {{ $r->created_at?->locale('id')->translatedFormat('j M Y, H.i') ?? 'Waktu tidak tercatat' }}{{ $r->perkiraan ? ' (perkiraan)' : '' }}, oleh {{ $r->aktor_nama ?? 'Sistem' }}{{ $r->aktor_nama && $r->aktor_peran ? ' (' . ($r->aktor_peran === 'umkm' ? 'UMKM' : $r->aktor_peran) . ')' : '' }}
                        @if ($r->keterangan)
                            <p>{{ $r->keterangan }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</section>
