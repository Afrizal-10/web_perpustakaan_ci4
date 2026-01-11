<div id="modalDetail"
    class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black/50 px-4">

    <div class="bg-white rounded-2xl max-w-3xl w-full p-6 relative shadow-xl">

        <!-- CLOSE BUTTON -->
        <button onclick="closeDetail()"
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">
            ✕
        </button>

        <!-- TITLE -->
        <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i data-lucide="book" class="w-6 h-6"></i>
            Detail Peminjaman
        </h3>

        <!-- CONTENT -->
        <div class="flex flex-col md:flex-row gap-6 items-center md:items-start">

            <!-- COVER -->
            <img id="modalCover"
                src=""
                alt="Cover Buku"
                class="w-32 h-44 object-cover rounded-xl shadow-md">

            <!-- DETAIL INFO -->
            <div class="flex-1 space-y-4 text-gray-700 text-sm w-full">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <p><b>Nama Anggota:</b> <span id="modalNama">-</span></p>
                    <p><b>Judul Buku:</b> <span id="modalJudul">-</span></p>
                    <p><b>Penulis:</b> <span id="modalPenulis">-</span></p>
                    <p><b>Jumlah:</b> <span id="modalJumlah">-</span> buku</p>
                    <p><b>Tanggal Pinjam:</b> <span id="modalTglPinjam">-</span></p>
                    <p><b>Tanggal Kembali:</b> <span id="modalTglKembali">-</span></p>
                </div>

                <!-- STATUS BADGE -->
                <div id="modalStatus" class="flex flex-wrap gap-2 pt-3"></div>
            </div>
        </div>
    </div>
</div>


<script>
function openDetailBuku(id) {
    fetch(`<?= base_url('anggota/riwayat/detail/') ?>${id}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (!data || data.error) {
            alert(data?.error ?? 'Data tidak valid');
            return;
        }

        document.getElementById('modalCover').src = data.cover
            ? `<?= base_url('uploads/cover/') ?>${data.cover}`
            : `<?= base_url('images/default-book.jpg') ?>`;

        document.getElementById('modalNama').innerText = data.nama ?? '-';
        document.getElementById('modalJudul').innerText = data.judul ?? '-';
        document.getElementById('modalPenulis').innerText = data.penulis ?? '-';
        document.getElementById('modalJumlah').innerText = data.jumlah_pinjam ?? '-';
        document.getElementById('modalTglPinjam').innerText = data.tanggal_pinjam ?? '-';
        document.getElementById('modalTglKembali').innerText =
            data.tgl_pengembalian ?? 'Belum dikembalikan';

        let statusHTML = '';

        statusHTML += data.status_proses === 'dipinjam'
            ? badge('Dipinjam', 'blue', 'book-open')
            : badge('Dikembalikan', 'gray', 'rotate-ccw');

        if (data.status_waktu === 'tepat') {
            statusHTML += badge('Tepat Waktu', 'green', 'check-circle');
        }

        if (data.status_waktu === 'telat') {
            statusHTML += badge(`Telat ${data.telat_hari} hari`, 'red', 'clock');
            statusHTML += badge(`Rp ${data.total_denda}`, 'red', 'wallet');

            statusHTML += data.status_denda === 'lunas'
                ? badge('Lunas', 'green', 'check')
                : badge('Belum Bayar', 'orange', 'alert-circle');
        }

        document.getElementById('modalStatus').innerHTML = statusHTML;
        document.getElementById('modalDetail').classList.remove('hidden');
        lucide.createIcons();
    })
    .catch(() => alert('Gagal memuat detail buku.'));
    }


function badge(text, color, icon) {
    return `
        <span class="flex items-center gap-2 px-3 py-1 text-xs rounded-full
            bg-${color}-100 text-${color}-700">
            <i data-lucide="${icon}" class="w-4 h-4"></i>
            ${text}
        </span>
    `;
    }

function closeDetail() {
    document.getElementById('modalDetail').classList.add('hidden');
    }
</script>
