<div id="editPetugasModal"
     class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6 relative">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold">✏️ Edit Petugas</h2>
            <button onclick="closeEditPetugasModal()" class="text-gray-400 hover:text-gray-600">
                ✖
            </button>
        </div>

        <!-- FORM -->
        <form id="formEditPetugas" method="post">

            <div class="space-y-4">

                <div>
                    <label class="text-sm font-medium">Nama</label>
                    <input type="text" name="nama" id="editNama"
                           class="w-full mt-1 px-4 py-2 border rounded-xl focus:ring focus:outline-none"
                           required>
                </div>

                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input type="email" name="email" id="editEmail"
                           class="w-full mt-1 px-4 py-2 border rounded-xl focus:ring focus:outline-none"
                           required>
                </div>

                <div>
                    <label class="text-sm font-medium">
                        Password <span class="text-gray-400">(kosongkan jika tidak diubah)</span>
                    </label>
                    <input type="password" name="password"
                           class="w-full mt-1 px-4 py-2 border rounded-xl focus:ring focus:outline-none">
                </div>

            </div>

            <!-- ACTION -->
            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                        onclick="closeEditPetugasModal()"
                        class="px-4 py-2 rounded-xl border hover:bg-gray-100">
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
