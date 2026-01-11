<div id="formModalPinjam"
     class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60">

    <div class="bg-white rounded-xl w-full max-w-md p-5">

        <h3 class="text-lg font-bold mb-4">Form Peminjaman</h3>

        <form action="<?= base_url('anggota/pinjam') ?>" method="post" class="space-y-3">

            <input type="hidden" name="id_buku" id="pinjamIdBuku">

            <div>
                <label class="text-sm">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam"
                       value="<?= date('Y-m-d') ?>"
                       class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div>
                <label class="text-sm">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali"
                       class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div>
                <label class="text-sm">Jumlah</label>
                <input type="number" name="jumlah_pinjam" min="1"
                       class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div class="flex gap-2 pt-3">
                <button type="submit"
                        class="flex-1 bg-indigo-600 text-white py-2 rounded">
                    Simpan
                </button>
                <button type="button" onclick="closePinjamModal()"
                        class="flex-1 border py-2 rounded">
                    Batal
                </button>
            </div>

        </form>
    </div>
</div>
