<?php ob_start(); ?>
<h1>📦 Order Management</h1>
<a class="btn primary" href="/orders/create">+ Create Order</a>

<form method="get" action="/orders" class="toolbar">
    <input type="hidden" name="page" value="1">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search order code/customer name/email">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <button type="submit">Search</button>
</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th><a href="/orders?<?= e(query_string(['sort' => 'order_code'])) ?>">Order Code</a></th>
            <th>Customer Name</th>
            <th>Customer Email</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th><a href="/orders?<?= e(query_string(['sort' => 'created_at'])) ?>">Created at</a></th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= e($order['id']) ?></td>
            <td><?= e($order['order_code']) ?></td>
            <td><?= e($order['customer_name']) ?></td>
            <td><?= e($order['customer_email']) ?></td>
            <td><?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ</td>
            <td><span class="badge status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
            <td><?= e($order['created_at']) ?></td>
            <td>
                <a href="/orders/edit?id=<?= e($order['id']) ?>">Edit</a>
                <form method="post" action="/orders/delete" class="inline" onsubmit="return confirm('Delete this order?')">
                    <input type="hidden" name="id" value="<?= e($order['id']) ?>">
                    <button type="submit" class="link danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="/orders?<?= e(query_string(['page' => $page - 1])) ?>">← Prev</a>
    <?php endif; ?>
    <span>Page <?= e($page) ?> / <?= e($totalPages) ?></span>
    <?php if ($page < $totalPages): ?>
        <a href="/orders?<?= e(query_string(['page' => $page + 1])) ?>">Next →</a>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$title = 'Order Management';
require __DIR__ . '/../layout.php';
