<?= $this->extend('layout/AnggotaLayout') ?>

<?= $this->section('hero') ?>
<?= $this->include('partials/hero', [
    'title' => 'Riwayat Peminjaman',
    'subtitle' => 'Daftar buku yang pernah dan sedang kamu pinjam'
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto py-10 px-4">

    <!-- JUDUL -->
    <h3 class="text-xl font-semibold text-gray-800 mb-6">
        Berikut riwayat peminjaman Anda,
        <span class="text-blue-600">
            <?= esc(session()->get('nama')) ?>
        </span>
    </h3>

<?php if (empty($riwayat)): ?>
    <div class="text-center text-gray-500 py-24">
        <i data-lucide="book-open" class="mx-auto mb-4 w-12 h-12"></i>
        <p class="text-lg font-semibold">Belum ada riwayat peminjaman</p>
        <p class="text-sm mt-1">Silakan pinjam buku terlebih dahulu</p>
    </div>
<?php else: ?>

<div class="space-y-6">

<?php foreach ($riwayat as $item): ?>

<?php
    $statusProses = empty($item['tgl_pengembalian']) ? 'dipinjam' : 'dikembalikan';

    $statusWaktu = null;
    $telatHari   = 0;
    $totalDenda  = 0;
    $dendaPerHari = 2000;

    if ($statusProses === 'dikembalikan') {
        $tglKembali   = new DateTime($item['tanggal_kembali']);
        $tglDikembali = new DateTime($item['tgl_pengembalian']);

        if ($tglDikembali <= $tglKembali) {
            $statusWaktu = 'tepat';
        } else {
            $statusWaktu = 'telat';
            $telatHari   = $tglKembali->diff($tglDikembali)->days;
            $totalDenda  = $telatHari * $dendaPerHari;
        }
    }

    $canDelete =
        $statusProses === 'dikembalikan'
        && ($item['status_denda'] ?? 'lunas') === 'lunas';
?>

<!-- CARD -->
<div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-5 flex gap-5 items-start">

    <!-- COVER -->
    <img
        src="<?= base_url('uploads/cover/' . ($item['cover'] ?? 'default.jpg')) ?>"
        class="w-20 h-28 object-cover rounded-xl shadow-sm">

    <!-- KONTEN -->
    <div class="flex-1">
        <h4 class="font-semibold text-gray-800 text-lg">
            <?= esc($item['judul']) ?>
        </h4>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 text-sm text-gray-600">
            <p class="flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                Pinjam: <?= date('d M Y', strtotime($item['tanggal_pinjam'])) ?>
            </p>
            <p class="flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4"></i>
                Batas: <?= date('d M Y', strtotime($item['tanggal_kembali'])) ?>
            </p>
            <p class="flex items-center gap-2">
                <i data-lucide="layers" class="w-4 h-4"></i>
                Jumlah: <?= $item['jumlah_pinjam'] ?> buku
            </p>
        </div>

        <!-- STATUS -->
        <div class="mt-4 flex flex-wrap gap-2">

            <?php if ($statusProses === 'dipinjam'): ?>
                <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700 flex items-center gap-2">
                    <i data-lucide="book-open" class="w-4 h-4"></i>
                    Dipinjam
                </span>
            <?php else: ?>
                <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-700 flex items-center gap-2">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    Dikembalikan
                </span>
            <?php endif; ?>

            <?php if ($statusWaktu === 'tepat'): ?>
                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    Tepat waktu
                </span>
            <?php endif; ?>

            <?php if ($statusWaktu === 'telat'): ?>
                <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700 flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    Telat <?= $telatHari ?> hari
                </span>

                <span class="px-3 py-1 text-xs rounded-full bg-red-50 text-red-600 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                    Rp <?= number_format($totalDenda, 0, ',', '.') ?>
                </span>

                <?php if (($item['status_denda'] ?? 'lunas') === 'lunas'): ?>
                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 flex items-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        Lunas
                    </span>
                <?php else: ?>
                    <span class="px-3 py-1 text-xs rounded-full bg-orange-100 text-orange-700 flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        Belum bayar
                    </span>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>

    <!-- ACTION -->
    <div class="flex flex-col gap-2">
        <button
            onclick="openDetailBuku(<?= $item['id_peminjaman'] ?>)"
            class="flex items-center gap-2 text-sm px-4 py-2 rounded-lg border hover:bg-gray-100 transition">
            <i data-lucide="eye" class="w-4 h-4"></i>
            Detail
        </button>

        <?php if ($canDelete): ?>
            <button
                onclick="hapusRiwayat(<?= $item['id_peminjaman'] ?>)"
                class="flex items-center gap-2 text-sm px-4 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 transition">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Hapus
            </button>
        <?php endif; ?>
    </div>
</div>

<?php endforeach; ?>
</div>
<?php endif; ?>
</div>

<!-- MODAL DETAIL -->
<?= $this->include('components/modalDetailRiwayat') ?>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
lucide.createIcons();

function hapusRiwayat(id) {
    if (!confirm('Hapus riwayat peminjaman ini?')) return;

    fetch(`<?= base_url('anggota/riwayat/hapus/') ?>${id}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message ?? 'Gagal menghapus data');
        }
    })
    .catch(() => alert('Terjadi kesalahan'));
}
</script>

<?= $this->endSection() ?>
