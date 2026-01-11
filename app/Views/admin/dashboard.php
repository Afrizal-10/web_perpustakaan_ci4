<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-sm text-gray-500">Total Buku</h2>
        <p class="text-3xl font-bold mt-2"><?= $totalBuku ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-sm text-gray-500">Total Anggota</h2>
        <p class="text-3xl font-bold mt-2"><?= $totalAnggota ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-sm text-gray-500">Buku Dipinjam</h2>
        <p class="text-3xl font-bold mt-2"><?= $bukuDipinjam ?></p>
    </div>
</div>

<div class="mt-10 bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-semibold mb-4">Selamat Datang 👋</h2>
    <p class="text-gray-600">
        Halo <strong><?= session('nama') ?></strong>,  
        kamu login sebagai <strong><?= session('role') ?></strong>.
    </p>
</div>

<?= $this->endSection() ?>
