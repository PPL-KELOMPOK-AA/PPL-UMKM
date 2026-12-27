<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MitraUMKM')</title>
    <script>
        // Ikut pilihan tampilan yang sama dengan halaman dalam, bawaannya gelap
        document.documentElement.dataset.bsTheme = 'dark';

        try {
            if (localStorage.getItem('tampilan') === 'terang') {
                document.documentElement.dataset.bsTheme = 'light';
            }
        } catch (error) {}
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            --latar: #ffffff;
            --teks: #102037;
            --redup: #4a5769;
            --kontrol: #6f8097;
            --isian: #ffffff;
            --tab: #e8edf4;
            --terpilih: #ffffff;
            --aksen: #35588a;
            --tombol: #102037;
            --tombol-hover: #243f65;
            --di-tombol: #ffffff;
            --merah: #9b1c1c;
            --merah-soft: #fde8e8;
            --hijau: #25663e;
            --hijau-soft: #e8f6ed;
            --panel: #274770;
            --motif: #30547f;
            --kelopak: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 88 88'%3E%3Cellipse cx='22' cy='22' rx='11' ry='26' transform='rotate(-45 22 22)'/%3E%3Cellipse cx='66' cy='22' rx='11' ry='26' transform='rotate(45 66 22)'/%3E%3Cellipse cx='22' cy='66' rx='11' ry='26' transform='rotate(45 22 66)'/%3E%3Cellipse cx='66' cy='66' rx='11' ry='26' transform='rotate(-45 66 66)'/%3E%3C/svg%3E");
        }

        :root[data-bs-theme='dark'] {
            color-scheme: dark;
            --latar: #09090b;
            --teks: #f3f4f6;
            --redup: #a3a5af;
            --kontrol: #777984;
            --isian: #17171b;
            --tab: #1b1b20;
            --terpilih: #263449;
            --aksen: #a9c8f5;
            --tombol: #a9c8f5;
            --tombol-hover: #c3d9f9;
            --di-tombol: #0b1626;
            --merah: #f59aa8;
            --merah-soft: #38212a;
            --hijau: #9fdcae;
            --hijau-soft: #1f3025;
            --panel: #14294c;
            --motif: #1c3661;
        }

        /* Tempat scrollbar selalu disediakan supaya isi tidak bergeser antarhalaman */
        html {
            scrollbar-gutter: stable;
        }

        body.bg-light {
            margin: 0;
            background: var(--latar) !important;
            color: var(--teks);
            font-family: 'Manrope', 'Manrope Sementara', sans-serif;
            font-size: 15px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        :focus-visible {
            outline: 3px solid var(--aksen);
            outline-offset: 2px;
        }

        /* Panel di kiri, form di kanan */
        .masuk {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(440px, 1fr);
            align-items: start;
            padding: 14px;
        }

        .masuk.lebar {
            grid-template-columns: minmax(0, 1fr) minmax(520px, 1.15fr);
        }

        .sisi-form {
            min-height: calc(100vh - 28px);
            min-height: calc(100dvh - 28px);
            position: relative;
            grid-row: 1;
            grid-column: 2;
            display: grid;
            padding: 88px 40px 24px 64px;
        }

        .merek {
            position: absolute;
            top: 22px;
            left: 64px;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.035em;
        }

        .tombol-tampilan {
            width: 44px;
            height: 44px;
            position: absolute;
            top: 14px;
            right: 26px;
            border: 1px solid var(--kontrol);
            border-radius: 50%;
            background: var(--latar);
            color: var(--teks);
            font-size: 20px;
        }

        .isi {
            width: 100%;
            max-width: 384px;
            margin: auto 0;
        }

        .lebar .isi {
            max-width: 540px;
        }

        .isi h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 600;
            letter-spacing: -0.03em;
            line-height: 1.2;
            text-align: center;
        }

        /* Pilihan akun: satu jalur berisi tiga peran, alasnya bergeser ke yang terpilih */
        .peran {
            position: relative;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin: 16px 0 22px;
            padding: 4px;
            border-radius: 18px;
            background: var(--tab);
        }

        .peran::before {
            content: '';
            width: calc((100% - 8px) / 3);
            position: absolute;
            top: 4px;
            bottom: 4px;
            left: 4px;
            border: 1px solid var(--aksen);
            border-radius: 14px;
            background: var(--terpilih);
            transition: transform 0.2s ease-out;
        }

        .peran:has(a:nth-child(2).aktif)::before {
            transform: translateX(100%);
        }

        .peran:has(a:nth-child(3).aktif)::before {
            transform: translateX(200%);
        }

        .peran a {
            min-height: 46px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: var(--redup);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .peran a:hover {
            color: var(--teks);
        }

        .peran a.aktif {
            color: var(--aksen);
        }

        /* Halaman daftar cuma punya dua pilihan */
        .peran.dua {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .peran.dua::before {
            width: calc((100% - 8px) / 2);
        }

        @media (prefers-reduced-motion: reduce) {
            .peran::before {
                transition: none;
            }
        }

        .bagian {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 16px;
            margin: 0;
            padding: 0;
            border: 0;
        }

        .bagian + .bagian {
            margin-top: 14px;
        }

        .bagian legend {
            float: none;
            margin: 0 0 12px;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .bagian .penuh {
            grid-column: 1 / -1;
        }

        .kolom {
            margin-bottom: 16px;
        }

        .kolom .form-label {
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
        }

        .kolom .form-control,
        .kolom .form-select {
            height: 48px;
            padding: 0 18px;
            border: 1px solid var(--kontrol);
            border-radius: 18px;
            background-color: var(--isian);
            color: var(--teks);
            font-size: 15px;
            box-shadow: none;
        }

        .kolom .form-control::placeholder {
            color: var(--redup);
            opacity: 1;
        }

        .kolom .form-control:focus,
        .kolom .form-select:focus {
            border-color: var(--aksen);
            outline: 2px solid var(--aksen);
            outline-offset: 0;
        }

        .kolom .is-invalid {
            border-color: var(--merah);
        }

        .kolom .invalid-feedback {
            color: var(--merah);
            font-size: 13px;
            font-weight: 600;
        }

        /* Password dengan tombol mata */
        .sandi {
            position: relative;
        }

        .kolom .sandi .form-control {
            padding-right: 52px;
            background-image: none;
        }

        .sandi input::-ms-reveal {
            display: none;
        }

        .sandi:has(.is-invalid) + .invalid-feedback {
            display: block;
        }

        .tombol-mata {
            width: 44px;
            height: 44px;
            position: absolute;
            top: 2px;
            right: 4px;
            border: 0;
            border-radius: 16px;
            background: transparent;
            color: var(--redup);
            font-size: 19px;
        }

        .tombol-mata:hover {
            color: var(--teks);
        }

        .petunjuk {
            display: block;
            margin-top: 4px;
            color: var(--redup);
            font-size: 13px;
        }

        .tombol-masuk {
            width: 100%;
            min-height: 50px;
            margin-top: 6px;
            border: 0;
            border-radius: 25px;
            background: var(--tombol);
            color: var(--di-tombol);
            font-weight: 700;
        }

        .tombol-masuk:hover {
            background: var(--tombol-hover);
        }

        .pesan {
            margin: 0 0 16px;
            padding: 12px 16px;
            border-radius: 18px;
            background: var(--merah-soft);
            color: var(--merah);
            font-size: 14px;
            font-weight: 500;
        }

        .pesan.sukses {
            background: var(--hijau-soft);
            color: var(--hijau);
        }

        .daftar {
            margin: 18px 0 0;
            color: var(--redup);
            font-size: 14px;
            text-align: center;
        }

        .daftar a {
            color: var(--aksen);
            font-weight: 700;
            text-underline-offset: 3px;
        }

        /* Panel biru dengan kelopak kawung besar yang terpotong tepinya */
        .panel {
            height: calc(100vh - 28px);
            min-height: 440px;
            position: sticky;
            top: 14px;
            grid-row: 1;
            grid-column: 1;
            min-width: 0;
            overflow: hidden;
            border-radius: 32px;
            background: var(--panel);
        }

        .panel::before,
        .panel::after {
            content: '';
            width: 640px;
            height: 640px;
            position: absolute;
            background: var(--motif);
            -webkit-mask: var(--kelopak) 0 0 / 640px 640px;
            mask: var(--kelopak) 0 0 / 640px 640px;
        }

        .panel::before {
            top: -190px;
            right: -210px;
        }

        .panel::after {
            bottom: -330px;
            left: -300px;
        }

        @media (max-width: 991.98px) {
            .masuk,
            .masuk.lebar {
                grid-template-columns: minmax(0, 1fr);
                padding: 0;
            }

            .sisi-form {
                min-height: 0;
                grid-column: 1;
                padding: 96px 20px 32px;
            }

            .merek {
                left: 20px;
            }

            .tombol-tampilan {
                right: 20px;
            }

            .isi,
            .lebar .isi {
                max-width: 480px;
                margin: 0 auto;
            }

            .panel {
                display: none;
            }
        }

        @media (max-width: 479.98px) {
            .bagian {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (min-width: 992px) and (max-height: 640px) {
            .sisi-form {
                padding-top: 64px;
                padding-bottom: 8px;
            }

            .lebar .sisi-form {
                padding-top: 88px;
                padding-bottom: 24px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light">

    <div class="masuk @yield('ukuran')">
        <main class="sisi-form">
            <div class="merek">MitraUMKM</div>

            <button type="button" class="tombol-tampilan" id="tombolTampilan" aria-label="Ganti ke mode terang" title="Ganti ke mode terang">
                <i class="bi bi-sun" aria-hidden="true"></i>
            </button>

            <div class="isi">
                @yield('content')
            </div>
        </main>

        @yield('panel')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const akar = document.documentElement;
            const tombol = document.getElementById('tombolTampilan');

            function tulisTombol() {
                const gelap = akar.dataset.bsTheme === 'dark';
                const teks = gelap ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';

                tombol.setAttribute('aria-label', teks);
                tombol.title = teks;
                tombol.firstElementChild.className = gelap ? 'bi bi-sun' : 'bi bi-moon';
            }

            tombol.addEventListener('click', function () {
                const gelap = akar.dataset.bsTheme !== 'dark';
                akar.dataset.bsTheme = gelap ? 'dark' : 'light';
                tulisTombol();

                try {
                    localStorage.setItem('tampilan', gelap ? 'gelap' : 'terang');
                } catch (error) {}
            });

            tulisTombol();
        })();

        // Tombol mata: lihat atau sembunyikan password
        document.querySelectorAll('.tombol-mata').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const isian = tombol.previousElementSibling;
                const lihat = isian.type === 'password';
                const teks = tombol.title.replace(/^\S+/, lihat ? 'Sembunyikan' : 'Tampilkan');

                isian.type = lihat ? 'text' : 'password';
                tombol.setAttribute('aria-label', teks);
                tombol.title = teks;
                tombol.firstElementChild.className = lihat ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
