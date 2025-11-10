<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Nexora Framework' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <?php Nexora\Core\View::include('partials.header'); ?>

    <main class="max-w-5xl mx-auto py-10">
        <?php Nexora\Core\View::yield('content'); ?>
    </main>

    <?php Nexora\Core\View::include('partials.footer'); ?>
</body>
</html>
