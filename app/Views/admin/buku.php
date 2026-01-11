<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<script src="https://unpkg.com/lucide@latest"></script>

<!-- HEADER -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="book"></i>
            Kelola Buku
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Manajemen data buku perpustakaan
        </p>
    </div>

    <a href="/admin/buku/create"
       class="bg-indigo-600 text-white px-4 py-2 rounded-xl
              flex items-center gap-2 hover:bg-indigo-700 transition">
        <i data-lucide="plus"></i>
        Tambah Buku
    </a>
</div>

<!-- FLASH MESSAGE -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-xl">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr class="text-left text-sm font-semibold text-gray-600">
                <th class="px-6 py-4 w-12">No</th>
                <th class="px-6 py-4">Judul</th>
                <th class="px-6 py-4">Penulis</th>
                <th class="px-6 py-4">Tahun</th>
                <th class="px-6 py-4">Penerbit</th>
                <th class="px-6 py-4 text-center">Jumlah</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y text-sm text-gray-700">
        <?php if (empty($buku)): ?>
            <tr>
                <td colspan="7" class="text-center py-6 text-gray-400">
                    Belum ada data buku
                </td>
            </tr>
        <?php endif; ?>

        <?php
            $page = (int) ($_GET['page_buku'] ?? 1);
            $no = 1 + (5 * ($page - 1));
        ?>

        <?php foreach ($buku as $b): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4"><?= $no++ ?></td>
                <td class="px-6 py-4 font-medium"><?= esc($b['judul']) ?></td>
                <td class="px-6 py-4"><?= esc($b['penulis']) ?></td>
                <td class="px-6 py-4"><?= esc($b['tahun_terbit']) ?></td>
                <td class="px-6 py-4"><?= esc($b['penerbit']) ?></td>
                <td class="px-6 py-4 text-center">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                 bg-indigo-100 text-indigo-700">
                        <?= esc($b['jumlah']) ?>
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex justify-center gap-2">
                        <a href="/admin/buku/edit/<?= $b['id_buku'] ?>"
                           class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg
                                  hover:bg-yellow-200 flex items-center gap-1">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                            Edit
                        </a>

                        <a href="/admin/buku/delete/<?= $b['id_buku'] ?>"
                           onclick="return confirm('Yakin hapus buku ini?')"
                           class="bg-red-100 text-red-700 px-3 py-1 rounded-lg
                                  hover:bg-red-200 flex items-center gap-1">
                            <i data-lucide="trash" class="w-4 h-4"></i>
                            Hapus
                        </a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>
<!-- PAGINATION -->
<?php if (isset($pager)): ?>
    <div class="flex justify-center py-6">
        <?= $pager->links('buku', 'tailwind_pagination') ?>
    </div>
<?php endif; ?>

<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>
