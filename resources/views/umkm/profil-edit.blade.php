{{-- Isi form halaman profil, dipanggil dari umkm/profil --}}
<div class="tumpuk">
    <section class="kartu">
        <h2>Data Usaha</h2>
        <p>Pemerintah mengecek data ini saat verifikasi.</p>

        @if ($status === 'Ditolak')
            <p class="kotak-catatan">
                <strong>Verifikasi ditolak.</strong>
                Alasan: {{ $umkm->catatan_verifikasi ?: 'tidak ada catatan.' }}
                Perbaiki lalu simpan, profilmu otomatis diajukan ulang.
            </p>
        @endif

        <form action="{{ route('umkm.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="isian">
                <div class="penuh">
                    <label for="nama_usaha" class="form-label">Nama Usaha</label>
                    <input type="text" id="nama_usaha" name="nama_usaha" class="form-control @error('nama_usaha') is-invalid @enderror" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" maxlength="255" required @error('nama_usaha') aria-invalid="true" aria-describedby="nama_usaha-salah" @enderror>
                    @error('nama_usaha')
                        <p class="salah" id="nama_usaha-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <label for="bidang_usaha" class="form-label">Bidang Usaha</label>
                    <input type="text" id="bidang_usaha" name="bidang_usaha" class="form-control @error('bidang_usaha') is-invalid @enderror" value="{{ old('bidang_usaha', $umkm->bidang_usaha) }}" maxlength="255" required @error('bidang_usaha') aria-invalid="true" aria-describedby="bidang_usaha-salah" @enderror>
                    @error('bidang_usaha')
                        <p class="salah" id="bidang_usaha-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <label for="nib" class="form-label">Nomor Induk Berusaha (NIB)</label>
                    <input type="text" id="nib" name="NIB" class="form-control @error('NIB') is-invalid @enderror" value="{{ old('NIB', $umkm->NIB) }}" inputmode="numeric" maxlength="13" required @error('NIB') aria-invalid="true" aria-describedby="nib-salah" @else aria-describedby="nib-bantuan" @enderror>
                    <p class="bantuan" id="nib-bantuan">13 angka, tertera di dokumen NIB dari OSS.</p>
                    @error('NIB')
                        <p class="salah" id="nib-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" maxlength="255" required @error('alamat') aria-invalid="true" aria-describedby="alamat-salah" @enderror>{{ old('alamat', $umkm->alamat) }}</textarea>
                    @error('alamat')
                        <p class="salah" id="alamat-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <p class="form-label">Status Verifikasi</p>
                    <span class="status-badge {{ $jenisStatus }}">{{ $status }}</span>
                    <p class="bantuan">{{ $arti }}</p>
                </div>
            </div>

            <div class="baris-tombol">
                <a href="{{ route('umkm.dashboard') }}" class="btn-dashboard btn-dashboard-outline">Kembali</a>
                <button type="submit" class="btn-dashboard">Simpan Perubahan</button>
            </div>
        </form>
    </section>

    <section class="kartu">
        <h2>Keamanan Akun</h2>
        <p>Ganti username atau password. Dua-duanya butuh password lama.</p>

        <form action="{{ route('umkm.akun.update') }}" method="POST">
            @csrf

            <div class="isian">
                <div class="penuh">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $umkm->username) }}" maxlength="255" autocomplete="username" autocapitalize="none" required @error('username') aria-invalid="true" aria-describedby="username-salah" @enderror>
                    @error('username')
                        <p class="salah" id="username-salah">{{ $message }}</p>
                    @enderror
                </div>
                <h3 class="penuh judul-password">Ganti Password</h3>
                <div class="penuh">
                    <label for="password_baru" class="form-label">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru" class="form-control @error('password_baru') is-invalid @enderror" minlength="8" autocomplete="new-password" @error('password_baru') aria-invalid="true" aria-describedby="password_baru-salah" @else aria-describedby="password_baru-bantuan" @enderror>
                    <p class="bantuan" id="password_baru-bantuan">Minimal 8 karakter. Kosongkan kalau tidak mau ganti password.</p>
                    @error('password_baru')
                        <p class="salah" id="password_baru-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh">
                    <label for="password_baru_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" class="form-control @error('password_baru_confirmation') is-invalid @enderror" minlength="8" autocomplete="new-password" @error('password_baru_confirmation') aria-invalid="true" aria-describedby="password_baru_confirmation-salah" @enderror>
                    @error('password_baru_confirmation')
                        <p class="salah" id="password_baru_confirmation-salah">{{ $message }}</p>
                    @enderror
                </div>
                <div class="penuh pemisah">
                    <label for="password_lama" class="form-label">Password Lama</label>
                    <input type="password" id="password_lama" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror" autocomplete="current-password" required @error('password_lama') aria-invalid="true" aria-describedby="password_lama-salah" @else aria-describedby="password_lama-bantuan" @enderror>
                    <p class="bantuan" id="password_lama-bantuan">Wajib diisi untuk menyimpan perubahan di bagian ini.</p>
                    @error('password_lama')
                        <p class="salah" id="password_lama-salah">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="baris-tombol">
                <button type="submit" class="btn-dashboard">Simpan Akun</button>
            </div>
        </form>
    </section>
</div>
