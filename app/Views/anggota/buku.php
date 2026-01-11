<?= $this->extend('layout/AnggotaLayout') ?>

<?= $this->section('hero') ?>
<?= $this->include('partials/hero', [
    'title' => 'Perpustakaan',
    'subtitle' => 'Temukan berbagai buku menarik di koleksi kami'
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h2 class="text-center text-gray-900 mb-10 text-2xl font-bold">Daftar Buku</h2>
<p class="text-center text-gray-900 font-semibold">Temukan Buku Yang Anda Suka!</p>
<div class="max-w-7xl mx-auto py-10">

    <!-- GRID BUKU -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

        <?php foreach ($buku as $item): ?>
        <div class="bg-white rounded-lg shadow flex flex-col">

            <div class="relative pt-[140%]">
                <img src="<?= base_url('uploads/cover/' . $item['cover']) ?>"
                     class="absolute inset-0 w-full h-full object-cover rounded-lg">
            </div>

            <div class="p-3 flex flex-col flex-1">
                <h3 class="text-sm font-semibold line-clamp-2">
                    <?= esc($item['judul']) ?>
                </h3>

                <p class="text-xs text-gray-600 mb-3">
                    <?= esc($item['penulis']) ?>
                </p>

                <button
                    onclick='openModal(<?= json_encode($item) ?>)'
                    class="mt-auto bg-indigo-600 hover:bg-indigo-700 text-white text-sm py-2 rounded">
                    Lihat Detail
                </button>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</div>

<!-- INCLUDE MODAL -->
<?= $this->include('components/detailModalBuku') ?>
<?= $this->include('components/formModalPinjam') ?>

<!-- SCRIPT GLOBAL -->
<script>
const modalDetailBuku = document.getElementById('modalDetailBuku');
const formModalPinjam = document.getElementById('formModalPinjam');

function openModal(buku) {
    document.getElementById('modalCover').src =
        "<?= base_url('uploads/cover/') ?>" + buku.cover;

    modalJudul.innerText = buku.judul;
    modalPenulis.innerText = buku.penulis;
    modalPenerbit.innerText = buku.penerbit;
    modalTahunTerbit.innerText = buku.tahun_terbit;
    modalTahunRegistrasi.innerText = buku.tahun_registrasi;
    modalJumlah.innerText = buku.jumlah;
    modalDeskripsi.innerText = buku.deskripsi;

    document.getElementById('pinjamIdBuku').value = buku.id_buku;

    modalDetailBuku.classList.remove('hidden');
    modalDetailBuku.classList.add('flex');
}

function closeDetailModal() {
    modalDetailBuku.classList.add('hidden');
    modalDetailBuku.classList.remove('flex');
}

function openPinjamModal() {
    closeDetailModal();
    formModalPinjam.classList.remove('hidden');
    formModalPinjam.classList.add('flex');
}

function closePinjamModal() {
    formModalPinjam.classList.add('hidden');
    formModalPinjam.classList.remove('flex');
}
</script>


<?= $this->endSection() ?>
