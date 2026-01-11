<div id="modalPetugas"
     class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-full max-w-md p-6">
        <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
            <i data-lucide="user-plus"></i> Tambah Petugas
        </h2>

        <form action="/admin/petugas/store" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="text-sm font-medium">Nama</label>
                <input type="text" name="nama"
                       class="w-full border rounded-xl px-4 py-2"
                       required>
            </div>

            <div>
                <label class="text-sm font-medium">Email</label>
                <input type="email" name="email"
                       class="w-full border rounded-xl px-4 py-2"
                       required>
            </div>

            <div>
                <label class="text-sm font-medium">Password</label>
                <input type="password" name="password"
                       class="w-full border rounded-xl px-4 py-2"
                       required>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <button type="button"
                        onclick="closePetugasModal()"
                        class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200">
                    Batal
                </button>
                <button
                        class="px-4 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
