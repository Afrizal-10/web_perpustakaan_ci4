<div id="modalDetailBuku"
     class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 px-2">

    <div class="bg-white rounded-xl w-full max-w-lg relative p-4">

        <button onclick="closeDetailModal()"
                class="absolute top-2 right-2 text-gray-500 hover:bg-gray-100 px-2 rounded">
            ✕
        </button>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <img id="modalCover"
                 class="w-full h-[180px] object-cover rounded shadow">

            <div class="md:col-span-2 space-y-2">

                <h3 id="modalJudul" class="font-bold text-lg"></h3>

                <div class="grid grid-cols-2 text-xs gap-2">
                    <div>
                        <p class="text-gray-500">Penulis</p>
                        <p id="modalPenulis"></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Penerbit</p>
                        <p id="modalPenerbit"></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tahun</p>
                        <p id="modalTahunTerbit"></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Registrasi</p>
                        <p id="modalTahunRegistrasi"></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Stok</p>
                        <p id="modalJumlah"></p>
                    </div>
                </div>

                <p id="modalDeskripsi" class="text-xs text-gray-600"></p>

                <div class="flex gap-2 pt-2">
                    <button onclick="openPinjamModal()"
                            class="flex-1 bg-indigo-600 text-white text-sm py-1.5 rounded">
                        Pinjam
                    </button>
                    <button onclick="closeDetailModal()"
                            class="flex-1 border text-sm py-1.5 rounded">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
