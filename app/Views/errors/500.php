<?php ob_start(); ?>
<h1>500 - Something Went Wrong</h1>
<p>Sorry, we could not process your request right now. Please try again later.</p>
<a href="/">← Back to Dashboard</a>

<?php
$content = ob_get_clean();
$title = 'Server Error';
require __DIR__ . '/../layout.php';
