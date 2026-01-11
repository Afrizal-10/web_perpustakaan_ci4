<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<script src="https://unpkg.com/lucide@latest"></script>

<!-- HEADER -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="message-circle"></i>
            Pesan Masuk
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Daftar pesan yang dikirim oleh anggota
        </p>
    </div>
</div>

<!-- Message -->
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
                <th class="px-6 py-4">Nama</th>
                <th class="px-6 py-4">NPM</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Pesan</th>
                <th class="px-6 py-4">Tanggal</th>
                <th class="px-6 py-4 text-center w-32">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y text-sm text-gray-700">
        <?php if (empty($pesan)): ?>
            <tr>
                <td colspan="6" class="text-center py-8 text-gray-400">
                    Belum ada pesan masuk
                </td>
            </tr>
        <?php endif; ?>

        <?php $no = 1; foreach ($pesan as $p): ?>
            <tr class="hover:bg-gray-50 transition align-top">
                <td class="px-6 py-4"><?= $no++ ?></td>
                <!-- Nama Lengkap -->
                <td class="px-6 py-4 font-medium">
                    <?= esc($p['nama_lengkap']) ?>
                </td>
                <!-- Npm -->
                <td class="px-6 py-4">
                    <?= esc($p['npm']) ?>
                </td>
                <!-- Email -->
                <td class="px-6 py-4">
                    <?= esc($p['email']) ?>
                </td>
                <!-- Pesan -->
                <td class="px-6 py-4 max-w-md">
                    <p class="line-clamp-3 text-gray-700">
                        <?= esc($p['pesan']) ?>
                    </p>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                     <?= date('d M Y H:i', strtotime($p['created_at'])) ?>
                </td>
                <!-- AKSI -->
                <td class="px-6 py-4">
                    <div class="flex justify-center">
                        <form action="<?= base_url('admin/pesan/hapus/' . $p['id_pesan']) ?>"
                              method="post"
                              onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                            <?= csrf_field() ?>
                            <button
                                type="submit"
                                class="flex items-center gap-2 bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200 transition">
                                <i data-lucide="trash-2"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>
