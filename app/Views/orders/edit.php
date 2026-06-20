<?php ob_start(); ?>
<h1>✏️ Edit Order</h1>
<form method="post" action="/orders/update" class="card form-card">
    <input type="hidden" name="id" value="<?= e($old['id'] ?? '') ?>">

    <label>Order Code</label>
    <input type="text" name="order_code" value="<?= e($old['order_code'] ?? '') ?>">
    <?php if (!empty($errors['order_code'])): ?><p class="error"><?= e($errors['order_code']) ?></p><?php endif; ?>

    <label>Customer Name</label>
    <input type="text" name="customer_name" value="<?= e($old['customer_name'] ?? '') ?>">
    <?php if (!empty($errors['customer_name'])): ?><p class="error"><?= e($errors['customer_name']) ?></p><?php endif; ?>

    <label>Customer Email</label>
    <input type="email" name="customer_email" value="<?= e($old['customer_email'] ?? '') ?>">
    <?php if (!empty($errors['customer_email'])): ?><p class="error"><?= e($errors['customer_email']) ?></p><?php endif; ?>

    <label>Total Amount (VNĐ)</label>
    <input type="number" step="0.01" name="total_amount" value="<?= e($old['total_amount'] ?? 0) ?>">
    <?php if (!empty($errors['total_amount'])): ?><p class="error"><?= e($errors['total_amount']) ?></p><?php endif; ?>

    <label>Status</label>
    <select name="status">
        <?php foreach (['pending','paid','cancelled','shipped'] as $status): ?>
        <option value="<?= e($status) ?>" <?= ($old['status'] ?? 'pending') === $status ? 'selected' : '' ?>>
            <?= e($status) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <button class="btn primary" type="submit">Update Order</button>
    <a class="btn" href="/orders">Back</a>
</form>

<?php
$content = ob_get_clean();
$title = 'Edit Order';
require __DIR__ . '/../layout.php';
