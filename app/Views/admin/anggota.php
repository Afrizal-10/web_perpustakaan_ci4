<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<script src="https://unpkg.com/lucide@latest"></script>

<!-- HEADER -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="users"></i>Kelola Anggota
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Daftar anggota perpustakaan
        </p>
    </div>

    <!-- Tombol Tambah Anggota -->
    <button onclick="openTambahAnggotaModal()"
            class="bg-blue-600 text-white px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-blue-700 transition">
        <i data-lucide="plus"></i>
        Tambah Anggota
    </button>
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
                <th class="px-6 py-4">No</th>
                <th class="px-6 py-4">Nama</th>
                <th class="px-6 py-4">NPM</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y text-sm text-gray-700">
        <?php if (empty($anggota)): ?>
            <tr>
                <td colspan="5" class="text-center py-6 text-gray-400">
                    Data anggota belum tersedia
                </td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($anggota as $a): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4"><?= $no++ ?></td>
                    <td class="px-6 py-4 font-medium"><?= esc($a['nama']) ?></td>
                    <td class="px-6 py-4"><?= esc($a['npm']) ?></td>
                    <td class="px-6 py-4"><?= esc($a['email']) ?></td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <button
                                onclick="openEditAnggotaModal(
                                    '<?= $a['id_anggota'] ?>',
                                    '<?= esc($a['nama']) ?>',
                                    '<?= esc($a['npm']) ?>',
                                    '<?= esc($a['email']) ?>'
                                )"
                                class="flex items-center gap-2 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg hover:bg-yellow-200 transition">
                                <i data-lucide="edit"></i>
                                Edit
                            </button>

                            <!-- DELETE -->
                            <a href="/admin/anggota/delete/<?= $a['id_anggota'] ?>"
                               onclick="return confirm('Yakin ingin menghapus anggota ini?')"
                               class="flex items-center gap-2 bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200 transition">
                                <i data-lucide="trash"></i>
                                Hapus
                            </a>

                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- MODAL TAMBAH ANGGOTA -->
<?= view('components/formModalAnggota') ?>

<!-- MODAL EDIT ANGGOTA -->
<?= view('components/formEditModalAnggota') ?>

<script>
    lucide.createIcons();

    // Tambah Anggota
    function openTambahAnggotaModal() {
        const modal = document.getElementById('tambahAnggotaModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeTambahAnggotaModal() {
        const modal = document.getElementById('tambahAnggotaModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Edit Anggota
    function openEditAnggotaModal(id, nama, npm, email) {
        const modal = document.getElementById('editAnggotaModal');
        document.getElementById('editNama').value  = nama;
        document.getElementById('editNpm').value   = npm;
        document.getElementById('editEmail').value = email;
        document.getElementById('formEditAnggota').action = `/admin/anggota/update/${id}`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditAnggotaModal() {
        const modal = document.getElementById('editAnggotaModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>

<?= $this->endSection() ?>
