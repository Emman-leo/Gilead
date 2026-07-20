<?php
require_once "auth.php";

function page_header($title, $activePage) {
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($title); ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">
        <span class="brand-icon">+</span>
        <span>Gilead Pharmacy</span>
    </a>
    <nav>
        <a href="index.php" class="<?php echo $activePage === 'inventory' ? 'active' : ''; ?>">Inventory</a>
        <a href="add_medicine.php" class="<?php echo $activePage === 'medicine' ? 'active' : ''; ?>">Add Medicine</a>
        <a href="sales.php" class="<?php echo $activePage === 'sales' ? 'active' : ''; ?>">Sales</a>
        <a href="suppliers.php" class="<?php echo $activePage === 'suppliers' ? 'active' : ''; ?>">Suppliers</a>
        <a href="categories.php" class="<?php echo $activePage === 'categories' ? 'active' : ''; ?>">Categories</a>
        <?php if ($user): ?>
            <span class="user-chip"><?php echo htmlspecialchars($user['FullName']); ?></span>
            <a href="logout.php" class="logout-link">Logout</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php
}

function page_footer($conn = null) {
?>
</main>
</body>
</html>
<?php
    if ($conn) {
        $conn->close();
    }
}

function show_db_error($dbError) {
?>
<div class="card">
    <h2>Database Connection Error</h2>
    <div class="alert error"><?php echo htmlspecialchars($dbError); ?></div>
    <p class="muted">Check the database settings in db.php or your DB_HOST, DB_USER, DB_PASS, DB_NAME, and DB_PORT environment variables.</p>
</div>
<?php
}
?>
