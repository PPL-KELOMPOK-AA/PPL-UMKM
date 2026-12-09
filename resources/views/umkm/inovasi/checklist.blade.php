@extends('layouts.umkm')

@section('title', 'Checklist Program Proyek')
@section('navbar-title', 'Checklist Program Proyek')

@section('content')

<style>
    .checklist-hero {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .checklist-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .sub-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px;
        border: 1px solid #eef2f6;
        border-radius: 10px;
        background: #fafbfd;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .sub-item-row.done {
        background: #f0f9f3;
        border-color: #cbead6;
    }

    .sub-item-label {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        margin: 0;
        cursor: pointer;
        font-size: 13px;
        color: var(--text-dark);
    }

    .sub-item-row.done .sub-item-text {
        text-decoration: line-through;
        color: #5a7a65;
    }

    .check-box-lg {
        width: 19px;
        height: 19px;
        cursor: pointer;
        accent-color: #2b7a4b;
        flex-shrink: 0;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-pill.selesai {
        background: #e8f6ed;
        color: #25663e;
    }

    .status-pill.berlangsung {
        background: #eaf1fb;
        color: #1e4278;
    }

    .status-pill.belum {
        background: #f1f3f5;
        color: #5c6776;
    }
</style>

{{-- NAVIGASI ATAS --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <a href="{{ route('umkm.inovasi.index') }}" class="btn-dashboard btn-dashboard-outline">
        <i class="bi bi-arrow-left"></i> Kembali ke Inovasi Saya
    </a>

    <a href="{{ route('umkm.infografis.index') }}" class="btn-dashboard">
        <i class="bi bi-bar-chart-line"></i> Lihat Infografis Proyek
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <strong class="d-block mb-1">Periksa kembali inputan checklist:</strong>
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- IDENTITAS PROYEK & PROGRES OTOMATIS --}}
<div class="checklist-hero">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                <span class="badge" style="background: var(--blue-soft); color: var(--navy);">
                    {{ $inovasi->kategori }}
                </span>
                <span class="badge {{ $inovasi->status === 'Selesai' ? 'bg-success' : 'bg-primary' }}" id="inovasiStatusBadge">
                    Status Proyek: {{ $inovasi->status }}
                </span>
            </div>

            <h1 class="h4 fw-bold mb-2" style="color: var(--navy);">{{ $proposal->judul }}</h1>
            <p class="text-muted small mb-3">{{ $proposal->deskripsi_inovasi }}</p>

            <div class="d-flex flex-wrap gap-4 small">
                <div>
                    <span class="text-muted d-block">Usaha Pelaksana</span>
                    <strong class="text-dark">{{ $proposal->umkm->nama_usaha ?? '-' }}</strong>
                </div>
                <div>
                    <span class="text-muted d-block">Investor Mitra</span>
                    <strong class="text-dark">{{ $proposal->penawaranDisetujui->investor->nama_investor ?? '-' }}</strong>
                </div>
                <div>
                    <span class="text-muted d-block">Pendanaan Disetujui</span>
                    <strong class="text-success">
                        Rp {{ number_format($proposal->penawaranDisetujui->jumlah_dana ?? $proposal->dana_dibutuhkan, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-3 rounded-3" style="background: #f7f9fc; border: 1px solid #e6edf6;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold small" style="color: var(--navy);">Progres Keseluruhan Proyek</span>
                    <strong class="fs-5" style="color: var(--navy);" id="overallPercentText">{{ $ringkasan['persentase'] }}%</strong>
                </div>

                <div class="progress mb-3" style="height: 12px; border-radius: 99px; background: #e3eaf4;">
                    <div class="progress-bar {{ $ringkasan['persentase'] === 100 ? 'bg-success' : '' }}"
                         id="overallProgressBar"
                         role="progressbar"
                         style="width: {{ $ringkasan['persentase'] }}%; {{ $ringkasan['persentase'] < 100 ? 'background: var(--navy);' : '' }}"
                         aria-valuenow="{{ $ringkasan['persentase'] }}"
                         aria-valuemin="0"
                         aria-valuemax="100"></div>
                </div>

                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="bg-white rounded-2 p-2 border">
                            <div class="fw-bold" style="color: var(--navy);" id="statTotalPekerjaan">{{ $ringkasan['total_pekerjaan'] }}</div>
                            <small class="text-muted" style="font-size: 10.5px;">Pekerjaan</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-white rounded-2 p-2 border">
                            <div class="fw-bold text-success" id="statPekerjaanSelesai">{{ $ringkasan['pekerjaan_selesai'] }}</div>
                            <small class="text-muted" style="font-size: 10.5px;">Pekerjaan Tuntas</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-white rounded-2 p-2 border">
                            <div class="fw-bold text-primary" id="statSubSelesai">
                                {{ $ringkasan['unit_selesai'] }}/{{ $ringkasan['total_unit'] }}
                            </div>
                            <small class="text-muted" style="font-size: 10.5px;">Item Checklist</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- KOLOM KIRI: FORM BUAT CHECKLIST PROGRAM --}}
    <div class="col-lg-5">
        <div class="checklist-card">
            <h2 class="h6 fw-bold mb-1" style="color: var(--navy);">
                <i class="bi bi-plus-square-dotted text-primary me-2"></i>Buat Program &amp; Checklist Pekerjaan
            </h2>
            <p class="text-muted small mb-3 pb-2 border-bottom">
                Tambahkan pekerjaan, tentukan jumlah pekerjaan, dan daftarkan sub pekerjaan untuk langsung dijalankan.
            </p>

            <form action="{{ route('umkm.inovasi.checklist.pekerjaan.store', $inovasi->id_inovasi) }}" method="POST" id="formTambahPekerjaan">
                @csrf

                <div class="mb-3">
                    <label for="nama_pekerjaan" class="form-label fw-semibold small">
                        Nama Pekerjaan <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="nama_pekerjaan"
                        id="nama_pekerjaan"
                        class="form-control"
                        value="{{ old('nama_pekerjaan') }}"
                        placeholder="Contoh: Pengadaan Bahan Baku &amp; Mesin"
                        required>
                </div>

                <div class="mb-3">
                    <label for="jumlah_pekerjaan" class="form-label fw-semibold small">
                        Jumlah Pekerjaan (Sub Pekerjaan) <span class="text-danger">*</span>
                    </label>
                    <input
                        type="number"
                        name="jumlah_pekerjaan"
                        id="jumlah_pekerjaan"
                        class="form-control"
                        value="{{ old('jumlah_pekerjaan', 2) }}"
                        min="1"
                        max="50"
                        required>
                    <div class="form-text small">
                        Kolom sub pekerjaan di bawah otomatis menyesuaikan jumlah pekerjaan yang diisi.
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold small mb-0">
                            Daftar Sub Pekerjaan
                        </label>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddSubRow" style="font-size: 11px;">
                            <i class="bi bi-plus-lg"></i> Tambah Baris
                        </button>
                    </div>

                    <div id="subPekerjaanContainer" class="d-flex flex-column gap-2">
                        @php
                            $oldSubs = old('sub_pekerjaan', ['', '']);
                            if (!is_array($oldSubs) || count($oldSubs) === 0) {
                                $oldSubs = ['', ''];
                            }
                        @endphp
                        @foreach($oldSubs as $idx => $val)
                            <div class="input-group input-group-sm sub-input-group">
                                <span class="input-group-text bg-light fw-semibold text-muted sub-number">{{ $idx + 1 }}</span>
                                <input
                                    type="text"
                                    name="sub_pekerjaan[]"
                                    class="form-control"
                                    value="{{ $val }}"
                                    placeholder="Nama sub pekerjaan #{{ $idx + 1 }}"
                                    required>
                                <button type="button" class="btn btn-outline-danger btn-remove-sub-row" title="Hapus baris">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn-dashboard w-100 mt-2">
                    <i class="bi bi-check2-circle"></i> Simpan ke Checklist Program
                </button>
            </form>
        </div>
    </div>

    {{-- KOLOM KANAN: DAFTAR CHECKLIST INTERAKTIF --}}
    <div class="col-lg-7">
        <div class="checklist-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                <div>
                    <h2 class="h6 fw-bold mb-1" style="color: var(--navy);">
                        <i class="bi bi-list-check text-success me-2"></i>Daftar Checklist Pelaksanaan Proyek
                    </h2>
                    <p class="text-muted small mb-0">
                        Centang pekerjaan atau sub pekerjaan yang telah selesai. Infografis proyek otomatis tergenerate.
                    </p>
                </div>
            </div>

            @forelse ($pekerjaans as $pekerjaan)
                @php
                    $prog = $pekerjaan->ringkasanProgres();
                    $statusClass = $pekerjaan->status === 'selesai'
                        ? 'selesai'
                        : ($pekerjaan->status === 'berlangsung' ? 'berlangsung' : 'belum');
                    $statusText = $pekerjaan->status === 'selesai'
                        ? 'Selesai'
                        : ($pekerjaan->status === 'berlangsung' ? 'Sedang Berlangsung' : 'Belum Dikerjakan');
                @endphp

                <div class="border rounded-3 p-3 mb-3 pekerjaan-card"
                     id="pekerjaan-card-{{ $pekerjaan->id_pekerjaan }}"
                     style="border-color: #e4eaf2 !important;">
                    {{-- Header Pekerjaan --}}
                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <input
                                type="checkbox"
                                class="check-box-lg master-pekerjaan-checkbox"
                                data-url="{{ route('umkm.inovasi.checklist.pekerjaan.toggle', [$inovasi->id_inovasi, $pekerjaan->id_pekerjaan]) }}"
                                data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}"
                                {{ $pekerjaan->status === 'selesai' ? 'checked' : '' }}
                                title="Tandai seluruh pekerjaan selesai">

                            <div>
                                <h3 class="h6 fw-bold mb-0" style="color: var(--navy);">
                                    {{ $pekerjaan->nama_pekerjaan }}
                                </h3>
                                <small class="text-muted">
                                    Jumlah Pekerjaan: <strong>{{ $pekerjaan->jumlah_pekerjaan ?? $prog['target'] }}</strong>
                                    &bull;
                                    <span class="pekerjaan-counter" data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}">
                                        {{ $prog['selesai'] }}/{{ $prog['target'] }} selesai ({{ $prog['persentase'] }}%)
                                    </span>
                                </small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <span class="status-pill {{ $statusClass }} pekerjaan-status-pill"
                                  data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}">
                                {{ $statusText }}
                            </span>

                            <form action="{{ route('umkm.inovasi.checklist.pekerjaan.destroy', [$inovasi->id_inovasi, $pekerjaan->id_pekerjaan]) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus pekerjaan ini beserta seluruh sub pekerjaannya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Hapus pekerjaan">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Progress Bar Per Pekerjaan --}}
                    <div class="progress mb-3" style="height: 6px; border-radius: 99px; background: #edf2f7;">
                        <div class="progress-bar pekerjaan-progress-bar {{ $prog['persentase'] === 100 ? 'bg-success' : 'bg-primary' }}"
                             data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}"
                             style="width: {{ $prog['persentase'] }}%;"></div>
                    </div>

                    {{-- Daftar Sub Pekerjaan --}}
                    <div class="d-flex flex-column gap-2 mb-3">
                        @forelse ($pekerjaan->subPekerjaan as $sub)
                            <div class="sub-item-row {{ $sub->is_selesai ? 'done' : '' }}"
                                 id="sub-row-{{ $sub->id_sub_pekerjaan }}">
                                <label class="sub-item-label">
                                    <input
                                        type="checkbox"
                                        class="check-box-lg sub-pekerjaan-checkbox"
                                        data-url="{{ route('umkm.inovasi.checklist.sub.toggle', [$inovasi->id_inovasi, $sub->id_sub_pekerjaan]) }}"
                                        data-sub-id="{{ $sub->id_sub_pekerjaan }}"
                                        data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}"
                                        {{ $sub->is_selesai ? 'checked' : '' }}>
                                    <span class="sub-item-text">{{ $sub->nama_sub_pekerjaan }}</span>
                                </label>

                                <form action="{{ route('umkm.inovasi.checklist.sub.destroy', [$inovasi->id_inovasi, $sub->id_sub_pekerjaan]) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-danger p-0 border-0" title="Hapus sub pekerjaan">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-muted small fst-italic px-2">
                                Tidak ada sub pekerjaan rinci. Centang kotak pekerjaan utama di atas saat pekerjaan selesai.
                            </div>
                        @endforelse
                    </div>

                    {{-- Tambah Sub Pekerjaan Cepat --}}
                    <form action="{{ route('umkm.inovasi.checklist.sub.store', [$inovasi->id_inovasi, $pekerjaan->id_pekerjaan]) }}"
                          method="POST"
                          class="d-flex gap-2">
                        @csrf
                        <input
                            type="text"
                            name="nama_sub_pekerjaan"
                            class="form-control form-control-sm"
                            placeholder="+ Tambah sub pekerjaan baru..."
                            required>
                        <button type="submit" class="btn btn-sm btn-outline-primary flex-shrink-0">
                            Tambah
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-clipboard2-check text-secondary" style="font-size: 42px;"></i>
                    <h6 class="mt-3 fw-semibold" style="color: var(--navy);">Belum Ada Checklist Program</h6>
                    <p class="text-muted small mb-0">
                        Mulai buat nama pekerjaan, jumlah pekerjaan, dan sub pekerjaan di formulir sebelah kiri untuk menggerakkan proyekmu.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';
    const jumlahInput = document.getElementById('jumlah_pekerjaan');
    const subContainer = document.getElementById('subPekerjaanContainer');
    const btnAddSubRow = document.getElementById('btnAddSubRow');

    function renumberRows() {
        const rows = subContainer.querySelectorAll('.sub-input-group');
        rows.forEach((row, idx) => {
            row.querySelector('.sub-number').textContent = idx + 1;
            const input = row.querySelector('input');
            input.placeholder = `Nama sub pekerjaan #${idx + 1}`;
        });
    }

    function createSubRow(value = '') {
        const div = document.createElement('div');
        div.className = 'input-group input-group-sm sub-input-group';
        div.innerHTML = `
            <span class="input-group-text bg-light fw-semibold text-muted sub-number"></span>
            <input type="text" name="sub_pekerjaan[]" class="form-control" required>
            <button type="button" class="btn btn-outline-danger btn-remove-sub-row" title="Hapus baris">
                <i class="bi bi-x-lg"></i>
            </button>
        `;
        div.querySelector('input').value = value;
        return div;
    }

    function syncRowsToJumlah() {
        let target = parseInt(jumlahInput.value, 10);
        if (isNaN(target) || target < 1) target = 1;
        if (target > 50) target = 50;

        let current = subContainer.querySelectorAll('.sub-input-group').length;
        while (current < target) {
            subContainer.appendChild(createSubRow());
            current++;
        }
        while (current > target && current > 1) {
            const rows = subContainer.querySelectorAll('.sub-input-group');
            const last = rows[rows.length - 1];
            if (last.querySelector('input').value.trim() === '') {
                last.remove();
                current--;
            } else {
                break;
            }
        }
        renumberRows();
    }

    if (jumlahInput) {
        jumlahInput.addEventListener('change', syncRowsToJumlah);
        jumlahInput.addEventListener('input', syncRowsToJumlah);
    }

    if (btnAddSubRow) {
        btnAddSubRow.addEventListener('click', function () {
            subContainer.appendChild(createSubRow());
            jumlahInput.value = subContainer.querySelectorAll('.sub-input-group').length;
            renumberRows();
        });
    }

    if (subContainer) {
        subContainer.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.btn-remove-sub-row');
            if (!removeBtn) return;

            const rows = subContainer.querySelectorAll('.sub-input-group');
            if (rows.length <= 1) {
                rows[0].querySelector('input').value = '';
                return;
            }
            removeBtn.closest('.sub-input-group').remove();
            jumlahInput.value = subContainer.querySelectorAll('.sub-input-group').length;
            renumberRows();
        });
    }

    // Pembaruan UI otomatis setelah checkbox dicentang
    function applyProgressUpdate(data) {
        if (!data || !data.ok) return;

        // 1. Overall progress
        const r = data.ringkasan;
        const bar = document.getElementById('overallProgressBar');
        const pct = document.getElementById('overallPercentText');
        if (bar && pct && r) {
            pct.textContent = r.persentase + '%';
            bar.style.width = r.persentase + '%';
            bar.setAttribute('aria-valuenow', r.persentase);
            if (r.persentase === 100) {
                bar.classList.add('bg-success');
                bar.style.background = '';
            } else {
                bar.classList.remove('bg-success');
                bar.style.background = 'var(--navy)';
            }
            document.getElementById('statTotalPekerjaan').textContent = r.total_pekerjaan;
            document.getElementById('statPekerjaanSelesai').textContent = r.pekerjaan_selesai;
            document.getElementById('statSubSelesai').textContent = `${r.unit_selesai}/${r.total_unit}`;
        }

        // 2. Inovasi badge
        const invBadge = document.getElementById('inovasiStatusBadge');
        if (invBadge && data.inovasi_status) {
            invBadge.textContent = `Status Proyek: ${data.inovasi_status}`;
            invBadge.className = `badge ${data.inovasi_status === 'Selesai' ? 'bg-success' : 'bg-primary'}`;
        }

        // 3. Pekerjaan card progress & status
        const pid = data.pekerjaan_id;
        const prog = data.pekerjaan_prog;
        const counter = document.querySelector(`.pekerjaan-counter[data-pekerjaan-id="${pid}"]`);
        if (counter && prog) {
            counter.textContent = `${prog.selesai}/${prog.target} selesai (${prog.persentase}%)`;
        }

        const pBar = document.querySelector(`.pekerjaan-progress-bar[data-pekerjaan-id="${pid}"]`);
        if (pBar && prog) {
            pBar.style.width = `${prog.persentase}%`;
            pBar.className = `progress-bar pekerjaan-progress-bar ${prog.persentase === 100 ? 'bg-success' : 'bg-primary'}`;
        }

        const pill = document.querySelector(`.pekerjaan-status-pill[data-pekerjaan-id="${pid}"]`);
        if (pill) {
            if (data.pekerjaan_status === 'selesai') {
                pill.className = 'status-pill selesai pekerjaan-status-pill';
                pill.textContent = 'Selesai';
            } else if (data.pekerjaan_status === 'berlangsung') {
                pill.className = 'status-pill berlangsung pekerjaan-status-pill';
                pill.textContent = 'Sedang Berlangsung';
            } else {
                pill.className = 'status-pill belum pekerjaan-status-pill';
                pill.textContent = 'Belum Dikerjakan';
            }
        }

        const master = document.querySelector(`.master-pekerjaan-checkbox[data-pekerjaan-id="${pid}"]`);
        if (master) {
            master.checked = data.pekerjaan_status === 'selesai';
        }
    }

    // Event listener checkbox sub pekerjaan
    document.querySelectorAll('.sub-pekerjaan-checkbox').forEach(cb => {
        cb.addEventListener('change', async function () {
            const subId = this.dataset.subId;
            const row = document.getElementById(`sub-row-${subId}`);
            const checked = this.checked;

            try {
                const res = await fetch(this.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ is_selesai: checked })
                });

                const data = await res.json();
                if (data.ok) {
                    if (row) {
                        row.classList.toggle('done', data.is_selesai);
                    }
                    applyProgressUpdate(data);
                }
            } catch (err) {
                console.error(err);
                this.checked = !checked;
            }
        });
    });

    // Event listener master checkbox pekerjaan
    document.querySelectorAll('.master-pekerjaan-checkbox').forEach(cb => {
        cb.addEventListener('change', async function () {
            const pid = this.dataset.pekerjaanId;
            const checked = this.checked;

            try {
                const res = await fetch(this.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ selesai: checked })
                });

                const data = await res.json();
                if (data.ok) {
                    document.querySelectorAll(`.sub-pekerjaan-checkbox[data-pekerjaan-id="${pid}"]`).forEach(subCb => {
                        subCb.checked = checked;
                        const row = document.getElementById(`sub-row-${subCb.dataset.subId}`);
                        if (row) row.classList.toggle('done', checked);
                    });
                    applyProgressUpdate(data);
                }
            } catch (err) {
                console.error(err);
                this.checked = !checked;
            }
        });
    });
});
</script>

@endsection
