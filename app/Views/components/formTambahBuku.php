<?= $this->extend('layout/AdminLayout') ?>
<?= $this->section('content') ?>

<script src="https://unpkg.com/lucide@latest"></script>

<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow p-6">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="book-plus"></i>
            Tambah Buku
        </h2>
        <p class="text-sm text-gray-500">
            Lengkapi data buku dengan benar
        </p>
    </div>

    <form action="/admin/buku/store"
          method="post"
          enctype="multipart/form-data"
          class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <?= csrf_field() ?>

        <!-- Judul -->
        <div>
            <label class="text-sm font-medium">Judul Buku</label>
            <input type="text" name="judul" required
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Penulis -->
        <div>
            <label class="text-sm font-medium">Penulis</label>
            <input type="text" name="penulis" required
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Tahun Terbit -->
        <div>
            <label class="text-sm font-medium">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" required
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Tahun Registrasi -->
        <div>
            <label class="text-sm font-medium">Tahun Registrasi</label>
            <input type="number" name="tahun_registrasi"
                   value="<?= date('Y') ?>"
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Penerbit -->
        <div>
            <label class="text-sm font-medium">Penerbit</label>
            <input type="text" name="penerbit"
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Jumlah -->
        <div>
            <label class="text-sm font-medium">Jumlah Buku</label>
            <input type="number" name="jumlah" required
                   class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Cover -->
        <div class="md:col-span-2">
            <label class="text-sm font-semibold text-gray-700 flex items-center gap-2">Cover Buku</label>
            <div class="mt-2">
                <input type="file"
                       name="cover"
                       accept=".jpg,.jpeg,.png"
                       class="w-full border border-dashed rounded-xl px-4 py-3 text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                             file:rounded-lg file:border-0 file:text-sm file:font-semiboldfile:bg-indigo-50 file:text-indigo-700 
                              hover:file:bg-indigo-100 focus:ring-2 focus:ring-indigo-500"/>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">Format yang diperbolehkan:
                                <span class="font-medium text-gray-700">JPG, JPEG, PNG</span>
                                · Maksimal <span class="font-medium">5MB</span>
                             </p>
                            </div>
        <!-- Deskripsi -->
        <div class="md:col-span-2">
            <label class="text-sm font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border rounded-xl px-4 py-2 mt-1 focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>

        <!-- BUTTON -->
        <div class="md:col-span-2 flex justify-end gap-3 pt-4">
            <a href="/admin/buku"
               class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200">
                Batal
            </a>
            <button
                class="px-6 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                Simpan Buku
            </button>
        </div>

    </form>
</div>

<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>
