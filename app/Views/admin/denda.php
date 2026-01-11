<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="dollar-sign" class="w-6 h-6"></i>
            Kelola Denda
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Daftar denda keterlambatan peminjaman buku
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
    <table class="min-w-full border-collapse">
        <thead class="bg-gray-50 border-b">
            <tr class="text-left text-sm font-semibold text-gray-600">
                <th class="px-6 py-4">No</th>
                <th class="px-6 py-4">Nama Anggota</th>
                <th class="px-6 py-4">Telat (hari)</th>
                <th class="px-6 py-4">Jumlah Denda</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y text-sm text-gray-700">
            <?php if (empty($denda)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-6 text-center text-gray-500">
                        Data denda belum tersedia
                    </td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($denda as $row): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4"><?= $no++ ?></td>
                        <td class="px-6 py-4 font-medium"><?= esc($row['nama']) ?></td>
                        <td class="px-6 py-4"><?= esc($row['telat']) ?></td>
                        <td class="px-6 py-4">Rp <?= number_format($row['jumlah_denda'], 0, ',', '.') ?></td>
                        <td class="px-6 py-4">
                            <?php if ($row['status'] == 'belum_bayar'): ?>
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold uppercase">
                                    Belum Bayar
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold uppercase">
                                    Lunas
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <?php if ($row['status'] == 'belum_bayar'): ?>
                                    <a href="/admin/denda/bayar/<?= $row['id_denda'] ?>"
                                       onclick="return confirm('Tandai denda ini sudah dibayar?')"
                                       class="flex items-center gap-1 bg-green-100 text-green-700 px-3 py-1 rounded-lg hover:bg-green-200 transition text-sm">
                                        <i data-lucide="check-circle" class="w-4 h-4"></i>Bayar
                                    </a>
                                <?php endif; ?>
                                <a href="/admin/denda/delete/<?= $row['id_denda'] ?>"
                                   onclick="return confirm('Yakin hapus data denda ini?')"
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

<?= $this->endSection() ?>
