<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Perpustakaan' ?></title>
    <link rel="stylesheet" href="/css/output.css">
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <?= $this->include('partials/navbar') ?>

    <!-- HERO -->
    <?= $this->renderSection('hero') ?>

    <!-- MAIN CONTENT (TERBATAS) -->
    <main class="flex-1 mt-10 md:mt-20 flex justify-center">
        <div class="w-[75%]">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- FOOTER (FULL WIDTH) -->
    <?= $this->include('partials/footer') ?>

</body>
</html>
