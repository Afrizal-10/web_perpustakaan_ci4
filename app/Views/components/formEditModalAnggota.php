<div id="editAnggotaModal"
     class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-6 relative">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                ✏️ Edit Anggota
            </h2>
            <button onclick="closeEditAnggotaModal()"
                    class="text-gray-500 hover:text-gray-700">
                ✕
            </button>
        </div>

        <!-- FORM -->
        <form id="formEditAnggota"
              method="post"
              class="space-y-4">

            <?= csrf_field() ?>

            <!-- NAMA -->
            <div>
                <label class="text-sm font-medium text-gray-700">
                    Nama
                </label>
                <input
                    type="text"
                    name="nama"
                    id="editNama"
                    required
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-gray-300 focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <!-- NPM -->
            <div>
                <label class="text-sm font-medium text-gray-700">
                    NPM
                </label>
                <input
                    type="text"
                    name="npm"
                    id="editNpm"
                    required
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-gray-300 focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <!-- EMAIL -->
            <div>
                <label class="text-sm font-medium text-gray-700">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    id="editEmail"
                    required
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-gray-300 focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <!-- PASSWORD (OPTIONAL) -->
            <div>
                <label class="text-sm font-medium text-gray-700">
                    Password Baru <span class="text-gray-400 text-xs">(opsional)</span>
                </label>
                <input
                    type="password"
                    name="password"
                    placeholder="Kosongkan jika tidak diubah"
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-gray-300 focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-2 pt-4">
                <button type="button"
                        onclick="closeEditAnggotaModal()"
                        class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                    Edit
                </button>
            </div>

        </form>
    </div>
</div>
