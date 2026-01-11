<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<script src="https://unpkg.com/lucide@latest"></script>

<!-- HEADER -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
        <i data-lucide="users"></i>Kelola Petugas</h1>
        <p class="text-sm text-gray-500 mt-1">
            Manajemen akun petugas perpustakaan
        </p>
    </div>
    <button onclick="openPetugasModal()"
            class="bg-indigo-600 text-white px-4 py-2 rounded-xl flex items-center gap-2 hover:bg-indigo-700 transition">
        <i data-lucide="plus"></i>
        Tambah Petugas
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
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Role</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y text-sm text-gray-700">
        <?php if (empty($petugas)): ?>
            <tr>
                <td colspan="5" class="text-center py-6 text-gray-400">
                    Belum ada data petugas
                </td>
            </tr>
        <?php endif; ?>

        <?php $no = 1; foreach ($petugas as $p): ?>
            <tr class="hover:bg-gray-50 transition">
                <!-- NO -->
                <td class="px-6 py-4"><?= $no++ ?></td>
                <!-- Nama -->
                <td class="px-6 py-4 font-medium"><?= esc($p['nama']) ?></td>
                <!-- Email  -->
                <td class="px-6 py-4"><?= esc($p['email']) ?></td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                        <?= esc($p['role']) ?>
                    </span>
                </td>

                <td class="px-6 py-4">
                    <div class="flex justify-center gap-2">

                        <!-- EDIT -->
                        <button
                            onclick="openEditPetugasModal(
                                '<?= $p['id_user'] ?>',
                                '<?= esc($p['nama']) ?>',
                                '<?= esc($p['email']) ?>'
                            )"
                            class="flex items-center gap-2 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg hover:bg-yellow-200 transition">
                            <i data-lucide="edit"></i>
                            Edit
                        </button>

                        <!-- DELETE -->
                        <a href="/admin/petugas/delete/<?= $p['id_user'] ?>"
                           onclick="return confirm('Yakin ingin menghapus petugas ini?')"
                           class="flex items-center gap-2 bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200 transition">
                            <i data-lucide="trash"></i>
                            Hapus
                        </a>

                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- MODAL TAMBAH -->
<?= view('components/formModalPetugas') ?>

<!-- MODAL EDIT -->
<?= view('components/formEditModalPetugas') ?>

<script>
    lucide.createIcons();

    function openPetugasModal() {
        const modal = document.getElementById('modalPetugas');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePetugasModal() {
        const modal = document.getElementById('modalPetugas');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditPetugasModal(id, nama, email) {
        const modal = document.getElementById('editPetugasModal');

        document.getElementById('editNama').value  = nama;
        document.getElementById('editEmail').value = email;
        document.getElementById('formEditPetugas').action =
            `/admin/petugas/update/${id}`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditPetugasModal() {
        const modal = document.getElementById('editPetugasModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>

<?= $this->endSection() ?>
