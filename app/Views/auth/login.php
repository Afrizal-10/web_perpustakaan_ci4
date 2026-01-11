<?= $this->extend('layout/AuthLayout') ?>
<?= $this->section('content') ?>

<h1 class="text-2xl font-bold text-center mb-6">Login</h1>

<?php $validation = session('validation'); ?>

<?php if (session('error')): ?>
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        <?= session('error') ?>
    </div>
<?php endif; ?>

<?php if (session('success')): ?>
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        <?= session('success') ?>
    </div>
<?php endif; ?>

<form action="/login" method="post" class="space-y-4">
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
        Login
    </button>
    <p class="text-center text-sm mt-4">
        Belum punya akun?
        <a href="/register" class="text-blue-600 hover:underline">Daftar</a>
    </p>
</form>

<?= $this->endSection() ?>
