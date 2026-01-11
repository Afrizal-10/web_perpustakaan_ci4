<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="clipboard-list" class="w-6 h-6"></i>
            Kelola Peminjaman
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Daftar riwayat peminjaman buku perpustakaan
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="min-w-full border-collapse">
        <thead class="bg-gray-50 border-b">
            <tr class="text-left text-sm font-semibold text-gray-600">
                <th class="px-6 py-4">No</th>
                <th class="px-6 py-4">Nama Anggota</th>
                <th class="px-6 py-4">Judul Buku</th>
                <th class="px-6 py-4">Tgl Pinjam</th>
                <th class="px-6 py-4">Tgl Kembali</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y text-sm text-gray-700">
            <?php if (empty($peminjaman)): ?>
                <tr>
                    <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                        Data peminjaman belum tersedia
                    </td>
                </tr>
            <?php endif; ?>

            <?php $no = 1; foreach ($peminjaman as $row): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4"><?= $no++ ?></td>
                    <td class="px-6 py-4 font-medium">
                        <?= esc($row['nama']) ?>
                    </td>
                    <td class="px-6 py-4"><?= esc($row['judul']) ?></td>
                    <td class="px-6 py-4"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                    <td class="px-6 py-4"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></td>
                    <td class="px-6 py-4">
                        <?php if ($row['status'] == 'dipinjam'): ?>
                            <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-semibold uppercase">
                                Dipinjam
                            </span>
                        <?php else: ?>
                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold uppercase">
                                Dikembalikan
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <?php if ($row['status'] == 'dipinjam'): ?>
                               <a href="/admin/pengembalian/kembalikan/<?= $row['id_peminjaman'] ?>"
                               onclick="return confirm('Proses pengembalian buku ini?')"
                               class="flex items-center gap-2 bg-indigo-100 text-indigo-700 px-3 py-1 rounded-lg hover:bg-indigo-200 transition text-sm">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>Kembalikan
                            </a>
                            
                            <?php endif; ?>
                            <a href="/admin/peminjaman/delete/<?= $row['id_peminjaman'] ?>"
                               onclick="return confirm('Yakin hapus riwayat peminjaman ini?')"
                               class="flex items-center gap-2 bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200 transition text-sm">
                                <i data-lucide="trash" class="w-4 h-4"></i>Hapus
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>