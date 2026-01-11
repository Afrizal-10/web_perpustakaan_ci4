<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="clipboard-check" class="w-6 h-6"></i>
            Kelola Pengembalian
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Daftar riwayat pengembalian buku perpustakaan
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
    <table class="min-w-full border-collapse">
        <thead class="bg-gray-50 border-b">
            <tr class="text-left text-sm font-semibold text-gray-600">
                <th class="px-6 py-4">No</th>
                <th class="px-6 py-4">Nama Anggota</th>
                <th class="px-6 py-4">Judul Buku</th>
                <th class="px-6 py-4">Tgl Kembali</th>
                <th class="px-6 py-4">Tgl Dikembalikan</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y text-sm text-gray-700">
            <?php if (empty($pengembalian)): ?>
                <tr>
                    <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                        Data pengembalian belum tersedia
                    </td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($pengembalian as $row): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4"><?= $no++ ?></td>
                        <td class="px-6 py-4 font-medium"><?= esc($row['nama_anggota']) ?></td>
                        <td class="px-6 py-4"><?= esc($row['judul']) ?></td>
                        <td class="px-6 py-4"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                        <td class="px-6 py-4"><?= date('d/m/Y', strtotime($row['tgl_pengembalian'])) ?></td>
                        <td class="px-6 py-4 flex items-center text-center justify-center">
                            <?php if ($row['status'] == 'tepat'): ?>
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold uppercase">
                                    Tepat Waktu
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold uppercase">
                                    Telat
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex gap-2">
                                <!-- Tombol Hapus -->
                                <a href="/admin/pengembalian/delete/<?= $row['id_pengembalian'] ?>"
                                   onclick="return confirm('Yakin ingin menghapus pengembalian ini?')"
                                   class="flex items-center gap-1 bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200 transition text-sm">
                                    <i data-lucide="trash" class="w-4 h-4"></i>Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>
