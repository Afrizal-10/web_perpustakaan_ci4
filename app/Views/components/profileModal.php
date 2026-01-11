<?php if(isset($anggota)): ?>
<div id="profileModal" class="fixed inset-0 hidden z-50 items-center justify-center bg-black/50 px-4 transition-opacity duration-300">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 relative shadow-lg transform scale-95 opacity-0 transition-all duration-300" id="profileModalCard">
        <!-- CLOSE BUTTON -->
        <button onclick="closeProfileModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
            <i class="fas fa-times text-xl"></i>
        </button>

        <!-- HEADER -->
        <div class="flex items-center gap-4 mb-6">
            <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
                <i class="fas fa-user text-4xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-semibold text-gray-800"><?= esc($anggota['nama']) ?></h2>
                <p class="text-gray-500 text-sm">Anggota Sejak <?= date('d M Y', strtotime($anggota['created_at'])) ?></p>
            </div>
        </div>

        <!-- BODY -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                <p class="text-gray-600"><span class="font-medium">NPM:</span> <?= esc($anggota['npm']) ?></p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                <p class="text-gray-600"><span class="font-medium">Email:</span> <?= esc($anggota['email']) ?></p>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="mt-6 flex justify-end">
            <button onclick="closeProfileModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function openProfileModal() {
    const modal = document.getElementById('profileModal');
    const card = document.getElementById('profileModalCard');

    modal.classList.remove('hidden');
    setTimeout(() => {
        card.classList.remove('scale-95', 'opacity-0');
    }, 10);
}

function closeProfileModal() {
    const modal = document.getElementById('profileModal');
    const card = document.getElementById('profileModalCard');

    card.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 200);
}
</script>
<?php endif; ?>
