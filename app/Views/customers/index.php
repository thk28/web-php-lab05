<?php ob_start(); ?>
<h1>👥 Customer Management</h1>
<a class="btn primary" href="/customers/create">+ Create Customer</a>

<form method="get" action="/customers" class="toolbar">
    <input type="hidden" name="page" value="1">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search name/email/phone">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <button type="submit">Search</button>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th><a href="/customers?<?= e(query_string(['sort' => 'name'])) ?>">Name</a></th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th><a href="/customers?<?= e(query_string(['sort' => 'created_at'])) ?>">Created at</a></th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($customers as $customer): ?>
        <tr>
            <td><?= e($customer['id']) ?></td>
            <td><?= e($customer['name']) ?></td>
            <td><?= e($customer['email']) ?></td>
            <td><?= e($customer['phone']) ?></td>
            <td><span class="badge status-<?= e($customer['status']) ?>"><?= e($customer['status']) ?></span></td>
            <td><?= e($customer['created_at']) ?></td>
            <td>
                <a href="/customers/edit?id=<?= e($customer['id']) ?>">Edit</a>
                <form method="post" action="/customers/delete" class="inline" onsubmit="return confirm('Delete this customer?')">
                    <input type="hidden" name="id" value="<?= e($customer['id']) ?>">
                    <button type="submit" class="link danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="/customers?<?= e(query_string(['page' => $page - 1])) ?>">← Prev</a>
    <?php endif; ?>
    <span>Page <?= e($page) ?> / <?= e($totalPages) ?></span>
    <?php if ($page < $totalPages): ?>
        <a href="/customers?<?= e(query_string(['page' => $page + 1])) ?>">Next →</a>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$title = 'Customer Management';
require __DIR__ . '/../layout.php';
