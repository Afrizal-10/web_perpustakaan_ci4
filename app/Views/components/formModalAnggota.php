<!-- MODAL TAMBAH ANGGOTA -->
<div id="tambahAnggotaModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-6">
        <!-- HEADER MODAL -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5"></i>
                Tambah Anggota
            </h2>
            <button onclick="closeTambahAnggotaModal()" 
                    class="text-gray-500 hover:text-gray-700 text-2xl font-bold">&times;</button>
        </div>

        <!-- FORM TAMBAH ANGGOTA -->
        <form action="/admin/anggota/store" method="POST" id="formTambahAnggota" class="flex flex-col gap-4">
            <?= csrf_field() ?>

            <!-- NAMA -->
            <div class="flex flex-col gap-1">
                <label for="nama" class="text-gray-700 font-medium">Nama</label>
                <input type="text" name="nama" id="nama" placeholder="Masukkan Nama" 
                       class="border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                       required>
            </div>

            <!-- NPM -->
            <div class="flex flex-col gap-1">
                <label for="npm" class="text-gray-700 font-medium">NPM</label>
                <input type="text" name="npm" id="npm" placeholder="Masukkan NPM" 
                       class="border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                       required>
            </div>

            <!-- EMAIL -->
            <div class="flex flex-col gap-1">
                <label for="email" class="text-gray-700 font-medium">Email</label>
                <input type="email" name="email" id="email" placeholder="Masukkan Email" 
                       class="border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                       required>
            </div>

            <!-- PASSWORD -->
            <div class="flex flex-col gap-1">
                <label for="password" class="text-gray-700 font-medium">Password</label>
                <input type="password" name="password" id="password" placeholder="Masukkan Password" 
                       class="border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                       required>
            </div>

            <!-- BUTTON ACTION -->
            <div class="flex justify-end gap-2 mt-4">
    <button type="button" 
            onclick="closeTambahAnggotaModal()" 
            class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-black transition">
        Batal
    </button>
    <button type="submit" 
            class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition flex items-center gap-2">
        <i data-lucide="user-plus" class="w-4 h-4"></i> Simpan
    </button>
    </div>
        </form>
    </div>
</div>
