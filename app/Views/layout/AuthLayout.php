<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Auth' ?></title>
    <link rel="stylesheet" href="/css/output.css">
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">
        <?= $this->renderSection('content') ?>
    </div>

</body>
</html>
