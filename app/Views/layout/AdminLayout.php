<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Admin Panel' ?></title>
    <link rel="stylesheet" href="/css/output.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen flex bg-gray-100 text-gray-800">
    <aside class="w-72 bg-white shadow-xl flex flex-col">
        <div class="px-6 py-5">
             <div class="flex items-center gap-3 text-indigo-600">
            <i data-lucide="graduation-cap" class="w-7 h-7"></i>
            <h1 class="text-2xl font-bold tracking-wide">
                Perpustakaan
            </h1>
        </div>
        <p class="text-sm text-gray-500 mt-1">
            Admin Panel
        </p>
    </div>

    <nav class="flex flex-col flex-1 px-4 py-6 space-y-3 text-sm font-medium">
        <?php
        $active = 'bg-indigo-600 text-white shadow';
        $inactive = 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600';
        ?>
        <a href="/admin/dashboard"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           <?= uri_string() === 'admin/dashboard' ? $active : $inactive ?>">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            Dashboard
        </a>
        <?php if (session('role') === 'super_admin'): ?>
            <a href="/admin/petugas"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               <?= uri_string() === 'admin/petugas' ? $active : $inactive ?>">
                <i data-lucide="user-plus" class="w-5 h-5"></i>
                Tambah Petugas
            </a>
        <?php endif; ?>
        <a href="/admin/buku"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           <?= uri_string() === 'admin/buku' ? $active : $inactive ?>">
            <i data-lucide="book" class="w-5 h-5"></i>
            Kelola Buku
        </a>
        <a href="/admin/anggota"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           <?= uri_string() === 'admin/anggota' ? $active : $inactive ?>">
            <i data-lucide="users" class="w-5 h-5"></i>
            Kelola Anggota
        </a>
        <a href="/admin/peminjaman"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           <?= uri_string() === 'admin/peminjaman' ? $active : $inactive ?>">
            <i data-lucide="book-open" class="w-5 h-5"></i>
            Peminjaman
        </a>
        <a href="/admin/pengembalian"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           <?= uri_string() === 'admin/pengembalian' ? $active : $inactive ?>">
            <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
            Pengembalian
        </a>
        <a href="/admin/denda"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           <?= uri_string() === 'admin/denda' ? $active : $inactive ?>">
            <i data-lucide="wallet" class="w-5 h-5"></i>
            Denda
        </a>
        <a href="/admin/pesan"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           <?= uri_string() === 'admin/pesan' ? $active : $inactive ?>">
            <i data-lucide="message-circle" class="w-5 h-5"></i>
            Pesan
        </a>
    </nav>

    <div class="px-4 py-4">
        <a href="/logout"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
                  text-red-600 hover:bg-red-100 transition">
            <i data-lucide="log-out" class="w-5 h-5"></i>
            Logout
        </a>
    </div>

</aside>

<main class="flex-1 p-10">
    <?= $this->renderSection('content') ?>
</main>

<script>
    lucide.createIcons();
</script>

</body>
</html>
