@extends('layouts.investor')

@section('title', 'Bandingkan UMKM')

@push('styles')
<style>
    .pilih-umkm {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
        gap: 14px;
        margin-top: 18px;
    }

    .pilih-umkm label {
        display: flex;
        gap: 14px;
        padding: 18px;
        border: 1px solid var(--kontrol);
        border-radius: 20px;
        color: var(--text-muted);
        font-size: 14px;
        cursor: pointer;
    }

    .pilih-umkm label:hover {
        background: var(--lembut);
    }

    .pilih-umkm label:has(input:checked) {
        border-color: var(--aksen);
        background: var(--blue-soft);
        box-shadow: inset 0 0 0 1px var(--aksen);
    }

    .pilih-umkm label:has(input:disabled) {
        border-color: var(--border);
        cursor: not-allowed;
    }

    .pilih-umkm .form-check-input {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        margin: 0;
    }

    .pilih-umkm span {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .pilih-umkm strong,
    .pilih-umkm small {
        display: block;
    }

    .pilih-umkm strong {
        margin-bottom: 4px;
        color: var(--navy);
        font-size: 15px;
        font-weight: 600;
    }

    .pilih-umkm small {
        margin-top: 2px;
        font-size: 13px;
    }

    .bar-banding {
        position: sticky;
        bottom: 16px;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px 20px;
        margin-top: 24px;
        padding: 14px 16px 14px 24px;
        border: 1px solid var(--garis-biru);
        border-radius: 26px;
        background: var(--white);
        color: var(--navy);
        font-weight: 600;
    }

    .bar-banding p {
        margin: 0;
    }

    .btn-dashboard:disabled {
        border-color: var(--border);
        background: var(--isian);
        color: var(--text-muted);
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Bandingkan UMKM</h1>
    <p>Pilih dua usaha untuk melihat portofolionya berdampingan.</p>
</div>

@if ($errors->has('umkm_ids'))
    <div class="alert alert-danger" role="alert">{{ $errors->first('umkm_ids') }}</div>
@endif

@if ($umkms->count() < 2)
    <div class="kartu kosong">
        <i class="bi bi-layout-split" aria-hidden="true"></i>
        <h2>Belum cukup UMKM</h2>
        <p>Perbandingan butuh minimal dua UMKM yang sudah terverifikasi.</p>
    </div>
@else
    <form action="{{ route('investor.umkm.compare') }}" method="POST" id="compareForm">
        @csrf

        <fieldset class="kartu">
            <legend class="visually-hidden">Pilih dua UMKM</legend>
            <h2>{{ $umkms->count() }} UMKM terverifikasi</h2>

            <div class="pilih-umkm">
                @foreach ($umkms as $umkm)
                    <label>
                        <input type="checkbox" class="form-check-input umkm-checkbox" name="umkm_ids[]" value="{{ $umkm->id_UMKM }}" data-nama="{{ $umkm->nama_usaha }}">
                        <span>
                            <strong>{{ $umkm->nama_usaha }}</strong>
                            Bidang {{ $umkm->bidang_usaha ?: 'belum diisi' }}
                            <small>Alamat: {{ $umkm->alamat ?: 'belum diisi' }}</small>
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="bar-banding">
            <p id="selectionInfo" role="status">Belum ada yang dipilih</p>
            <button type="submit" id="compareButton" class="btn-dashboard" disabled>Bandingkan</button>
        </div>
    </form>
@endif

@endsection

@push('scripts')
<script>
    const pilihanUmkm = Array.from(document.querySelectorAll('.umkm-checkbox'));

    function perbaruiPilihan() {
        const dipilih = pilihanUmkm.filter((kotak) => kotak.checked);
        const nama = dipilih.map((kotak) => kotak.dataset.nama);

        document.getElementById('selectionInfo').textContent = ['Belum ada yang dipilih', nama[0] + ', pilih satu lagi', nama.join(' dan ')][dipilih.length];
        document.getElementById('compareButton').disabled = dipilih.length !== 2;
        pilihanUmkm.forEach((kotak) => { kotak.disabled = dipilih.length === 2 && !kotak.checked; });
    }

    if (pilihanUmkm.length > 0) {
        pilihanUmkm.forEach((kotak) => kotak.addEventListener('change', perbaruiPilihan));
        window.addEventListener('pageshow', perbaruiPilihan);
    }
</script>
@endpush
