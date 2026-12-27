@extends('layouts.umkm')

@section('title', 'Checklist Proyek')
@section('navbar-title', 'Inovasi Saya')

@push('styles')
<style>
    .ringkas-proyek {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(280px, 400px);
        gap: 24px 48px;
        align-items: center;
        margin-bottom: 24px;
    }

    .ringkas-proyek .data-baris {
        margin: 0;
    }

    .ringkas-proyek .data-baris > div {
        padding: 9px 0;
        border-top: 0;
    }

    .ringkas-proyek .angka {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
        color: var(--text-muted);
        font-size: 14px;
    }

    .ringkas-proyek .angka strong {
        color: var(--navy);
        font-size: 34px;
        letter-spacing: -0.04em;
        line-height: 1.1;
    }

    .ringkas-proyek .bawah {
        display: flex;
        flex-wrap: wrap;
        gap: 4px 24px;
        margin: 12px 0 0;
        color: var(--text-muted);
        font-size: 14px;
    }

    .ringkas-proyek .bawah strong {
        color: var(--navy);
    }

    .pekerjaan-judul h3 {
        margin: 0;
        color: var(--navy);
        font-size: 17px;
        font-weight: 700;
        letter-spacing: -0.015em;
        overflow-wrap: anywhere;
    }

    .pekerjaan-counter {
        color: var(--text-muted);
        font-size: 14px;
    }

    .sub-daftar {
        margin: 4px 0 16px;
    }

    .sub-item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid var(--border);
    }

    .sub-item-label {
        min-height: 48px;
        min-width: 0;
        flex: 1;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 8px 0;
        color: var(--navy);
        cursor: pointer;
        overflow-wrap: anywhere;
    }

    .sub-item-row.done .sub-item-text {
        color: var(--text-muted);
        text-decoration: line-through;
    }

    .check-box-lg {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        accent-color: var(--tombol);
        cursor: pointer;
    }

    .hapus-kecil {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: var(--text-muted);
        font-size: 15px;
    }

    .hapus-kecil:hover {
        background: var(--merah-soft);
        color: var(--merah);
    }

    .status-pill {
        padding: 5px 11px;
        border-radius: 999px;
        background: var(--netral-soft);
        color: var(--netral);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pill.selesai {
        background: var(--hijau-soft);
        color: var(--hijau);
    }

    .status-pill.berlangsung {
        background: var(--blue-soft);
        color: var(--navy-light);
    }

    #formTambahPekerjaan {
        margin-top: 18px;
    }

    #formTambahPekerjaan .form-label {
        color: var(--navy);
        font-size: 14px;
    }

    .sub-number {
        min-width: 42px;
        justify-content: center;
        border-color: var(--kontrol);
        background: var(--isian);
        color: var(--text-muted);
        font-weight: 600;
    }

    .btn-remove-sub-row {
        --bs-btn-color: var(--text-muted);
        --bs-btn-border-color: var(--kontrol);
        --bs-btn-border-radius: 14px;
    }

    @media (max-width: 991.98px) {
        .ringkas-proyek {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
@endpush

@section('content')

<div class="page-heading dengan-aksi">
    <div>
        <a href="{{ route('umkm.inovasi.index') }}#proyek" class="tautan-kembali"><i class="bi bi-arrow-left" aria-hidden="true"></i> Proyek yang didanai</a>
        <h1>{{ $proposal->judul }}</h1>
    </div>
    @if ($proposal->umkm?->status_verifikasi === 'Terverifikasi')
        <a href="{{ route('umkm.infografis.index') }}#proyek-{{ $proposal->id_proposal }}" class="btn-dashboard btn-dashboard-outline">Lihat infografis</a>
    @endif
</div>

@foreach (['error' => 'danger', 'success' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        Pekerjaan belum tersimpan.
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- RINGKASAN PROYEK --}}
<section class="kartu ringkas-proyek" aria-label="Ringkasan proyek">
    <dl class="data-baris">
        <div><dt>Status proyek</dt><dd><span class="status-badge {{ $inovasi->status === 'Selesai' ? '' : 'info' }}" id="inovasiStatusBadge">{{ $inovasi->status }}</span></dd></div>
        <div><dt>Investor</dt><dd>{{ $proposal->penawaranDisetujui->investor->nama_investor ?? '-' }}</dd></div>
        <div><dt>Dana disepakati</dt><dd>Rp{{ number_format($proposal->penawaranDisetujui->jumlah_dana ?? $proposal->dana_dibutuhkan, 0, ',', '.') }}</dd></div>
    </dl>

    <div>
        <div class="angka"><span>Progres proyek</span> <strong id="overallPercentText">{{ $ringkasan['persentase'] }}%</strong></div>
        <div class="progress" style="height: 12px; border-radius: 99px; background: var(--jalur-bg);">
            <div class="progress-bar {{ $ringkasan['persentase'] === 100 ? 'bg-success' : '' }}"
                 id="overallProgressBar"
                 role="progressbar"
                 aria-label="Progres proyek"
                 style="width: {{ $ringkasan['persentase'] }}%; {{ $ringkasan['persentase'] < 100 ? 'background: var(--aksen);' : '' }}"
                 aria-valuenow="{{ $ringkasan['persentase'] }}"
                 aria-valuemin="0"
                 aria-valuemax="100"></div>
        </div>
        <p class="bawah">
            <span>Pekerjaan tuntas <strong id="statPekerjaanSelesai">{{ $ringkasan['pekerjaan_selesai'] }} dari {{ $ringkasan['total_pekerjaan'] }}</strong></span>
            <span>Item selesai <strong id="statSubSelesai">{{ $ringkasan['unit_selesai'] }} dari {{ $ringkasan['total_unit'] }}</strong></span>
        </p>
    </div>
</section>

<div class="dua-kolom">

    {{-- DAFTAR PEKERJAAN --}}
    <div class="tumpuk">
            @forelse ($pekerjaans as $pekerjaan)
                @php
                    $prog = $pekerjaan->ringkasanProgres();
                    $statusClass = $pekerjaan->status === 'selesai'
                        ? 'selesai'
                        : ($pekerjaan->status === 'berlangsung' ? 'berlangsung' : 'belum');
                    $statusText = $pekerjaan->status === 'selesai'
                        ? 'Selesai'
                        : ($pekerjaan->status === 'berlangsung' ? 'Berlangsung' : 'Belum dimulai');
                @endphp

                <div class="kartu pekerjaan-card"
                     id="pekerjaan-card-{{ $pekerjaan->id_pekerjaan }}">
                    {{-- Header Pekerjaan --}}
                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-2">
                        <div class="d-flex align-items-start gap-3 pekerjaan-judul">
                            <input
                                type="checkbox"
                                class="check-box-lg master-pekerjaan-checkbox"
                                data-url="{{ route('umkm.inovasi.checklist.pekerjaan.toggle', [$inovasi->id_inovasi, $pekerjaan->id_pekerjaan]) }}"
                                data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}"
                                {{ $pekerjaan->status === 'selesai' ? 'checked' : '' }}
                                aria-label="Tandai {{ $pekerjaan->nama_pekerjaan }} selesai" title="Tandai semua selesai">

                            <div>
                                <h3>
                                    {{ $pekerjaan->nama_pekerjaan }}
                                </h3>
                                <span class="pekerjaan-counter" data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}">{{ $prog['selesai'] }} dari {{ $prog['target'] }} selesai ({{ $prog['persentase'] }}%)</span>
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
                                <button type="submit" class="hapus-kecil" aria-label="Hapus pekerjaan {{ $pekerjaan->nama_pekerjaan }}" title="Hapus pekerjaan">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Progress Bar Per Pekerjaan --}}
                    <div class="progress mb-3" aria-hidden="true" style="height: 8px; border-radius: 99px; background: var(--jalur-bg);">
                        <div class="progress-bar pekerjaan-progress-bar {{ $prog['persentase'] === 100 ? 'bg-success' : 'bg-primary' }}"
                             data-pekerjaan-id="{{ $pekerjaan->id_pekerjaan }}"
                             style="width: {{ $prog['persentase'] }}%;"></div>
                    </div>

                    {{-- Daftar Sub Pekerjaan --}}
                    <div class="sub-daftar">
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
                                    <button type="submit" class="hapus-kecil" aria-label="Hapus {{ $sub->nama_sub_pekerjaan }}" title="Hapus sub pekerjaan">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="bantuan mt-0">
                                Belum ada sub pekerjaan. Centang kotak di atas kalau pekerjaan ini selesai.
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
                            class="form-control"
                            placeholder="Tambah sub pekerjaan"
                            aria-label="Tambah sub pekerjaan untuk {{ $pekerjaan->nama_pekerjaan }}"
                            required>
                        <button type="submit" class="btn-dashboard btn-dashboard-outline">
                            Tambah
                        </button>
                    </form>
                </div>
            @empty
                <div class="kartu kosong">
                    <i class="bi bi-clipboard2-check" aria-hidden="true"></i>
                    <h2>Belum ada pekerjaan</h2>
                    <p>Tulis pekerjaan pertamamu di formulir. Setelah itu tinggal dicentang satu per satu.</p>
                </div>
            @endforelse
    </div>

    {{-- TAMBAH PEKERJAAN --}}
    <section class="kartu">
        <h2>Buat Program Pekerjaan</h2>
        <p>Pecah jadi sub pekerjaan supaya gampang dicentang.</p>
            <form action="{{ route('umkm.inovasi.checklist.pekerjaan.store', $inovasi->id_inovasi) }}" method="POST" id="formTambahPekerjaan">
                @csrf

                <div class="mb-3">
                    <label for="nama_pekerjaan" class="form-label">
                        Nama pekerjaan
                    </label>
                    <input
                        type="text"
                        name="nama_pekerjaan"
                        id="nama_pekerjaan"
                        class="form-control"
                        value="{{ old('nama_pekerjaan') }}"
                        placeholder="Contoh: Beli mesin dan bahan baku"
                        required>
                </div>

                <div class="mb-3">
                    <label for="jumlah_pekerjaan" class="form-label">
                        Jumlah sub pekerjaan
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
                    <div class="bantuan">
                        Kolom di bawah mengikuti angka ini.
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="form-label mb-0">Daftar sub pekerjaan</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddSubRow">
                            <i class="bi bi-plus-lg"></i> Tambah baris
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
                            <div class="input-group sub-input-group">
                                <span class="input-group-text bg-light fw-semibold text-muted sub-number">{{ $idx + 1 }}</span>
                                <input
                                    type="text"
                                    name="sub_pekerjaan[]"
                                    class="form-control"
                                    value="{{ $val }}"
                                    placeholder="Nama sub pekerjaan"
                                    aria-label="Sub pekerjaan {{ $idx + 1 }}"
                                    required>
                                <button type="button" class="btn btn-outline-danger btn-remove-sub-row" aria-label="Hapus baris" title="Hapus baris">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn-dashboard w-100 mt-2">
                    Simpan pekerjaan
                </button>
            </form>
    </section>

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
            input.placeholder = 'Nama sub pekerjaan';
            input.setAttribute('aria-label', `Sub pekerjaan ${idx + 1}`);
        });
    }

    function createSubRow(value = '') {
        const div = document.createElement('div');
        div.className = 'input-group sub-input-group';
        div.innerHTML = `
            <span class="input-group-text bg-light fw-semibold text-muted sub-number"></span>
            <input type="text" name="sub_pekerjaan[]" class="form-control" required>
            <button type="button" class="btn btn-outline-danger btn-remove-sub-row" aria-label="Hapus baris" title="Hapus baris">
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
                bar.style.background = 'var(--aksen)';
            }
            document.getElementById('statPekerjaanSelesai').textContent = `${r.pekerjaan_selesai} dari ${r.total_pekerjaan}`;
            document.getElementById('statSubSelesai').textContent = `${r.unit_selesai} dari ${r.total_unit}`;
        }

        // 2. Inovasi badge
        const invBadge = document.getElementById('inovasiStatusBadge');
        if (invBadge && data.inovasi_status) {
            invBadge.textContent = data.inovasi_status;
            invBadge.className = `status-badge ${data.inovasi_status === 'Selesai' ? '' : 'info'}`;
        }

        // 3. Pekerjaan card progress & status
        const pid = data.pekerjaan_id;
        const prog = data.pekerjaan_prog;
        const counter = document.querySelector(`.pekerjaan-counter[data-pekerjaan-id="${pid}"]`);
        if (counter && prog) {
            counter.textContent = `${prog.selesai} dari ${prog.target} selesai (${prog.persentase}%)`;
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
                pill.textContent = 'Berlangsung';
            } else {
                pill.className = 'status-pill belum pekerjaan-status-pill';
                pill.textContent = 'Belum dimulai';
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
