@extends('layouts.investor')

@section('title', 'Menilai dan Membandingkan UMKM')
@section('navbar-title', 'Menilai dan Membandingkan UMKM')

@section('content')

<div class="page-heading">
    <h1>Menilai dan Membandingkan UMKM</h1>
    <p>
        Pilih dua UMKM yang ingin kamu nilai dan bandingkan berdasarkan
        portofolio inovasi yang dimiliki.
    </p>
</div>

<div class="dashboard-card p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-semibold mb-1" style="color: #102037;">
                Daftar UMKM
            </h5>
            <p class="text-muted small mb-0">
                {{ $umkms->count() }} UMKM terverifikasi
            </p>
        </div>
    </div>

    @if ($errors->has('umkm_ids'))
        <div class="alert alert-danger">
            {{ $errors->first('umkm_ids') }}
        </div>
    @endif

    @if ($umkms->count() >= 2)

        <form action="{{ route('investor.umkm.compare') }}"
              method="POST"
              id="compareForm">

            @csrf

            @foreach ($umkms as $umkm)

                <label class="border rounded-3 p-3 mb-3 d-flex align-items-center gap-3"
                       style="cursor: pointer;">

                    <input
                        type="checkbox"
                        class="form-check-input umkm-checkbox"
                        name="umkm_ids[]"
                        value="{{ $umkm->id_UMKM }}"
                        style="width: 19px; height: 19px; flex-shrink: 0;"
                    >

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px; background: #eaf1fb; color: #102037; flex-shrink: 0;">
                        <i class="bi bi-building fs-4"></i>
                    </div>

                    <div class="flex-grow-1">
                        <h6 class="fw-semibold mb-1" style="color: #102037;">
                            {{ $umkm->nama_usaha }}
                        </h6>

                        <p class="text-muted small mb-1">
                            {{ $umkm->bidang_usaha ?: 'Bidang usaha belum diisi' }}
                        </p>

                        <p class="text-muted small mb-0">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $umkm->alamat ?: 'Alamat belum diisi' }}
                        </p>
                    </div>

                    <span class="badge rounded-pill bg-success-subtle text-success">
                        Terverifikasi
                    </span>

                </label>

            @endforeach

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4">

                <p class="text-muted small mb-0" id="selectionInfo">
                    0 dari 2 UMKM dipilih
                </p>

                <button type="submit"
                        id="compareButton"
                        class="btn btn-dashboard"
                        disabled>
                    <i class="bi bi-bar-chart-line me-2"></i>
                    Bandingkan UMKM
                </button>

            </div>

        </form>

    @else

        <div class="empty-state">
            <i class="bi bi-building"></i>
            <h3>Belum Cukup UMKM</h3>
            <p>
                Minimal harus tersedia dua UMKM terverifikasi
                untuk melakukan perbandingan.
            </p>
        </div>

    @endif

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.umkm-checkbox');
    const compareButton = document.getElementById('compareButton');
    const selectionInfo = document.getElementById('selectionInfo');

    function updateSelection() {

        const selected = document.querySelectorAll('.umkm-checkbox:checked');
        const totalSelected = selected.length;

        selectionInfo.textContent = totalSelected + ' dari 2 UMKM dipilih';

        compareButton.disabled = totalSelected !== 2;

        checkboxes.forEach(function (checkbox) {
            checkbox.disabled = totalSelected === 2 && !checkbox.checked;
        });
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelection);
    });

    updateSelection();

});
</script>
@endpush