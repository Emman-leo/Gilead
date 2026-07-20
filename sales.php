<?php
require "db.php";
require "layout.php";
require_login();

$message = "";
$messageType = "";
$medicines = null;
$customers = null;
$staff = null;
$sales = null;

if (!$dbError && $_SERVER["REQUEST_METHOD"] === "POST") {
    $medicineId = intval($_POST['medicine_id'] ?? 0);
    $customerId = intval($_POST['customer_id'] ?? 0);
    $staffId = intval($_POST['staff_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);

    if ($medicineId <= 0 || $staffId <= 0 || $quantity <= 0) {
        $message = "Select medicine, staff, and a valid quantity.";
        $messageType = "error";
    } else {
        $medicineStmt = $conn->prepare("SELECT SellingPrice, StockQuantity FROM medicine WHERE MedicineID = ?");
        $medicineStmt->bind_param("i", $medicineId);
        $medicineStmt->execute();
        $medicine = $medicineStmt->get_result()->fetch_assoc();
        $medicineStmt->close();

        if (!$medicine) {
            $message = "Selected medicine was not found.";
            $messageType = "error";
        } elseif ((int) $medicine['StockQuantity'] < $quantity) {
            $message = "Not enough stock available for this sale.";
            $messageType = "error";
        } else {
            $unitPrice = (float) $medicine['SellingPrice'];
            $total = $unitPrice * $quantity;
            $customerValue = $customerId > 0 ? $customerId : null;

            $conn->begin_transaction();
            try {
                $saleStmt = $conn->prepare("INSERT INTO sales (CustomerID, StaffID, TotalAmount) VALUES (?, ?, ?)");
                $saleStmt->bind_param("iid", $customerValue, $staffId, $total);
                $saleStmt->execute();
                $saleId = $conn->insert_id;
                $saleStmt->close();

                $itemStmt = $conn->prepare(
                    "INSERT INTO saleitems (SaleID, MedicineID, Quantity, UnitPrice, SubTotal)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $itemStmt->bind_param("iiidd", $saleId, $medicineId, $quantity, $unitPrice, $total);
                $itemStmt->execute();
                $itemStmt->close();

                $stockStmt = $conn->prepare("UPDATE medicine SET StockQuantity = StockQuantity - ? WHERE MedicineID = ?");
                $stockStmt->bind_param("ii", $quantity, $medicineId);
                $stockStmt->execute();
                $stockStmt->close();

                $conn->commit();
                $message = "Sale recorded successfully.";
                $messageType = "success";
            } catch (Throwable $error) {
                $conn->rollback();
                $message = "Could not record sale: " . $error->getMessage();
                $messageType = "error";
            }
        }
    }
}

if (!$dbError) {
    $medicines = $conn->query("SELECT MedicineID, MedicineName, SellingPrice, StockQuantity FROM medicine WHERE StockQuantity > 0 ORDER BY MedicineName");
    $customers = $conn->query("SELECT CustomerID, CONCAT(FirstName, ' ', LastName) AS CustomerName FROM customer ORDER BY FirstName, LastName");
    $staff = $conn->query("SELECT StaffID, CONCAT(FirstName, ' ', LastName, ' - ', Position) AS StaffName FROM staff ORDER BY FirstName, LastName");
    $sales = $conn->query(
        "SELECT sa.SaleID, sa.SaleDate, sa.TotalAmount,
                COALESCE(CONCAT(c.FirstName, ' ', c.LastName), 'Walk-in Customer') AS CustomerName,
                CONCAT(st.FirstName, ' ', st.LastName) AS StaffName
         FROM sales sa
         LEFT JOIN customer c ON sa.CustomerID = c.CustomerID
         JOIN staff st ON sa.StaffID = st.StaffID
         ORDER BY sa.SaleDate DESC
         LIMIT 10"
    );
}

page_header("Gilead Pharmacy - Sales", "sales");
?>

<?php if ($dbError): ?>
    <?php show_db_error($dbError); ?>
<?php else: ?>
    <section class="page-title">
        <div>
            <p class="eyebrow">Checkout</p>
            <h1>Record Sale</h1>
        </div>
    </section>

    <section class="split-layout">
        <div class="card">
            <h2>New Sale</h2>
            <?php if ($message): ?>
                <div class="alert <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST" action="sales.php">
                <label>Medicine *</label>
                <select name="medicine_id" required>
                    <option value="">Select medicine</option>
                    <?php while ($medicines && $row = $medicines->fetch_assoc()): ?>
                        <option value="<?php echo $row['MedicineID']; ?>">
                            <?php echo htmlspecialchars($row['MedicineName']); ?> - GHS <?php echo number_format($row['SellingPrice'], 2); ?> (<?php echo $row['StockQuantity']; ?> in stock)
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Quantity *</label>
                <input type="number" min="1" name="quantity" required>

                <label>Customer</label>
                <select name="customer_id">
                    <option value="0">Walk-in customer</option>
                    <?php while ($customers && $row = $customers->fetch_assoc()): ?>
                        <option value="<?php echo $row['CustomerID']; ?>"><?php echo htmlspecialchars($row['CustomerName']); ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Staff *</label>
                <select name="staff_id" required>
                    <option value="">Select staff member</option>
                    <?php while ($staff && $row = $staff->fetch_assoc()): ?>
                        <option value="<?php echo $row['StaffID']; ?>"><?php echo htmlspecialchars($row['StaffName']); ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit">Record Sale</button>
            </form>
        </div>

        <div class="card">
            <h2>Recent Sales</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Staff</th>
                        <th>Total</th>
                    </tr>
                    <?php if ($sales && $sales->num_rows > 0): ?>
                        <?php while ($row = $sales->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['SaleID']); ?></td>
                                <td><?php echo htmlspecialchars($row['SaleDate']); ?></td>
                                <td><?php echo htmlspecialchars($row['CustomerName']); ?></td>
                                <td><?php echo htmlspecialchars($row['StaffName']); ?></td>
                                <td>GHS <?php echo number_format($row['TotalAmount'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No sales recorded yet.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php page_footer($conn); ?>
