<?php
// ============================================================
// index.php - Dashboard: dynamic data retrieval
// Phase 8: Web Interface Integration
// ============================================================
require "db.php";

$sql = "SELECT m.MedicineID, m.MedicineName, c.CategoryName, s.SupplierName,
               m.SellingPrice, m.StockQuantity, m.ExpiryDate
        FROM Medicine m
        JOIN Category c ON m.CategoryID = c.CategoryID
        JOIN Supplier s ON m.SupplierID = s.SupplierID
        ORDER BY m.MedicineID";
$result = $conn->query($sql);

$totalMedicines = $result ? $result->num_rows : 0;
$lowStockThreshold = 50;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gilead Pharmacy - Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>💊 Gilead Pharmacy Dashboard</h1>
    <nav>
        <a href="index.php" class="active">Inventory</a>
        <a href="add_medicine.php">Add Medicine</a>
    </nav>
</header>

<div class="container">
    <div class="card">
        <h2>Medicine Inventory (<?php echo $totalMedicines; ?> items)</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Supplier</th>
                <th>Price (GHS)</th>
                <th>Stock</th>
                <th>Expiry Date</th>
                <th>Status</th>
            </tr>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['MedicineID']); ?></td>
                        <td><?php echo htmlspecialchars($row['MedicineName']); ?></td>
                        <td><?php echo htmlspecialchars($row['CategoryName']); ?></td>
                        <td><?php echo htmlspecialchars($row['SupplierName']); ?></td>
                        <td><?php echo number_format($row['SellingPrice'], 2); ?></td>
                        <td class="<?php echo $row['StockQuantity'] < $lowStockThreshold ? 'low-stock' : ''; ?>">
                            <?php echo htmlspecialchars($row['StockQuantity']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['ExpiryDate']); ?></td>
                        <td>
                            <?php if ($row['StockQuantity'] < $lowStockThreshold): ?>
                                <span class="badge low">Low Stock</span>
                            <?php else: ?>
                                <span class="badge ok">OK</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No medicines found in the database.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
