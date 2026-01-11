<footer class="bg-gray-800 w-full text-gray-200 mt-20">
    <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">

        <div>
            <div class="flex items-center space-x-2 mb-4">
                <i class="fas fa-book text-blue-500 text-2xl"></i>
                <span class="text-xl font-bold text-white">Perpustakaan</span>
            </div>
            <p class="text-gray-400">
                Menyediakan berbagai buku dan layanan edukatif untuk seluruh anggota.
            </p>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-4">Menu</h3>
            <ul class="space-y-2">
                <li><a href="<?= base_url('anggota/home') ?>" class="hover:text-blue-500 transition">Home</a></li>
                <li><a href="<?= base_url('anggota/buku') ?>" class="hover:text-blue-500 transition">Buku</a></li>
                <li><a href="<?= base_url('anggota/layanan') ?>" class="hover:text-blue-500 transition">Layanan</a></li>
                <li><a href="<?= base_url('anggota/riwayat') ?>" class="hover:text-blue-500 transition">Riwayat</a></li>
                <li><a href="<?= base_url('anggota/profile') ?>" class="hover:text-blue-500 transition">Profile</a></li>
            </ul>
        </div>

        <!-- Social Media -->
        <div>
            <h3 class="text-white font-semibold mb-4">Ikuti Kami</h3>
            <div class="flex items-center space-x-4">
                <a href="#" class="text-gray-400 hover:text-blue-500 transition"><i class="fab fa-facebook fa-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-blue-400 transition"><i class="fab fa-twitter fa-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-pink-500 transition"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="#" class="text-gray-400 hover:text-blue-600 transition"><i class="fab fa-linkedin fa-lg"></i></a>
            </div>
        </div>

    </div>

    <div class="border-t border-gray-700 mt-8 py-4 text-center text-gray-500 text-sm">
        &copy; <?= date('Y') ?> Perpustakaan Kelompok 2. All rights reserved.
    </div>
</footer>
