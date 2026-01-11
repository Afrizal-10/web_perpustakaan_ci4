<?= $this->extend('layout/AuthLayout') ?>
<?= $this->section('content') ?>

<h1 class="text-2xl font-bold text-center mb-6">Register Anggota</h1>

<?php $validation = session('validation'); ?>

<form action="/register" method="post" class="space-y-4">

    <div>
        <label class="block text-sm mb-1">Nama Lengkap</label>
        <input type="text" name="nama" value="<?= old('nama') ?>"
               class="w-full px-4 py-2 border rounded-lg focus:ring">
        <?php if ($validation && $validation->getError('nama')): ?>
            <p class="text-sm text-red-600 mt-1">
                <?= $validation->getError('nama') ?>
            </p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm mb-1">NPM</label>
        <input type="text" name="npm" value="<?= old('npm') ?>"
               class="w-full px-4 py-2 border rounded-lg focus:ring">
        <?php if ($validation && $validation->getError('npm')): ?>
            <p class="text-sm text-red-600 mt-1">
                <?= $validation->getError('npm') ?>
            </p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm mb-1">Email</label>
        <input type="email" name="email" value="<?= old('email') ?>"
               class="w-full px-4 py-2 border rounded-lg focus:ring">
        <?php if ($validation && $validation->getError('email')): ?>
            <p class="text-sm text-red-600 mt-1">
                <?= $validation->getError('email') ?>
            </p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password"
               class="w-full px-4 py-2 border rounded-lg focus:ring">
        <?php if ($validation && $validation->getError('password')): ?>
            <p class="text-sm text-red-600 mt-1">
                <?= $validation->getError('password') ?>
            </p>
        <?php endif; ?>
    </div>

    <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
        Daftar
    </button
    <p class="text-center text-sm mt-4">
        Sudah punya akun?
        <a href="/login" class="text-blue-600 hover:underline">Login</a>
    </p>
</form>

<?= $this->endSection() ?>
