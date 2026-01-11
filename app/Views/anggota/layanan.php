<?= $this->extend('layout/AnggotaLayout') ?>

<?= $this->section('hero') ?>
<?= $this->include('partials/hero', [
    'title' => 'Layanan Perpustakaan',
    'subtitle' => 'Berbagai fasilitas dan layanan untuk mendukung kegiatan membaca dan belajar Anda'
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="space-y-14">

    <!-- PENJELASAN UMUM -->
    <div class="text-center max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Layanan yang Kami Sediakan
        </h2>
        <p class="text-gray-600 leading-relaxed">
            Perpustakaan kami menyediakan berbagai layanan untuk mendukung kebutuhan
            literasi, pembelajaran, dan pengembangan pengetahuan bagi seluruh anggota.
        </p>
    </div>

    <!-- FASILITAS -->
    <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-6">
            Fasilitas Perpustakaan
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <i data-lucide="book-open" class="w-8 h-8 text-indigo-600 mx-auto mb-3"></i>
                <h4 class="font-semibold text-lg mb-2">Koleksi Buku Lengkap</h4>
                <p class="text-gray-600 text-sm">
                    Tersedia berbagai jenis buku mulai dari pendidikan, teknologi,
                    novel, hingga referensi akademik.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 text-center">
                <i data-lucide="monitor" class="w-8 h-8 text-indigo-600 mx-auto mb-3"></i>
                <h4 class="font-semibold text-lg mb-2">Akses Digital</h4>
                <p class="text-gray-600 text-sm">
                    Akses katalog buku secara online dan kemudahan peminjaman
                    melalui sistem perpustakaan digital.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 text-center">
                <i data-lucide="armchair" class="w-8 h-8 text-indigo-600 mx-auto mb-3"></i>
                <h4 class="font-semibold text-lg mb-2">Ruang Baca Nyaman</h4>
                <p class="text-gray-600 text-sm">
                    Ruang baca yang tenang dan nyaman untuk mendukung aktivitas belajar
                    dan membaca.
                </p>
            </div>
        </div>
    </div>

    <!-- JAM OPERASIONAL -->
    <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-6 text-center">
            Jam Operasional
        </h3>

        <div class="flex justify-center">
            <div class="bg-white rounded-xl shadow p-6 max-w-xl w-full">
                <ul class="space-y-3 text-gray-700">
                    <li class="flex justify-between">
                        <span>Senin – Jumat</span>
                        <span class="font-medium">08.00 – 16.00</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Sabtu</span>
                        <span class="font-medium">08.00 – 12.00</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Minggu & Libur Nasional</span>
                        <span class="font-medium text-red-500">Tutup</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ALUR LAYANAN -->
    <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-6">
            Alur Peminjaman Buku
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow p-5 text-center">
                <i data-lucide="search" class="w-7 h-7 text-indigo-600 mx-auto mb-2"></i>
                <p class="font-medium">Cari Buku</p>
                <p class="text-sm text-gray-600 mt-1">
                    Telusuri koleksi buku yang tersedia.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-5 text-center">
                <i data-lucide="book" class="w-7 h-7 text-indigo-600 mx-auto mb-2"></i>
                <p class="font-medium">Lihat Detail</p>
                <p class="text-sm text-gray-600 mt-1">
                    Baca informasi lengkap buku.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-5 text-center">
                <i data-lucide="clipboard-check" class="w-7 h-7 text-indigo-600 mx-auto mb-2"></i>
                <p class="font-medium">Pinjam Buku</p>
                <p class="text-sm text-gray-600 mt-1">
                    Ajukan peminjaman melalui sistem.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-5 text-center">
                <i data-lucide="rotate-ccw" class="w-7 h-7 text-indigo-600 mx-auto mb-2"></i>
                <p class="font-medium">Kembalikan Tepat Waktu</p>
                <p class="text-sm text-gray-600 mt-1">
                    Hindari denda dengan pengembalian tepat waktu.
                </p>
            </div>
        </div>
    </div>

</div>

<!-- LUCIDE -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>
