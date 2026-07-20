<?php
require "db.php";
require "layout.php";
require_login();

$message = "";
$messageType = "";
$categories = [];
$suppliers = [];

if (!$dbError && $_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['medicine_name'] ?? "");
    $categoryId = intval($_POST['category_id'] ?? 0);
    $supplierId = intval($_POST['supplier_id'] ?? 0);
    $batch = trim($_POST['batch_number'] ?? "");
    $purchasePrice = floatval($_POST['purchase_price'] ?? 0);
    $sellingPrice = floatval($_POST['selling_price'] ?? 0);
    $stockQty = intval($_POST['stock_quantity'] ?? 0);
    $mfgDate = $_POST['manufacturing_date'] ?? "";
    $expiryDate = $_POST['expiry_date'] ?? "";

    if ($name === "" || $categoryId <= 0 || $supplierId <= 0 || $batch === "" || $mfgDate === "" || $expiryDate === "") {
        $message = "Please fill in all required fields.";
        $messageType = "error";
    } elseif ($expiryDate <= $mfgDate) {
        $message = "Expiry date must be later than the manufacturing date.";
        $messageType = "error";
    } elseif ($purchasePrice <= 0 || $sellingPrice <= 0) {
        $message = "Prices must be greater than zero.";
        $messageType = "error";
    } elseif ($stockQty < 0) {
        $message = "Stock quantity cannot be negative.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO medicine (MedicineName, CategoryID, SupplierID, BatchNumber,
                                    PurchasePrice, SellingPrice, StockQuantity,
                                    ManufacturingDate, ExpiryDate)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "siisddiss",
            $name,
            $categoryId,
            $supplierId,
            $batch,
            $purchasePrice,
            $sellingPrice,
            $stockQty,
            $mfgDate,
            $expiryDate
        );

        if ($stmt->execute()) {
            $message = "Medicine added successfully.";
            $messageType = "success";
        } else {
            $message = "Could not add medicine: " . $stmt->error;
            $messageType = "error";
        }
        $stmt->close();
    }
}

if (!$dbError) {
    $categories = $conn->query("SELECT CategoryID, CategoryName FROM category ORDER BY CategoryName");
    $suppliers = $conn->query("SELECT SupplierID, SupplierName FROM supplier ORDER BY SupplierName");
}

page_header("Gilead Pharmacy - Add Medicine", "medicine");
?>

<?php if ($dbError): ?>
    <?php show_db_error($dbError); ?>
<?php else: ?>
    <section class="page-title">
        <div>
            <p class="eyebrow">Inventory</p>
            <h1>Add New Medicine</h1>
        </div>
        <a class="button ghost" href="index.php">Back to Inventory</a>
    </section>

    <section class="card form-card">
        <?php if ($message): ?>
            <div class="alert <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" action="add_medicine.php" class="form-grid">
            <div class="full">
                <label>Medicine Name *</label>
                <input type="text" name="medicine_name" required>
            </div>

            <div>
                <label>Category *</label>
                <select name="category_id" required>
                    <option value="">Select a category</option>
                    <?php while ($categories && $cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['CategoryID']; ?>"><?php echo htmlspecialchars($cat['CategoryName']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label>Supplier *</label>
                <select name="supplier_id" required>
                    <option value="">Select a supplier</option>
                    <?php while ($suppliers && $sup = $suppliers->fetch_assoc()): ?>
                        <option value="<?php echo $sup['SupplierID']; ?>"><?php echo htmlspecialchars($sup['SupplierName']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label>Batch Number *</label>
                <input type="text" name="batch_number" required>
            </div>

            <div>
                <label>Stock Quantity *</label>
                <input type="number" min="0" name="stock_quantity" required>
            </div>

            <div>
                <label>Purchase Price (GHS) *</label>
                <input type="number" step="0.01" min="0.01" name="purchase_price" required>
            </div>

            <div>
                <label>Selling Price (GHS) *</label>
                <input type="number" step="0.01" min="0.01" name="selling_price" required>
            </div>

            <div>
                <label>Manufacturing Date *</label>
                <input type="date" name="manufacturing_date" required>
            </div>

            <div>
                <label>Expiry Date *</label>
                <input type="date" name="expiry_date" required>
            </div>

            <div class="form-actions full">
                <button type="submit">Save Medicine</button>
            </div>
        </form>
    </section>
<?php endif; ?>

<?php page_footer($conn); ?>
