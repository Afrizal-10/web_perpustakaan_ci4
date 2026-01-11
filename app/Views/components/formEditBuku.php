<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<script src="https://unpkg.com/lucide@latest"></script>

<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow p-6">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="edit"></i>
            Edit Buku
        </h2>
        <p class="text-sm text-gray-500">
            Perbarui data buku perpustakaan
        </p>
    </div>

    <form action="/admin/buku/update/<?= $buku['id_buku'] ?>"
          method="post"
          enctype="multipart/form-data"
          class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <?= csrf_field() ?>

        <!-- Judul -->
        <div>
            <label class="text-sm font-medium">Judul Buku</label>
            <input type="text" name="judul" required
                   value="<?= esc($buku['judul']) ?>"
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Penulis -->
        <div>
            <label class="text-sm font-medium">Penulis</label>
            <input type="text" name="penulis" required
                   value="<?= esc($buku['penulis']) ?>"
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Tahun Terbit -->
        <div>
            <label class="text-sm font-medium">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" required
                   value="<?= esc($buku['tahun_terbit']) ?>"
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Penerbit -->
        <div>
            <label class="text-sm font-medium">Penerbit</label>
            <input type="text" name="penerbit"
                   value="<?= esc($buku['penerbit']) ?>"
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Jumlah -->
        <div>
            <label class="text-sm font-medium">Jumlah Buku</label>
            <input type="number" name="jumlah" required
                   value="<?= esc($buku['jumlah']) ?>"
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Cover -->
        <div>
            <label class="text-sm font-medium">Ganti Cover (Opsional)</label>
            <input type="file" name="cover"
                   accept=".jpg,.jpeg,.png"
                   class="w-full border rounded-xl px-4 py-2 mt-1">

            <?php if ($buku['cover']) : ?>
                <p class="text-xs text-gray-500 mt-1">
                    Cover saat ini:
                </p>
                <img src="/uploads/cover/<?= $buku['cover'] ?>"
                     class="w-24 h-32 object-cover rounded-lg mt-2 border">
            <?php endif; ?>
        </div>

        <!-- Deskripsi -->
        <div class="md:col-span-2">
            <label class="text-sm font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500"><?= esc($buku['deskripsi']) ?></textarea>
        </div>

        <!-- BUTTON -->
        <div class="md:col-span-2 flex justify-end gap-3 pt-4">
            <a href="/admin/buku"
               class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200">
                Batal
            </a>
            <button
                class="px-6 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                Update Buku
            </button>
        </div>

    </form>
</div>

<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>
