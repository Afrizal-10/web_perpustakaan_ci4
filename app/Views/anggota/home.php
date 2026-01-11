<?= $this->extend('layout/AnggotaLayout') ?>

<?= $this->section('hero') ?>
<?= $this->include('partials/hero', [
    'title' => 'Perpustakaan Digital',
    'subtitle' => 'Sistem perpustakaan modern untuk memudahkan akses informasi dan pengetahuan'
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 py-12 space-y-16">

    <!-- Tentang Perpustakaan -->
    <section class="text-center max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Tentang Perpustakaan
        </h2>

        <p class="text-gray-600 leading-relaxed">
            Perpustakaan Digital ini merupakan sistem informasi yang dirancang
            untuk membantu anggota dalam mengakses, meminjam, dan mengelola
            koleksi buku secara efisien. Sistem ini mendukung proses peminjaman
            dan pengembalian buku secara terstruktur, transparan, serta mudah
            digunakan oleh pengguna.
        </p>
    </section>

    <!-- Visi Misi -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- VISI -->
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-xl font-semibold text-indigo-600 mb-3">
                Visi
            </h3>

            <p class="text-gray-600 leading-relaxed">
                Menjadi perpustakaan digital yang inovatif dan terpercaya
                dalam mendukung kegiatan pembelajaran serta meningkatkan
                minat baca melalui pemanfaatan teknologi informasi.
            </p>
        </div>

        <!-- MISI -->
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-xl font-semibold text-indigo-600 mb-3">
                Misi
            </h3>

            <ul class="list-disc list-inside text-gray-600 space-y-2">
                <li>Menyediakan sistem peminjaman buku yang mudah dan cepat</li>
                <li>Mengelola data perpustakaan secara terstruktur dan aman</li>
                <li>Meningkatkan kualitas layanan perpustakaan berbasis digital</li>
                <li>Mendukung proses belajar melalui akses informasi yang luas</li>
            </ul>
        </div>

    </section>

</div>

<?= $this->include('components/profileModal', ['anggota' => $anggota]) ?>


<?= $this->endSection() ?>
