<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - MitraUMKM</title>

    <script>
        // Dijalankan sebelum halaman tampil supaya warnanya tidak berkedip
        try {
            if (localStorage.getItem('tampilan') === 'terang') {
                document.documentElement.dataset.bsTheme = 'light';
            }
        } catch (error) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Pengganti seukuran Manrope selama font aslinya dimuat, supaya tulisan tidak bergeser */
        @font-face {
            font-family: 'Manrope Sementara';
            font-weight: 100 599;
            src: local('Arial'), local('Liberation Sans');
            size-adjust: 102.1%;
            ascent-override: 104.4%;
            descent-override: 29.4%;
            line-gap-override: 0%;
        }

        @font-face {
            font-family: 'Manrope Sementara';
            font-weight: 600 900;
            src: local('Arial Bold'), local('Liberation Sans Bold');
            size-adjust: 101.6%;
            ascent-override: 104.9%;
            descent-override: 29.5%;
            line-gap-override: 0%;
        }

        :root {
            --navy: #102037;
            --navy-light: #243f65;
            --blue: #4a70a8;
            --blue-soft: #dfe9f8;
            --page-bg: #e8edf4;
            --text-dark: #1d2b40;
            --text-muted: #4a5769;
            --border: #cfd8e4;
            --white: #ffffff;
            --on-navy-muted: #b7c8df;

            --tombol: #102037;
            --di-tombol: #ffffff;
            --isian: #edf2f8;
            --lingkaran: #ffffff;
            --ubin: #4a70a8;
            --ubin-ikon: #ffffff;
            --pita: linear-gradient(135deg, #102037 0%, #243f65 100%);

            --sorot: linear-gradient(115deg, #1b3254 0%, #243f65 45%, #34588a 100%);
            --sorot-teks: #ffffff;
            --sorot-redup: #dbe5f1;
            --sorot-kotak: rgba(16, 32, 55, 0.28);
            --sorot-garis: rgba(255, 255, 255, 0.24);
            --sorot-jalur: rgba(255, 255, 255, 0.24);
            --sorot-tombol: #ffffff;
            --sorot-tombol-hover: #dfe9f6;
            --sorot-tombol-teks: #102037;
            --tombol-hover: #243f65;
            --tombol-tekan: #0a1626;
            --aksen: #35588a;
            --ikon: #6f8097;
            --kontrol: #6f8097;
            --garis-biru: #b9c9de;
            --blue-hover: #c8d9f1;
            --lembut: #f7f9fc;
            --jalur-bg: #d3dce9;
            --netral: #536176;
            --netral-soft: #eef1f5;
            --hijau: #25663e;
            --hijau-soft: #e8f6ed;
            --hijau-garis: #c2e7cf;
            --merah: #9b1c1c;
            --merah-soft: #fde8e8;
            --merah-garis: #f8b4b4;
            --kuning: #7d5510;
            --kuning-soft: #fff3dc;

            --radius-lg: 30px;
            --radius-md: 26px;
            --radius-sm: 12px;

            /* Warna bawaan Bootstrap disamakan dengan palet MitraUMKM */
            --bs-primary: #243f65;
            --bs-primary-rgb: 36, 63, 101;
            --bs-body-color: #1d2b40;
            --bs-body-font-family: 'Manrope', 'Manrope Sementara', sans-serif;
            --bs-secondary-color: #4a5769;
            --bs-secondary-rgb: 74, 87, 105;
            --bs-success-rgb: 20, 108, 67;
            --bs-link-color: #243f65;
            --bs-link-color-rgb: 36, 63, 101;
            --bs-link-hover-color: #102037;
            --bs-link-hover-color-rgb: 16, 32, 55;
            --bs-border-color: #cfd8e4;
        }

        /* MODE GELAP: nama variabel sama, hanya warnanya yang diganti */
        :root[data-bs-theme='dark'] {
            color-scheme: dark;

            --navy: #f3f4f6;
            --navy-light: #d3e2f8;
            --blue: #8fb4ea;
            --blue-soft: #2c313c;
            --blue-hover: #3a4150;
            --page-bg: #09090b;
            --text-dark: #dcdde2;
            --text-muted: #a3a5af;
            --border: #2e2e35;
            --white: #1b1b20;

            --tombol: #a9c8f5;
            --di-tombol: #0b1626;
            --tombol-hover: #c3d9f9;
            --tombol-tekan: #8fb4ea;
            --isian: #27272d;
            --lingkaran: #3a3a43;
            --ubin: #3a3a43;
            --ubin-ikon: #f3f4f6;
            --pita: linear-gradient(115deg, #232328 35%, #2c3f5e 75%, #44689f 100%);
            --aksen: #a9c8f5;
            --ikon: #82848f;
            --kontrol: #777984;
            --garis-biru: #4b4e5a;
            --lembut: #232328;
            --jalur-bg: #3a3a43;
            --netral: #b9bbc4;
            --netral-soft: #2c2c33;
            --hijau: #9fdcae;
            --hijau-soft: #1f3025;
            --hijau-garis: #35513e;
            --merah: #f59aa8;
            --merah-soft: #38212a;
            --merah-garis: #63353f;
            --kuning: #ecd296;
            --kuning-soft: #342d1c;

            --sorot: linear-gradient(115deg, #dce9fd 0%, #b4cff6 45%, #86ade6 100%);
            --sorot-teks: #0b1626;
            --sorot-redup: #263a57;
            --sorot-kotak: rgba(255, 255, 255, 0.34);
            --sorot-garis: rgba(255, 255, 255, 0.5);
            --sorot-jalur: rgba(11, 22, 38, 0.18);
            --sorot-tombol: #0b1626;
            --sorot-tombol-hover: #243a5a;
            --sorot-tombol-teks: #ffffff;

            --bs-body-bg: #1b1b20;
            --bs-body-color: #dcdde2;
            --bs-tertiary-bg: #27272d;
            --bs-secondary-color: #a3a5af;
            --bs-secondary-color-rgb: 163, 165, 175;
            --bs-link-color: #a9c8f5;
            --bs-link-color-rgb: 169, 200, 245;
            --bs-link-hover-color: #d3e2f8;
            --bs-link-hover-color-rgb: 211, 226, 248;
            --bs-border-color: #34343c;
            --bs-primary-bg-subtle: #2c313c;
            --bs-primary-border-subtle: #4b4e5a;
            --bs-success-bg-subtle: #1f3025;
            --bs-success-border-subtle: #35513e;
            --bs-warning-bg-subtle: #342d1c;
            --bs-warning-border-subtle: #5c5030;
            --bs-warning-text-emphasis: #ecd296;
        }

        [data-bs-theme='dark'] body,
        [data-bs-theme='dark'] .dashboard-sidebar {
            background: var(--page-bg);
        }

        [data-bs-theme='dark'] .sidebar-kartu,
        [data-bs-theme='dark'] .sidebar-kartu:hover {
            background: linear-gradient(135deg, #232328 40%, #2c3f5e 78%, #3f6196 100%);
        }

        [data-bs-theme='dark'] .form-control,
        [data-bs-theme='dark'] .form-select {
            background-color: var(--isian);
        }

        [data-bs-theme='dark'] .form-check-input:checked[type='checkbox'] {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%230b1626' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
        }

        [data-bs-theme='dark'] .form-check-input:checked[type='radio'] {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='2' fill='%230b1626'/%3e%3c/svg%3e");
        }

        [data-bs-theme='dark'] .text-dark:not(.bg-warning):not(.bg-info) {
            color: var(--navy) !important;
        }

        [data-bs-theme='dark'] .text-muted,
        [data-bs-theme='dark'] .text-secondary {
            color: var(--text-muted) !important;
        }

        [data-bs-theme='dark'] .text-primary {
            color: var(--aksen) !important;
        }

        [data-bs-theme='dark'] .text-success {
            color: var(--hijau) !important;
        }

        [data-bs-theme='dark'] .text-danger {
            color: var(--merah) !important;
        }

        [data-bs-theme='dark'] .bg-white {
            background-color: var(--white) !important;
        }

        [data-bs-theme='dark'] .bg-light {
            background-color: var(--lembut) !important;
        }

        [data-bs-theme='dark'] .bg-primary {
            background-color: var(--tombol) !important;
            color: var(--di-tombol) !important;
        }

        [data-bs-theme='dark'] .progress-bar.bg-primary {
            background-color: var(--aksen) !important;
        }

        [data-bs-theme='dark'] .progress-bar.bg-success {
            background-color: #8fd0a0 !important;
        }

        [data-bs-theme='dark'] .alert-info,
        [data-bs-theme='dark'] .alert-secondary {
            --bs-alert-color: var(--navy-light);
            --bs-alert-bg: var(--blue-soft);
            --bs-alert-border-color: var(--garis-biru);
        }

        [data-bs-theme='dark'] .btn-light:not([style]),
        [data-bs-theme='dark'] .btn-secondary {
            --bs-btn-color: var(--navy);
            --bs-btn-bg: var(--blue-soft);
            --bs-btn-border-color: var(--blue-soft);
            --bs-btn-hover-color: var(--navy);
            --bs-btn-hover-bg: var(--blue-hover);
            --bs-btn-hover-border-color: var(--blue-hover);
            --bs-btn-active-color: var(--navy);
            --bs-btn-active-bg: var(--blue-hover);
            --bs-btn-active-border-color: var(--blue-hover);
        }

        [data-bs-theme='dark'] .progress-bar[style*='--navy'] {
            background: var(--aksen) !important;
        }

        [data-bs-theme='dark'] circle[style*='--navy'] {
            stroke: var(--aksen) !important;
        }

        [data-bs-theme='dark'] .badge.bg-success:not(.bg-opacity-10) {
            background-color: var(--hijau) !important;
            color: #10231a !important;
        }

        [data-bs-theme='dark'] .badge.bg-danger:not(.bg-opacity-10) {
            background-color: var(--merah) !important;
            color: #2b0f16 !important;
        }

        [data-bs-theme='dark'] .badge.bg-warning {
            background-color: var(--kuning) !important;
        }

        [data-bs-theme='dark'] .btn-outline-danger {
            --bs-btn-color: var(--merah);
            --bs-btn-border-color: var(--merah);
        }

        * {
            box-sizing: border-box;
        }

        /* Tempat scrollbar selalu disediakan supaya isi tidak bergeser antarhalaman */
        html {
            scrollbar-gutter: stable;
        }

        body {
            margin: 0;
            background: var(--white);
            color: var(--text-dark);
            font-family: 'Manrope', 'Manrope Sementara', sans-serif;
            font-size: 15px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
        }

        h1, h2, h3, h4, h5, h6 {
            text-wrap: balance;
        }

        ::selection {
            background: #cfdef4;
            color: #102037;
        }

        :focus-visible {
            outline: 3px solid var(--blue);
            outline-offset: 2px;
        }

        .skip-link {
            position: fixed;
            top: 12px;
            left: 12px;
            z-index: 1100;
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            background: var(--tombol);
            color: var(--di-tombol);
            transform: translateY(-200%);
        }

        .skip-link:focus {
            color: white;
            transform: none;
        }

        /* KERANGKA HALAMAN */
        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 252px minmax(0, 1fr);
        }

        /* SIDEBAR */
        .dashboard-sidebar {
            height: 100vh;
            height: 100dvh;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 38px 36px 28px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            scrollbar-width: none;
            background: var(--white);
        }

        .sidebar-brand {
            align-self: flex-start;
            color: var(--navy);
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.035em;
            line-height: 1.3;
        }

        .sidebar-brand:hover {
            color: var(--aksen);
        }

        .sidebar-brand small {
            display: block;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0;
        }

        .akun {
            min-height: 60px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 16px;
            color: var(--navy);
            transition: background-color 0.16s ease;
        }

        a.akun:hover {
            background: var(--isian);
            color: var(--navy);
        }

        .akun-foto {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--blue-soft);
            color: var(--aksen);
            font-size: 16px;
            font-weight: 700;
        }

        .akun-teks {
            min-width: 0;
        }

        .akun-teks strong {
            display: -webkit-box;
            overflow: hidden;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.35;
            overflow-wrap: anywhere;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .akun-status {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 8px;
            color: var(--kuning);
            font-size: 12px;
            line-height: 1.35;
            white-space: nowrap;
        }

        .akun-status.sah {
            color: var(--hijau);
        }

        .akun-status.petugas {
            color: var(--text-muted);
        }

        .akun-status.ditolak {
            color: var(--merah);
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin: 26px -16px 24px;
        }

        .sidebar-link {
            min-height: 48px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 16px;
            border-radius: 16px;
            color: var(--navy);
            font-size: 15px;
            font-weight: 500;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .sidebar-link > i:first-child {
            width: 20px;
            color: var(--ikon);
            font-size: 20px;
            line-height: 1;
            transition: color 0.16s ease;
        }

        .sidebar-link:hover {
            background: var(--isian);
            color: var(--navy);
        }

        .sidebar-link:hover > i:first-child {
            color: inherit;
        }

        /* Saat ditekan */
        .sidebar-link:active {
            background: var(--border);
        }

        /* Halaman yang sedang dibuka */
        .sidebar-link.active,
        .sidebar-link.active:hover {
            background: var(--tombol);
            color: var(--di-tombol);
            font-weight: 700;
        }

        .sidebar-link.active > i,
        .sidebar-link.active > i:first-child {
            color: inherit;
        }

        .sidebar-link span {
            white-space: nowrap;
        }

        .sidebar-link .terkunci {
            margin-left: auto;
            color: var(--text-muted);
            font-size: 13px;
        }

        .sidebar-kartu {
            margin: auto -16px 0;
            padding: 20px;
            display: block;
            border-radius: 18px;
            background: var(--tombol-hover);
            color: #c9d6e8;
            font-size: 13px;
            line-height: 1.5;
            transition: background-color 0.16s ease;
        }

        .sidebar-kartu:hover {
            background: var(--tombol);
            color: #c9d6e8;
        }

        .sidebar-kartu i {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 14px;
            color: white;
            font-size: 17px;
        }

        .sidebar-kartu strong {
            display: block;
            margin-top: 8px;
            color: white;
            font-weight: 700;
        }

        /* Satu kartu: akun yang sedang masuk dan tombol keluar */
        .sidebar-bottom {
            flex-shrink: 0;
            margin: 16px -16px 0;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 18px;
        }

        [data-bs-theme='dark'] .sidebar-bottom {
            background: var(--white);
        }

        .sidebar-bottom :focus-visible {
            outline-offset: -3px;
        }

        .sidebar-menu + .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-logout {
            width: 100%;
            min-height: 52px;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 0 16px 0 24px;
            border: 0;
            border-top: 1px solid var(--border);
            background: transparent;
            color: var(--text-muted);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            text-align: left;
        }

        .sidebar-logout i {
            width: 20px;
            font-size: 20px;
            line-height: 1;
        }

        .sidebar-logout:hover {
            background: var(--isian);
            color: var(--navy);
        }

        .sidebar-overlay {
            display: none;
        }

        @media (min-width: 992px) and (max-height: 920px) {
            .sidebar-menu {
                margin-top: 16px;
                margin-bottom: 14px;
            }

            .sidebar-link {
                min-height: 44px;
            }

            .sidebar-kartu i {
                display: none;
            }
        }

        @media (min-width: 992px) and (max-height: 800px) {
            .sidebar-link {
                min-height: 42px;
            }

            .sidebar-kartu {
                display: none;
            }

            .sidebar-bottom {
                margin-top: auto;
            }
        }

        /* Laptop dengan zoom 125% atau 150%: tinggi jendela tinggal 550-an piksel */
        @media (min-width: 992px) and (max-height: 700px) {
            .dashboard-sidebar {
                padding-top: 18px;
                padding-bottom: 10px;
            }

            .sidebar-menu {
                gap: 2px;
                margin-top: 18px;
                margin-bottom: 8px;
            }

            .sidebar-link {
                min-height: 36px;
                border-radius: 14px;
                font-size: 14px;
            }

            .akun {
                padding-top: 18px;
                padding-bottom: 18px;
            }

            .sidebar-logout {
                min-height: 48px;
            }
        }

        /* AREA UTAMA */
        .dashboard-main {
            min-width: 0;
            position: relative;
            isolation: isolate;
            padding: 0 36px 44px 32px;
        }

        .dashboard-main::before {
            content: '';
            position: absolute;
            inset: 236px 0 0;
            z-index: -1;
            border-top-left-radius: 30px;
            background: var(--page-bg);
        }

        .dashboard-navbar {
            min-height: 132px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .dashboard-navbar,
        .dashboard-content {
            width: 100%;
            max-width: 1520px;
            margin-right: auto;
            margin-left: auto;
            overflow-wrap: anywhere;
        }

        .halaman-lain .dashboard-navbar {
            min-height: 92px;
        }

        .navbar-left {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .navbar-kanan {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            gap: 14px;
        }

        .tombol-tampilan {
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            border: 1px solid var(--kontrol);
            border-radius: 50%;
            background: var(--white);
            color: var(--navy);
            font-size: 20px;
        }

        .tombol-tampilan:hover {
            background: var(--page-bg);
        }

        .navbar-title {
            color: var(--navy);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.035em;
        }

        .mobile-menu-button {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: none;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--kontrol);
            border-radius: 50%;
            background: var(--white);
            color: var(--navy);
            font-size: 20px;
        }

        /* JUDUL HALAMAN */
        .page-heading {
            margin-bottom: 26px;
        }

        .page-heading h1 {
            margin: 0 0 6px;
            color: var(--navy);
            font-size: 30px;
            font-weight: 500;
            letter-spacing: -0.035em;
            line-height: 1.25;
        }

        .page-heading p {
            max-width: 41.5em;
            margin: 0;
            color: var(--text-muted);
            font-size: 15px;
        }

        .dashboard-content .small > a {
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* TOMBOL */
        .btn-dashboard {
            min-height: 44px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 18px;
            border: 1px solid var(--tombol);
            border-radius: 999px;
            background: var(--tombol);
            color: var(--di-tombol);
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
        }

        .btn-dashboard:hover {
            background: var(--tombol-hover);
            border-color: var(--tombol-hover);
            color: var(--di-tombol);
        }

        .btn-dashboard:active {
            background: var(--tombol-tekan);
            border-color: var(--tombol-tekan);
        }

        .btn-dashboard-outline {
            background: var(--white);
            border-color: var(--garis-biru);
            color: var(--navy);
        }

        .btn-dashboard-outline:hover {
            background: var(--blue-soft);
            border-color: var(--garis-biru);
            color: var(--navy);
        }

        .btn-dashboard-outline:active {
            background: var(--blue-hover);
            border-color: var(--garis-biru);
            color: var(--navy);
        }

        .btn {
            --bs-btn-font-weight: 600;
            --bs-btn-border-radius: 999px;
        }

        .btn-sm {
            --bs-btn-border-radius: 999px;
        }

        .btn-primary {
            --bs-btn-color: var(--di-tombol);
            --bs-btn-hover-color: var(--di-tombol);
            --bs-btn-active-color: var(--di-tombol);
            --bs-btn-disabled-color: var(--di-tombol);
            --bs-btn-bg: var(--tombol);
            --bs-btn-border-color: var(--tombol);
            --bs-btn-hover-bg: var(--tombol-hover);
            --bs-btn-hover-border-color: var(--tombol-hover);
            --bs-btn-active-bg: var(--tombol-tekan);
            --bs-btn-active-border-color: var(--tombol-tekan);
            --bs-btn-disabled-bg: var(--tombol);
            --bs-btn-disabled-border-color: var(--tombol);
        }

        .btn-outline-secondary {
            --bs-btn-color: var(--netral);
            --bs-btn-hover-color: var(--di-tombol);
            --bs-btn-active-color: var(--di-tombol);
            --bs-btn-active-bg: var(--tombol-hover);
            --bs-btn-border-color: var(--kontrol);
            --bs-btn-hover-bg: var(--tombol-hover);
            --bs-btn-hover-border-color: var(--tombol-hover);
        }

        .btn-outline-primary {
            --bs-btn-color: var(--navy-light);
            --bs-btn-border-color: var(--garis-biru);
            --bs-btn-hover-color: var(--di-tombol);
            --bs-btn-active-color: var(--di-tombol);
            --bs-btn-hover-bg: var(--tombol);
            --bs-btn-hover-border-color: var(--tombol);
            --bs-btn-active-bg: var(--tombol);
            --bs-btn-active-border-color: var(--tombol);
        }

        /* KARTU */
        .dashboard-card {
            height: 100%;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
        }

        .card {
            --bs-card-border-radius: var(--radius-md);
            --bs-card-inner-border-radius: var(--radius-md);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-sm);
            background: var(--blue-soft);
            color: var(--navy-light);
            font-size: 19px;
        }

        /* FORM DAN TAB */
        .form-control,
        .form-select {
            border-color: var(--kontrol);
            border-radius: 14px;
        }

        .form-control:not(.form-control-sm),
        .form-select:not(.form-select-sm) {
            min-height: 46px;
        }

        .form-control:focus,
        .form-select:focus,
        .form-check-input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(93, 128, 179, 0.22);
        }

        .form-check-input {
            border-color: var(--kontrol);
        }

        .form-check-input[type='radio'] {
            width: 1.4em;
            height: 1.4em;
        }

        .form-check-input:checked {
            background-color: var(--tombol);
            border-color: var(--tombol);
        }

        .form-label {
            font-weight: 600;
        }

        .nav-tabs {
            --bs-nav-tabs-border-width: 0;
            gap: 6px;
            border-bottom: 1px solid var(--border);
        }

        .nav-tabs .nav-link {
            padding: 12px 14px;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            color: var(--text-muted);
            font-weight: 600;
        }

        .nav-tabs .nav-link:hover {
            color: var(--navy);
        }

        .nav-tabs .nav-link.active {
            border-bottom-color: var(--navy);
            background: transparent;
            color: var(--navy);
        }

        /* TABEL */
        .table-card {
            overflow: hidden;
        }

        .table-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 24px 26px 18px;
        }

        .table-card-header h2 {
            margin: 0;
            color: var(--navy);
            font-size: 19px;
            font-weight: 700;
            letter-spacing: -0.015em;
        }

        .table-card-header p {
            margin: 4px 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            font-variant-numeric: tabular-nums;
        }

        .dashboard-table thead th {
            padding: 10px 26px;
            border-bottom: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .dashboard-table tbody td {
            padding: 17px 26px;
            border-bottom: 1px solid var(--border);
            color: var(--text-dark);
            font-size: 14px;
            vertical-align: middle;
        }

        .dashboard-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .empty-state {
            padding: 44px 24px !important;
            color: var(--text-muted) !important;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: var(--blue);
            font-size: 30px;
        }

        .empty-state p {
            max-width: 26.8em;
            margin: 0 auto;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 999px;
            background: var(--hijau-soft);
            color: var(--hijau);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge.info {
            background: var(--blue-soft);
            color: var(--navy-light);
        }

        .status-badge.pending {
            background: var(--kuning-soft);
            color: var(--kuning);
        }

        .status-badge.muted {
            background: var(--netral-soft);
            color: var(--netral);
        }

        .status-badge.rejected {
            background: var(--merah-soft);
            color: var(--merah);
        }

        /* KARTU DAN DAFTAR BERSAMA */
        .kartu {
            min-width: 0;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 28px;
            background: var(--white);
        }

        .kartu > p {
            margin: 2px 0 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .daftar-kepala {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .daftar-kepala p {
            margin: 2px 0 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .daftar-isi {
            margin: 14px 0 -10px;
            padding: 0;
            list-style: none;
        }

        .daftar-isi li {
            display: grid;
            grid-template-columns: 44px minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 1fr) 136px;
            gap: 16px;
            align-items: center;
            padding: 14px 0;
            border-top: 1px solid var(--border);
            color: var(--navy);
            font-size: 14px;
            scroll-margin: 90px;
        }

        .daftar-isi li[hidden] {
            display: none;
        }

        .daftar-isi li:target .nama {
            color: var(--aksen);
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .daftar-isi .ubin {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: var(--ubin);
            color: var(--ubin-ikon);
            font-size: 18px;
        }

        .daftar-isi .ubin.proyek {
            background: var(--tombol);
            color: var(--di-tombol);
        }

        .daftar-isi .ubin.portofolio {
            background: var(--blue-soft);
            color: var(--aksen);
        }

        .daftar-isi .nama {
            font-size: 15px;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .daftar-isi .nama small {
            display: block;
            margin-top: 2px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 400;
        }

        .daftar-isi .kolom {
            min-width: 0;
            align-self: start;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .daftar-isi .kolom small {
            display: block;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 400;
        }

        .daftar-isi .catatan {
            grid-column: 2 / -1;
            margin: 0;
            padding: 12px 16px;
            border-radius: 14px;
            background: var(--isian);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .tombol-daftar {
            min-height: 40px;
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            padding: 6px 16px;
            border-radius: 999px;
            background: var(--blue-soft);
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            text-align: center;
        }

        .tombol-daftar:hover {
            background: var(--blue-hover);
            color: var(--navy);
        }

        .tombol-daftar.penting {
            background: var(--tombol-hover);
            color: var(--di-tombol);
        }

        .tombol-daftar.penting:hover {
            background: var(--tombol);
            color: var(--di-tombol);
        }

        .kartu .daftar-kosong {
            margin-top: 16px;
            font-size: 14px;
        }

        .daftar-kosong a {
            color: var(--aksen);
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .lonceng {
            width: 50px;
            height: 50px;
            position: relative;
            border: 1px solid var(--kontrol);
            border-radius: 50%;
            background: var(--white);
            color: var(--navy);
            font-size: 20px;
        }

        .lonceng:hover {
            background: var(--isian);
        }

        .lonceng .titik[hidden] {
            display: none;
        }

        .lonceng .titik {
            width: 12px;
            height: 12px;
            position: absolute;
            top: 1px;
            right: 1px;
            border: 2px solid var(--white);
            border-radius: 50%;
            background: var(--blue);
        }

        .menu-lonceng {
            width: 320px;
            max-width: calc(100vw - 32px);
            max-height: 70vh;
            overflow-y: auto;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 24px 48px -20px rgba(16, 32, 55, 0.35);
        }

        .menu-lonceng a,
        .menu-lonceng p {
            display: block;
            margin: 0;
            padding: 11px 14px;
            border-radius: 14px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .menu-lonceng a:hover {
            background: var(--isian);
        }

        .menu-lonceng h2 {
            margin: 0;
            padding: 10px 14px 6px;
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
        }

        .menu-lonceng small {
            display: block;
            margin-top: 2px;
            color: var(--text-muted);
            font-size: 12px;
        }

        .menu-lonceng strong {
            display: block;
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
        }

        .kartu h2 {
            margin: 0;
            color: var(--navy);
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.3;
        }

        .page-heading.dengan-aksi {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px 24px;
        }

        .tautan-kembali {
            min-height: 32px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: var(--aksen);
            font-size: 14px;
            font-weight: 600;
        }

        .tautan-kembali:hover {
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .dua-kolom {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 24px;
            align-items: start;
        }

        .tumpuk {
            min-width: 0;
            display: grid;
            gap: 24px;
        }

        .alert {
            --bs-alert-border-radius: 18px;
            margin-bottom: 24px;
        }

        .alert:last-child {
            margin-bottom: 0;
        }

        /* Pasangan label dan isi */
        .data-baris {
            margin: 14px 0 -8px;
        }

        .data-baris > div {
            display: grid;
            grid-template-columns: minmax(120px, 200px) minmax(0, 1fr);
            gap: 4px 20px;
            padding: 14px 0;
            border-top: 1px solid var(--border);
        }

        .data-baris dt {
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 400;
        }

        .data-baris dd {
            margin: 0;
            color: var(--navy);
            font-weight: 600;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .data-baris.sempit > div {
            grid-template-columns: minmax(0, 1fr);
        }

        .kotak-catatan,
        .kartu > p.kotak-catatan {
            margin: 14px 0 0;
            padding: 13px 16px;
            border-radius: 16px;
            background: var(--isian);
            color: var(--navy);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .kosong {
            padding: 40px 20px 28px;
            color: var(--text-muted);
            text-align: center;
        }

        .kosong > i {
            display: block;
            margin-bottom: 12px;
            color: var(--aksen);
            font-size: 30px;
            line-height: 1;
        }

        .kosong h2,
        .kosong h3 {
            margin: 0 0 4px;
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
        }

        .kosong p {
            max-width: 28.1em;
            margin: 0 auto 18px;
        }

        .batang {
            height: 8px;
            overflow: hidden;
            border-radius: 999px;
            background: var(--jalur-bg);
        }

        .batang > i {
            height: 100%;
            display: block;
            border-radius: inherit;
            background: var(--aksen);
        }

        /* Isi formulir */
        .isian {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 18px;
        }

        .isian > .penuh {
            grid-column: 1 / -1;
        }

        .isian .form-label,
        .isian legend {
            float: none;
            margin-bottom: 7px;
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
        }

        .isian fieldset {
            min-width: 0;
        }

        .bantuan {
            margin: 6px 0 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .salah {
            margin: 6px 0 0;
            color: var(--merah);
            font-size: 13px;
            font-weight: 600;
        }

        .pilihan-status {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .pilihan-status label {
            display: flex;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid var(--kontrol);
            border-radius: 16px;
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.45;
            cursor: pointer;
        }

        .pilihan-status label:hover {
            background: var(--lembut);
        }

        .pilihan-status label:has(input:checked) {
            border-color: var(--aksen);
            background: var(--blue-soft);
            box-shadow: inset 0 0 0 1px var(--aksen);
        }

        .pilihan-status strong {
            display: block;
            color: var(--navy);
            font-size: 14px;
        }

        .pilihan-status .form-check-input {
            flex-shrink: 0;
            margin: 0;
        }

        .baris-tombol {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }

        /* Kartu portofolio, juga dipakai sebagai pratinjau di formulir */
        .kartu-portofolio {
            min-width: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 26px;
            background: var(--white);
        }

        .kartu-portofolio .gambar {
            aspect-ratio: 16 / 9;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--isian);
            color: var(--text-muted);
            font-size: 13px;
        }

        .kartu-portofolio img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .kartu-portofolio .isi {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 18px 20px 20px;
        }

        .kartu-portofolio .atas {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .kartu-portofolio h3 {
            margin: 8px 0 6px;
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.015em;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .kartu-portofolio p {
            display: -webkit-box;
            overflow: hidden;
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
            overflow-wrap: anywhere;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        /* Layar lebar: judul halaman naik sejajar tombol kanan atas, jadi tidak tertulis dua kali */
        @media (min-width: 992px) {
            .halaman-lain .dashboard-navbar {
                position: relative;
                z-index: 2;
                pointer-events: none;
            }

            .halaman-lain .navbar-kanan {
                margin-left: auto;
                pointer-events: auto;
            }

            .halaman-lain .navbar-title {
                display: none;
            }

            .halaman-lain .page-heading {
                min-height: 66px;
                margin-top: -72px;
                padding-right: 140px;
            }

            .page-heading.dengan-aksi {
                align-items: flex-start;
            }
        }

        /* RESPONSIF */
        @media (max-width: 1199.98px) {
            .dua-kolom {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 767.98px) {
            .kartu {
                padding: 20px;
            }

            .daftar-isi li {
                grid-template-columns: 44px repeat(2, minmax(0, 1fr));
                gap: 10px 14px;
            }

            .daftar-isi .nama {
                grid-column: 2 / -1;
            }

            .daftar-isi .nama + .kolom {
                grid-column: 2;
            }

            .daftar-isi .tombol-daftar {
                grid-column: 2 / -1;
            }

            .isian,
            .pilihan-status {
                grid-template-columns: minmax(0, 1fr);
            }

            .data-baris > div {
                grid-template-columns: minmax(0, 1fr);
            }

            .baris-tombol > * {
                flex: 1 1 100%;
            }

            .baris-tombol > [type='submit'] {
                order: -1;
            }
        }

        @media (max-width: 991.98px) {
            .app-shell {
                display: block;
            }

            .dashboard-sidebar {
                width: 284px;
                height: 100vh;
                height: 100dvh;
                position: fixed;
                top: 0;
                left: 0;
                border-radius: 0 34px 34px 0;
                visibility: hidden;
                transform: translateX(-100%);
                transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.24s;
            }

            .dashboard-sidebar.show {
                visibility: visible;
                transform: none;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 999;
                background: rgba(16, 32, 55, 0.55);
            }

            .mobile-menu-button {
                display: inline-flex;
            }

            .dashboard-main {
                min-height: 100vh;
                padding-right: 24px;
                padding-left: 24px;
            }

            .dashboard-main::before {
                border-radius: 30px 30px 0 0;
            }
        }

        @media (max-width: 575.98px) {
            .dashboard-main {
                padding-right: 16px;
                padding-left: 16px;
            }

            .halaman-lain .dashboard-navbar {
                min-height: 78px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .table-card-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px 18px 16px;
            }

            .dashboard-table thead th,
            .dashboard-table tbody td {
                padding-right: 18px;
                padding-left: 18px;
            }
        }

        /* REGULASI DAN SARINGAN, dipakai semua peran */
        .daftar-regulasi {
            margin: -14px 0 -14px;
            padding: 0;
            list-style: none;
        }

        .daftar-regulasi li + li {
            border-top: 1px solid var(--border);
        }

        .daftar-regulasi a {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 170px 20px;
            gap: 6px 28px;
            align-items: center;
            margin: 0 -12px;
            padding: 20px 12px;
            border-radius: 18px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .daftar-regulasi a:hover {
            background: var(--lembut);
        }

        .daftar-regulasi h2 {
            font-size: 17px;
        }

        .daftar-regulasi a:hover h2 {
            color: var(--aksen);
        }

        .daftar-regulasi p {
            max-width: 43.9em;
            margin: 4px 0 0;
        }

        .daftar-regulasi .info strong {
            display: block;
            color: var(--navy);
            font-weight: 600;
        }

        .daftar-regulasi > li > a > i {
            color: var(--aksen);
        }

        @media (max-width: 767.98px) {
            .daftar-regulasi a {
                grid-template-columns: minmax(0, 1fr) 20px;
            }

            .daftar-regulasi .info {
                grid-column: 1;
                grid-row: 2;
            }
        }

        .isi-regulasi {
            max-width: 43.9em;
            margin: 14px 0 0;
            color: var(--text-dark);
            font-size: 17px;
            line-height: 1.75;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .saringan {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .saringan a {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border: 1px solid var(--kontrol);
            border-radius: 999px;
            background: var(--white);
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
        }

        .saringan a:hover {
            background: var(--blue-soft);
        }

        .saringan a[aria-current] {
            border-color: var(--tombol);
            background: var(--tombol);
            color: var(--di-tombol);
        }

        /* DASHBOARD, dipakai semua peran */
        .sapaan h1 {
            margin: 0;
            color: var(--navy);
            font-size: 31px;
            font-weight: 400;
            letter-spacing: -0.04em;
            line-height: 1.25;
        }

        .sapaan h1 strong {
            color: var(--aksen);
            font-weight: 700;
        }

        .sapaan p {
            margin: 3px 0 0;
            color: var(--text-muted);
            font-size: 15px;
        }

        .navbar-aksi {
            display: flex;
            flex-shrink: 0;
            gap: 14px;
        }

        .kotak-cari {
            width: 268px;
            height: 50px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            border: 1px solid var(--kontrol);
            border-radius: 999px;
            background: var(--white);
            color: var(--navy);
        }

        .kotak-cari i {
            font-size: 20px;
            line-height: 1;
        }

        .kotak-cari button {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            margin-right: -14px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: inherit;
        }

        .kotak-cari button:hover {
            background: var(--isian);
        }

        .kotak-cari:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(93, 128, 179, 0.22);
        }

        .kotak-cari input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: inherit;
            font: inherit;
            font-size: 14px;
        }

        .kotak-cari input::placeholder {
            color: var(--text-muted);
            opacity: 1;
        }

        .wadah-cari {
            position: relative;
        }

        .hasil-cari {
            width: 100%;
            position: absolute;
            top: calc(100% + 8px);
            z-index: 20;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 22px;
            background: var(--white);
            box-shadow: 0 24px 48px -20px rgba(16, 32, 55, 0.35);
            color: var(--text-muted);
            font-size: 13px;
        }

        .hasil-cari a,
        .hasil-cari p {
            display: block;
            margin: 0;
            padding: 10px 12px;
            border-radius: 14px;
            color: var(--text-muted);
        }

        .hasil-cari a:hover {
            background: var(--isian);
        }

        .hasil-cari strong {
            display: block;
            color: var(--navy);
            font-weight: 600;
        }

        /* SUSUNAN */
        .beranda {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 272px;
            gap: 24px;
            margin-bottom: 24px;
        }

        /* SOROTAN */
        .panel-utama {
            min-width: 0;
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
            gap: 32px;
            padding: 28px 28px 28px 34px;
            border-radius: 30px;
            background: var(--sorot);
            color: var(--sorot-teks);
        }

        .panel-utama.tanpa-rincian {
            grid-template-columns: minmax(0, 1fr);
        }

        .sorotan-kiri {
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
        }

        .beranda .sorotan-kiri h2 {
            color: var(--sorot-redup);
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .sorotan-kiri p {
            max-width: 28.1em;
            margin: 0;
            color: var(--sorot-redup);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .sorotan-kiri .sorotan-angka {
            margin: 4px 0 6px;
            color: var(--sorot-teks);
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -0.045em;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        .sorotan-kiri .sorotan-angka.panjang {
            font-size: 32px;
        }

        .panel-utama a {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            padding: 8px 24px;
            border-radius: 999px;
            background: var(--sorot-tombol);
            color: var(--sorot-tombol-teks);
            font-size: 14px;
            font-weight: 700;
        }

        .panel-utama a:hover {
            background: var(--sorot-tombol-hover);
        }

        .panel-utama a:focus-visible {
            outline-color: var(--sorot-teks);
        }

        .sorotan-kanan {
            min-width: 0;
            padding: 20px 22px;
            border: 1px solid var(--sorot-garis);
            border-radius: 22px;
            background: var(--sorot-kotak);
        }

        .sorotan-kanan h3 {
            margin: 0 0 14px;
            font-size: 15px;
            font-weight: 700;
        }

        .sorotan-kanan ul {
            display: grid;
            gap: 14px;
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: 14px;
            line-height: 1.4;
        }

        .sorotan-kanan li > div:first-child {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
        }

        .sorotan-kanan strong {
            min-width: 0;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .sorotan-kanan span {
            flex-shrink: 0;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .sorotan-kanan small {
            display: block;
            color: var(--sorot-redup);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .sorotan-kanan .dua-baris {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .panel-utama .jalur {
            height: 6px;
            overflow: hidden;
            margin-top: 7px;
            border-radius: 999px;
            background: var(--sorot-jalur);
        }

        .jalur i {
            height: 100%;
            display: block;
            border-radius: inherit;
            background: var(--sorot-teks);
        }

        /* BARIS BAWAH */
        .beranda-bawah {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 24px;
            align-items: start;
        }

        .beranda-bawah.satu {
            grid-template-columns: minmax(0, 1fr);
        }

        .daftar {
            min-width: 0;
            display: grid;
            gap: 24px;
        }

        .beranda h2,
        .beranda-bawah h2 {
            margin: 0;
            color: var(--navy);
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.3;
        }

        /* KOLOM KANAN */
        .beranda-samping {
            display: grid;
        }

        .beranda-samping .kartu {
            display: flex;
            flex-direction: column;
        }

        .grafik {
            position: relative;
            margin-top: 40px;
        }

        .grafik svg {
            width: 100%;
            height: 88px;
            display: block;
            overflow: visible;
        }

        .grafik .gelembung {
            position: absolute;
            padding: 6px 11px;
            border-radius: 999px;
            background: var(--blue-soft);
            box-shadow: 0 6px 18px rgba(16, 32, 55, 0.18);
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transform: translate(-50%, -100%);
        }

        .grafik .bulan {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin-top: 10px;
            color: var(--text-muted);
            font-size: 12px;
            text-align: center;
        }

        .baris-ringkas {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 18px 0 0;
        }

        .baris-ringkas div {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 14px 9px 9px;
            border-radius: 17px;
            background: var(--isian);
        }

        .baris-ringkas i {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--lingkaran);
            color: var(--navy);
            font-size: 14px;
        }

        .baris-ringkas dt {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 400;
        }

        .baris-ringkas dd {
            margin: 0 0 0 auto;
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        @media (max-width: 1399.98px) {
            .beranda-bawah {
                grid-template-columns: minmax(0, 1fr);
            }

            .daftar + .daftar {
                grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr));
            }
        }

        @media (max-width: 1279.98px) {
            .beranda {
                grid-template-columns: minmax(0, 1fr);
            }

            .baris-ringkas {
                flex-direction: row;
            }
        }

        @media (max-width: 767.98px) {
            .beranda-saja .dashboard-navbar {
                flex-wrap: wrap;
                padding: 18px 0 22px;
            }

            .sapaan h1 {
                font-size: 24px;
            }

            .sapaan p {
                font-size: 14px;
            }

            .beranda-saja .navbar-left,
            .beranda-saja .navbar-kanan {
                width: 100%;
            }

            .navbar-aksi {
                flex: 1;
                min-width: 0;
            }

            .navbar-kanan,
            .navbar-aksi {
                gap: 10px;
            }

            .wadah-cari {
                min-width: 0;
                flex: 1;
            }

            .kotak-cari {
                width: 100%;
            }

            .panel-utama,
            .panel-utama.tanpa-rincian {
                grid-template-columns: minmax(0, 1fr);
                gap: 24px;
                padding: 26px 20px 20px;
            }

            .sorotan-kiri .sorotan-angka {
                font-size: 36px;
            }

            .sorotan-kiri .sorotan-angka.panjang {
                font-size: 28px;
            }

            .panel-utama a {
                width: 100%;
            }

            .baris-ringkas {
                flex-direction: column;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="{{ request()->routeIs('*.dashboard') ? 'beranda-saja' : 'halaman-lain' }}">

    <a href="#kontenUtama" class="skip-link">Langsung ke isi halaman</a>

    {{-- Kerangka ini dipakai semua peran. Layout peran lain mengirim $bingkai berisi menu, akun, dan kabarnya sendiri. --}}
    @php
        if (! isset($bingkai)) {
            $akun = \App\Models\Umkm::find(session('auth_id'));
            $namaAkun = $akun->nama_usaha ?? session('auth_username', 'UMKM');
            $statusAkun = $akun->status_verifikasi ?? 'Menunggu Verifikasi';
            $terkunci = $statusAkun !== 'Terverifikasi';

            // Isi lonceng dihitung dari data yang ada. Keputusan lama hilang sendiri setelah 14 hari.
            $kabar = collect();
            $batasKabar = now()->subDays(14);

            if ($statusAkun === 'Ditolak') {
                $kabar->push(['kunci' => 'v' . $akun?->tanggal_verifikasi?->timestamp, 'waktu' => $akun?->tanggal_verifikasi, 'judul' => 'Verifikasi usaha ditolak', 'isi' => $akun?->catatan_verifikasi ?: 'Periksa lagi data profilmu.', 'url' => route('umkm.profil')]);
            } elseif (! $terkunci) {
                if ($akun->tanggal_verifikasi?->gte($batasKabar)) {
                    $kabar->push(['kunci' => 'v' . $akun->tanggal_verifikasi->timestamp, 'waktu' => $akun->tanggal_verifikasi, 'judul' => 'Usahamu sudah terverifikasi', 'isi' => 'Semua menu sekarang bisa dibuka.', 'url' => route('umkm.proposal.create')]);
                }

                foreach ($akun->proposals()->with('penawaran.investor')->get() as $proposalKabar) {
                    $tawaranKabar = $proposalKabar->penawaran->groupBy('status');
                    $diputus = $proposalKabar->penawaran->whereIn('status', ['disetujui_pemerintah', 'revisi_pemerintah', 'ditolak_pemerintah']);
                    $masuk = $tawaranKabar->get('menunggu', collect());

                    if ($masuk->isNotEmpty() && ! $tawaranKabar->hasAny(['dipilih_umkm', 'menunggu_pemerintah', 'disetujui_pemerintah'])) {
                        $kabar->push(['kunci' => 'm' . $masuk->max('id_penawaran'), 'waktu' => $masuk->max('created_at'), 'judul' => $masuk->count() . ' penawaran menunggu pilihanmu', 'isi' => $proposalKabar->judul, 'url' => route('umkm.penawaran.pilih', $proposalKabar->id_proposal)]);
                    }

                    foreach ($diputus as $putusan) {
                        if ($putusan->status !== 'revisi_pemerintah' && ! $putusan->ditinjau_pada?->gte($batasKabar)) {
                            continue;
                        }

                        [$judulKabar, $urlKabar] = match ($putusan->status) {
                            'disetujui_pemerintah' => ['Proposal disetujui pemerintah', route('umkm.inovasi.index') . '#proyek'],
                            'ditolak_pemerintah' => ['Proposal ditolak pemerintah', route('umkm.riwayat.show', $proposalKabar->id_proposal)],
                            default => ['Pemerintah minta revisi', route('umkm.proposal.revisi', $proposalKabar->id_proposal)],
                        };
                        $kabar->push(['kunci' => 'p' . $putusan->id_penawaran . $putusan->status, 'waktu' => $putusan->ditinjau_pada, 'judul' => $judulKabar, 'isi' => $proposalKabar->judul, 'url' => $urlKabar]);
                    }
                }
            }

            $kabar = $kabar->sortByDesc(fn ($k) => $k['waktu']?->timestamp ?? 0)->values();

            // Menu dengan 'gembok' baru bisa dibuka setelah usaha diverifikasi pemerintah
            $bingkai = [
                'peran' => 'umkm',
                'namaPeran' => 'Akun UMKM',
                'nama' => $namaAkun,
                'status' => $statusAkun,
                'kabar' => $kabar,
                'kabarKosong' => $statusAkun === 'Menunggu Verifikasi' ? 'Belum ada kabar. Hasil verifikasi usahamu nanti muncul di sini.' : 'Belum ada kabar baru.',
                'menu' => [
                    ['Dashboard', 'house-door', 'umkm.dashboard', ['umkm.dashboard']],
                    ['Profil Usaha', 'person', 'umkm.profil', ['umkm.profil*']],
                    ['Ajukan Proposal', 'file-earmark-plus', 'umkm.proposal.create', ['umkm.proposal.create'], 'gembok' => $terkunci],
                    ['Inovasi Saya', 'lightbulb', 'umkm.inovasi.index', ['umkm.proposal.revisi', 'umkm.inovasi.*', 'umkm.penawaran.*']],
                    ['Infografis Progres', 'bar-chart-line', 'umkm.infografis.index', ['umkm.infografis.*'], 'gembok' => $terkunci],
                    ['Riwayat Inovasi', 'clock', 'umkm.riwayat.index', ['umkm.riwayat.*'], 'gembok' => $terkunci],
                    ['Regulasi Usaha', 'file-earmark-text', 'umkm.regulasi.index', ['umkm.regulasi.*'], 'gembok' => $terkunci],
                ],
                'kartu' => $terkunci
                    ? ['ikon' => 'lock', 'teks' => 'Menu bergembok terbuka setelah usahamu diverifikasi.', 'aksi' => 'Cek data profil', 'url' => route('umkm.profil')]
                    : ['ikon' => 'send', 'teks' => 'Punya rencana baru? Investor bisa menawar begitu proposalmu masuk.', 'aksi' => 'Ajukan proposal', 'url' => route('umkm.proposal.create')],
            ];
        }
    @endphp

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-shell">

    {{-- SIDEBAR --}}
    <aside class="dashboard-sidebar" id="dashboardSidebar">

        <a href="{{ route($bingkai['peran'] . '.dashboard') }}" class="sidebar-brand">MitraUMKM <small>{{ $bingkai['namaPeran'] }}</small></a>

        <nav class="sidebar-menu" aria-label="Menu utama">
            @foreach ($bingkai['menu'] as $menu)
                @php $sedangDibuka = request()->routeIs(...$menu[3]); @endphp
                <a href="{{ route($menu[2]) }}" class="sidebar-link {{ $sedangDibuka ? 'active' : '' }}" @if ($sedangDibuka) aria-current="page" @endif>
                    <i class="bi bi-{{ $menu[1] }}" aria-hidden="true"></i>
                    <span>{{ $menu[0] }}</span>
                    @if ($menu['gembok'] ?? false)<i class="bi bi-lock terkunci" role="img" aria-label="Terbuka setelah akun terverifikasi"></i>@endif
                </a>
            @endforeach
        </nav>

        @isset($bingkai['kartu'])
            <a href="{{ $bingkai['kartu']['url'] }}" class="sidebar-kartu">
                <i class="bi bi-{{ $bingkai['kartu']['ikon'] }}" aria-hidden="true"></i>
                {{ $bingkai['kartu']['teks'] }}
                <strong>{{ $bingkai['kartu']['aksi'] }}</strong>
            </a>
        @endisset

        <div class="sidebar-bottom">
            @php $halamanProfil = \Illuminate\Support\Facades\Route::has($bingkai['peran'] . '.profil') ? route($bingkai['peran'] . '.profil') : null; @endphp
            <{!! $halamanProfil ? 'a href="' . e($halamanProfil) . '"' : 'div' !!} class="akun" title="{{ $bingkai['nama'] }}">
                <span class="akun-foto" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($bingkai['nama'], 0, 1)) }}</span>
                <span class="akun-teks">
                    <strong>{{ $bingkai['nama'] }}</strong>
                    @if (! $bingkai['status'])
                        <span class="akun-status petugas">{{ $bingkai['ketAkun'] }}</span>
                    @elseif ($bingkai['status'] === 'Ditolak')
                        <span class="akun-status ditolak"><i class="bi bi-x-circle" aria-hidden="true"></i> Verifikasi ditolak</span>
                    @elseif ($bingkai['status'] !== 'Terverifikasi')
                        <span class="akun-status"><i class="bi bi-hourglass" aria-hidden="true"></i> Menunggu verifikasi</span>
                    @else
                        <span class="akun-status sah"><i class="bi bi-patch-check" aria-hidden="true"></i> Terverifikasi</span>
                    @endif
                </span>
            </{{ $halamanProfil ? 'a' : 'div' }}>

            <form action="{{ route($bingkai['peran'] . '.logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>

    </aside>

    <div class="dashboard-main">

        <header class="dashboard-navbar">

            <div class="navbar-left">
                <button type="button"
                        class="mobile-menu-button"
                        id="mobileMenuButton"
                        aria-label="Buka menu"
                        aria-controls="dashboardSidebar"
                        aria-expanded="false">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>

                @hasSection('sapaan')
                    @yield('sapaan')
                @else
                    <a href="{{ route($bingkai['peran'] . '.dashboard') }}" class="navbar-title">MitraUMKM</a>
                @endif
            </div>

            <div class="navbar-kanan">
                @yield('navbar-aksi')

                <div class="dropdown">
                    <button type="button" class="lonceng" id="lonceng" data-bs-toggle="dropdown" aria-expanded="false"
                            data-akun="{{ ($bingkai['peran'] === 'umkm' ? '' : $bingkai['peran'] . '-') . session('auth_id', session('auth_username')) }}" data-kabar="{{ $bingkai['kabar']->pluck('kunci')->join(',') }}"
                            aria-label="Pemberitahuan, {{ $bingkai['kabar']->count() }} kabar" title="Pemberitahuan">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        <span class="titik" hidden></span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end menu-lonceng">
                        <h2>Pemberitahuan</h2>
                        @forelse ($bingkai['kabar'] as $item)
                            <a href="{{ $item['url'] }}">
                                <strong>{{ $item['judul'] }}</strong>
                                {{ $item['isi'] }}
                                @if ($item['waktu'])
                                    <small>{{ $item['waktu']->locale('id')->diffForHumans() }}</small>
                                @endif
                            </a>
                        @empty
                            <p>{{ $bingkai['kabarKosong'] }}</p>
                        @endforelse
                    </div>
                </div>

                <button type="button" class="tombol-tampilan" id="tombolTampilan" aria-label="Ganti ke mode terang" title="Ganti ke mode terang">
                    <i class="bi bi-sun" aria-hidden="true"></i>
                </button>
            </div>

        </header>

        <main class="dashboard-content" id="kontenUtama" tabindex="-1">
            @yield('content')
        </main>

    </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const tombolTampilan = document.getElementById('tombolTampilan');

        function tulisTombolTampilan() {
            const gelap = document.documentElement.dataset.bsTheme === 'dark';
            const teks = gelap ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';

            tombolTampilan.setAttribute('aria-label', teks);
            tombolTampilan.title = teks;
            tombolTampilan.firstElementChild.className = gelap ? 'bi bi-sun' : 'bi bi-moon';
        }

        tombolTampilan.addEventListener('click', function () {
            const gelap = document.documentElement.dataset.bsTheme !== 'dark';

            document.documentElement.dataset.bsTheme = gelap ? 'dark' : 'light';
            tulisTombolTampilan();

            try {
                localStorage.setItem('tampilan', gelap ? 'gelap' : 'terang');
            } catch (error) {}
        });

        tulisTombolTampilan();

        // Titik lonceng menyala kalau ada kabar yang belum pernah dibuka di browser ini
        const lonceng = document.getElementById('lonceng');
        const titikLonceng = lonceng.querySelector('.titik');
        const kunciLonceng = 'kabarDibaca' + lonceng.dataset.akun;
        const isiLonceng = lonceng.dataset.kabar.split(',').filter(Boolean);
        let kabarDibaca = [];

        try {
            kabarDibaca = (localStorage.getItem(kunciLonceng) || '').split(',');
        } catch (error) {}

        const kabarBaru = isiLonceng.filter((kunci) => !kabarDibaca.includes(kunci)).length;

        if (kabarBaru > 0) {
            titikLonceng.hidden = false;
            lonceng.setAttribute('aria-label', 'Pemberitahuan, ' + kabarBaru + ' kabar baru');
        }

        lonceng.addEventListener('shown.bs.dropdown', function () {
            titikLonceng.hidden = true;
            lonceng.setAttribute('aria-label', 'Pemberitahuan, ' + isiLonceng.length + ' kabar');

            try {
                localStorage.setItem(kunciLonceng, isiLonceng.join(','));
            } catch (error) {}
        });

        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const dashboardSidebar = document.getElementById('dashboardSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function aturSidebar(terbuka) {
            dashboardSidebar.classList.toggle('show', terbuka);
            sidebarOverlay.classList.toggle('show', terbuka);
            mobileMenuButton.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        }

        mobileMenuButton.addEventListener('click', function () {
            aturSidebar(!dashboardSidebar.classList.contains('show'));
        });

        sidebarOverlay.addEventListener('click', function () {
            aturSidebar(false);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && dashboardSidebar.classList.contains('show')) {
                aturSidebar(false);
                mobileMenuButton.focus();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
