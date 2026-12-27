@php
    $akunInvestor = \App\Models\Investor::find(session('auth_id'));
    $statusInvestor = $akunInvestor->status_verifikasi ?? 'Menunggu Verifikasi';

    // Isi lonceng dihitung dari data yang ada. Keputusan lama hilang sendiri setelah 14 hari.
    $kabarInvestor = collect();

    if ($statusInvestor === 'Ditolak') {
        $kabarInvestor->push(['kunci' => 'v' . $akunInvestor->updated_at?->timestamp, 'waktu' => $akunInvestor->updated_at, 'judul' => 'Verifikasi akun ditolak', 'isi' => $akunInvestor->catatan_verifikasi ?? 'Periksa lagi data profilmu.', 'url' => route('investor.profil')]);
    }

    foreach ($akunInvestor?->penawaran()->with('proposal')->where('updated_at', '>=', now()->subDays(14))->get() ?? [] as $penawaranKabar) {
        $isiKabar = match ($penawaranKabar->status) {
            'dipilih_umkm', 'menunggu_pemerintah' => ['UMKM memilih penawaranmu', route('investor.penawaran.index')],
            'disetujui_pemerintah' => ['Penawaranmu disetujui pemerintah', route('investor.infografis.show', $penawaranKabar->id_proposal)],
            'revisi_pemerintah' => ['Pemerintah minta revisi', route('investor.penawaran.index')],
            'ditolak_pemerintah' => ['Penawaranmu ditolak pemerintah', route('investor.penawaran.index')],
            'tidak_dipilih' => ['UMKM memilih investor lain', route('investor.penawaran.index')],
            default => null,
        };

        if ($isiKabar) {
            $kabarInvestor->push(['kunci' => 'p' . $penawaranKabar->id_penawaran . $penawaranKabar->status, 'waktu' => $penawaranKabar->ditinjau_pada ?? $penawaranKabar->updated_at, 'judul' => $isiKabar[0], 'isi' => $penawaranKabar->proposal->judul ?? 'Proposal tidak tersedia', 'url' => $isiKabar[1]]);
        }
    }

    $bingkai = [
        'peran' => 'investor',
        'namaPeran' => 'Akun Investor',
        'nama' => $akunInvestor->nama_investor ?? session('auth_username', 'Investor'),
        'status' => $statusInvestor,
        'kabar' => $kabarInvestor->sortByDesc(fn ($k) => $k['waktu']?->timestamp ?? 0)->values(),
        'kabarKosong' => 'Belum ada kabar. Jawaban atas penawaranmu nanti muncul di sini.',
        'menu' => [
            ['Dashboard', 'house-door', 'investor.dashboard', ['investor.dashboard']],
            ['Profil Investor', 'person', 'investor.profil', ['investor.profil*']],
            ['Daftar Inovasi', 'lightbulb', 'investor.proposal', ['investor.proposal*', 'investor.penawaran.create']],
            ['Bandingkan UMKM', 'layout-split', 'investor.umkm.compare.index', ['investor.umkm.compare*']],
            ['Penawaran Saya', 'send', 'investor.penawaran.index', ['investor.penawaran.index']],
            ['Pantau Investasi', 'bar-chart-line', 'investor.infografis.index', ['investor.infografis.*']],
            ['Regulasi Investasi', 'file-earmark-text', 'investor.regulasi.index', ['investor.regulasi.*']],
        ],
        'kartu' => ['ikon' => 'layout-split', 'teks' => 'Masih ragu memilih? Lihat portofolio dua usaha berdampingan.', 'aksi' => 'Bandingkan UMKM', 'url' => route('investor.umkm.compare.index')],
    ];
@endphp

@extends('layouts.umkm')
