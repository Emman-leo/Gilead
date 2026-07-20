<?php
// ============================================================
// add_medicine.php - Data entry: insert a new record
// Phase 8: Web Interface Integration
// ============================================================
require "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name          = trim($_POST['medicine_name']);
    $categoryId    = intval($_POST['category_id']);
    $supplierId    = intval($_POST['supplier_id']);
    $batch         = trim($_POST['batch_number']);
    $purchasePrice = floatval($_POST['purchase_price']);
    $sellingPrice  = floatval($_POST['selling_price']);
    $stockQty      = intval($_POST['stock_quantity']);
    $mfgDate       = $_POST['manufacturing_date'];
    $expiryDate    = $_POST['expiry_date'];

    if ($name === "" || $batch === "" || $mfgDate === "" || $expiryDate === "") {
        $message = "Please fill in all required fields.";
        $messageType = "error";
    } elseif ($expiryDate <= $mfgDate) {
        $message = "Expiry date must be later than the manufacturing date.";
        $messageType = "error";
    } elseif ($purchasePrice <= 0 || $sellingPrice <= 0) {
        $message = "Prices must be greater than zero.";
        $messageType = "error";
    } else {
        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare(
            "INSERT INTO Medicine (MedicineName, CategoryID, SupplierID, BatchNumber,
                                    PurchasePrice, SellingPrice, StockQuantity,
                                    ManufacturingDate, ExpiryDate)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "siisddiss",
            $name, $categoryId, $supplierId, $batch,
            $purchasePrice, $sellingPrice, $stockQty,
            $mfgDate, $expiryDate
        );

        if ($stmt->execute()) {
            $message = "Medicine '$name' was added successfully.";
            $messageType = "success";
        } else {
            $message = "Error: " . $stmt->error;
            $messageType = "error";
        }
        $stmt->close();
    }
}

$categories = $conn->query("SELECT CategoryID, CategoryName FROM Category ORDER BY CategoryName");
$suppliers  = $conn->query("SELECT SupplierID, SupplierName FROM Supplier ORDER BY SupplierName");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gilead Pharmacy - Add Medicine</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>💊 Gilead Pharmacy Dashboard</h1>
    <nav>
        <a href="index.php">Inventory</a>
        <a href="add_medicine.php" class="active">Add Medicine</a>
    </nav>
</header>

<div class="container">
    <div class="card">
        <h2>Add New Medicine</h2>

        <?php if ($message): ?>
            <div class="alert <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" action="add_medicine.php">
            <label>Medicine Name *</label>
            <input type="text" name="medicine_name" required>

            <label>Category *</label>
            <select name="category_id" required>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['CategoryID']; ?>"><?php echo htmlspecialchars($cat['CategoryName']); ?></option>
                <?php endwhile; ?>
            </select>

            <label>Supplier *</label>
            <select name="supplier_id" required>
                <?php while ($sup = $suppliers->fetch_assoc()): ?>
                    <option value="<?php echo $sup['SupplierID']; ?>"><?php echo htmlspecialchars($sup['SupplierName']); ?></option>
                <?php endwhile; ?>
            </select>

            <label>Batch Number *</label>
            <input type="text" name="batch_number" required>

            <label>Purchase Price (GHS) *</label>
            <input type="number" step="0.01" min="0.01" name="purchase_price" required>

            <label>Selling Price (GHS) *</label>
            <input type="number" step="0.01" min="0.01" name="selling_price" required>

            <label>Stock Quantity *</label>
            <input type="number" min="0" name="stock_quantity" required>

            <label>Manufacturing Date *</label>
            <input type="date" name="manufacturing_date" required>

            <label>Expiry Date *</label>
            <input type="date" name="expiry_date" required>

            <button type="submit">Add Medicine</button>
        </form>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
