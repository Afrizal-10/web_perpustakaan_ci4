<?= $this->extend('layout/AnggotaLayout') ?>

<?= $this->section('hero') ?>
<?= $this->include('partials/hero', [
    'title' => 'Kontak Perpustakaan',
    'subtitle' => 'Hubungi kami untuk informasi, saran, atau pertanyaan lainnya'
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="space-y-16">

    <!-- DESKRIPSI -->
    <div class="text-center max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Hubungi Kami
        </h2>
        <p class="text-gray-600 leading-relaxed">
            Jika Anda memiliki pertanyaan, saran, atau membutuhkan bantuan terkait
            layanan perpustakaan, silakan hubungi kami melalui informasi di bawah ini.
        </p>
    </div>

    <!-- INFO KONTAK -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <i data-lucide="map-pin" class="w-8 h-8 text-indigo-600 mx-auto mb-3"></i>
            <h4 class="font-semibold text-lg mb-1">Alamat</h4>
            <p class="text-sm text-gray-600">
                Jl. Pendidikan No. 10<br>
                Kota Contoh, Indonesia
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center">
            <i data-lucide="mail" class="w-8 h-8 text-indigo-600 mx-auto mb-3"></i>
            <h4 class="font-semibold text-lg mb-1">Email</h4>
            <p class="text-sm text-gray-600">
                perpustakaan@example.com
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center">
            <i data-lucide="phone" class="w-8 h-8 text-indigo-600 mx-auto mb-3"></i>
            <h4 class="font-semibold text-lg mb-1">Telepon</h4>
            <p class="text-sm text-gray-600">
                (021) 1234 5678
            </p>
        </div>
    </div>

    <!-- FORM KONTAK -->
    <div class="flex justify-center">
        <div class="bg-white rounded-2xl shadow p-8 w-full max-w-2xl">

            <h3 class="text-xl font-semibold text-gray-800 mb-6 text-center">
                Kirim Pesan
            </h3>

            <!-- FLASH MESSAGE -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-xl">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('anggota/pesan/kirim') ?>" method="post" class="space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" name="nama_lengkap" required
                           class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200 focus:outline-none"
                           placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        NPM
                    </label>
                    <input type="text" name="npm" required
                           class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200 focus:outline-none"
                           placeholder="Masukkan NPM">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email
                    </label>
                    <input type="email" name="email" required
                           class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200 focus:outline-none"
                           placeholder="Masukkan email">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Pesan
                    </label>
                    <textarea name="pesan" rows="4" required
                              class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200 focus:outline-none"
                              placeholder="Tulis pesan Anda"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg font-medium transition">
                    Kirim Pesan
                </button>
            </form>

        </div>
    </div>

</div>

<!-- LUCIDE -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>
