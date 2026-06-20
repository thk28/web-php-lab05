<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title><?= e($title ?? 'Bookstore Lab05') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="/">Dashboard</a>
        <a href="/customers">Customers</a>
        <a href="/customers/create">Create Customer</a>
        <a href="/orders">Orders</a>
        <a href="/orders/create">Create Order</a>
        <a href="/health">Health</a>
    </nav>
    <main class="container">
        <?php if ($success = flash_get('success')): ?>
            <div class="alert success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error = flash_get('error')): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </main>
</body>
</html>
