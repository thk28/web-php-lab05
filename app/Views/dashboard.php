<?php ob_start(); ?>
<h1>📚 Bookstore Order Management System</h1>
<p>Welcome to the Mini Bookstore Order Database Management App!</p>

<div class="dashboard-grid">
    <div class="card dashboard-card">
        <h3>👥 Customer Management</h3>
        <p>Manage potential customers, track status, and handle duplicates.</p>
        <a href="/customers" class="btn primary">View Customers</a>
    </div>
    <div class="card dashboard-card">
        <h3>📦 Order Management</h3>
        <p>Manage book orders, track payments, and handle unique order codes.</p>
        <a href="/orders" class="btn primary">View Orders</a>
    </div>
    <div class="card dashboard-card">
        <h3>💓 Health Check</h3>
        <p>Check database connectivity and system status.</p>
        <a href="/health" class="btn primary">Check Health</a>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <h3>🔧 System Features</h3>
    <ul>
        <li>✅ PDO Database Connection with utf8mb4</li>
        <li>✅ Prepared Statements (SQL Injection safe)</li>
        <li>✅ Repository Pattern for clean code</li>
        <li>✅ Search, Pagination & Safe Sorting</li>
        <li>✅ Unique Constraint Handling</li>
        <li>✅ PRG Pattern (Post-Redirect-Get)</li>
        <li>✅ Safe Error Messages (no SQLSTATE leak)</li>
        <li>✅ 404 / 405 Error Handling</li>
    </ul>
</div>

<?php
$content = ob_get_clean();
$title = 'Bookstore Dashboard';
require __DIR__ . '/layout.php';
