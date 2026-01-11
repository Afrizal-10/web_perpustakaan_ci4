<?php
// Bisa dikirim variabel $title, $subtitle, $buttonText, $buttonLink, $img
$title = $title ?? 'Selamat Datang di Perpustakaan';
$subtitle = $subtitle ?? 'Nikmati berbagai buku dan layanan kami';
$buttonText = $buttonText ?? 'Lihat Koleksi Buku';
$buttonLink = $buttonLink ?? base_url('anggota/buku');
$img = $img ?? base_url('img/perpustakaan.jpg');
?>

<div class="relative w-full h-[400px] md:h-[500px]">
    <img src="<?= $img ?>" alt="Perpustakaan" class="w-full h-full object-cover">

    <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-center px-4">
        <h1 class="text-white text-3xl md:text-5xl font-bold mb-4">
            <?= $title ?>
        </h1>
        <p class="text-white text-lg md:text-2xl">
            <?= $subtitle ?>
        </p>
        <a href="<?= $buttonLink ?>" class="mt-6 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition">
            <?= $buttonText ?>
        </a>
    </div>
</div>
