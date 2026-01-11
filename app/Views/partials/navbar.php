<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }
        
        .dropdown.active .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(5px);
        }
        
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .mobile-menu.active {
            max-height: 500px;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <i class="fas fa-book text-blue-600 text-xl"></i>
                    <span class="text-xl font-bold text-gray-800">Perpustakaan</span>
                </div>

                <!-- Menu Tengah (Desktop) -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="<?= base_url('anggota/home') ?>"
                       class="<?= current_url() === base_url('anggota/home') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 font-medium' ?>">
                       Home
                    </a>
                    <a href="<?= base_url('anggota/buku') ?>"
                       class="<?= current_url() === base_url('anggota/buku') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 font-medium' ?>">
                       Buku
                    </a>
                    <a href="<?= base_url('anggota/layanan') ?>"
                       class="<?= current_url() === base_url('anggota/layanan') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 font-medium' ?>">
                       Layanan
                    </a>
                    <a href="<?= base_url('anggota/contact') ?>"
                       class="<?= current_url() === base_url('anggota/contact') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 font-medium' ?>">
                       Contact
                    </a>
                    <a href="<?= base_url('anggota/riwayat') ?>"
                       class="<?= current_url() === base_url('anggota/riwayat') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 font-medium' ?>">
                       Riwayat Peminjaman
                    </a>
                </div>

                <!-- Setting Dropdown -->
                <div class="dropdown relative">
              <button id="dropdownButton" class="text-gray-700 hover:text-blue-600 p-2 rounded-full hover:bg-gray-100">
                <i class="fas fa-cog text-xl"></i>
             </button>
          <div class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
           <?php if(isset($anggota)): ?>
          <a href="javascript:void(0)" onclick="openProfileModal()" 
           class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100">
            <i class="fas fa-user text-blue-600 w-5"></i>
            <span>My Profile</span>
         </a>
        <div class="border-t border-gray-100 my-1"></div>
        <?php endif; ?>
        <a href="<?= base_url('logout') ?>" 
           class="flex items-center space-x-3 px-4 py-3 text-red-600 hover:bg-red-50">
            <i class="fas fa-sign-out-alt w-5"></i>
            <span>Logout</span>
        </a>
    </div>
    </div>
                <!-- Hamburger Menu (Mobile) -->
                <button id="mobileMenuButton" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Menu Mobile -->
            <div id="mobileMenu" class="mobile-menu md:hidden bg-white border-t border-gray-100">
                <div class="py-2">
                    <a href="<?= base_url('anggota/home') ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">Home</a>
                    <a href="<?= base_url('anggota/buku') ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">Buku</a>
                    <a href="<?= base_url('anggota/layanan') ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">Layanan</a>
                    <a href="<?= base_url('anggota/riwayat') ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">Riwayat Peminjaman</a>
                    <div class="border-t border-gray-100 my-2"></div>
                    <a href="<?= base_url('anggota/profile') ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-3 text-blue-600"></i>My Profile
                    </a>
                    <a href="<?= base_url('logout') ?>" class="block px-4 py-3 text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <script>
        // Toggle dropdown
        document.getElementById('dropdownButton').addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelector('.dropdown').classList.toggle('active');
        });

        // Toggle mobile menu
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.toggle('active');
        });

        // Close dropdown dan mobile menu ketika klik di luar
        document.addEventListener('click', function(e) {
            const dropdown = document.querySelector('.dropdown');
            const dropdownButton = document.getElementById('dropdownButton');
            
            if (!dropdown.contains(e.target) && e.target !== dropdownButton) {
                dropdown.classList.remove('active');
            }
            
            document.getElementById('mobileMenu').classList.remove('active');
        });

        // Close mobile menu ketika klik link
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mobileMenu').classList.remove('active');
            });
        });
    </script>
</body>
</html>
