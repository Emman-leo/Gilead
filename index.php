<?php
require "db.php";
require "layout.php";
require_login();

$lowStockThreshold = 50;
$search = trim($_GET['search'] ?? "");
$categoryFilter = intval($_GET['category_id'] ?? 0);
$result = null;
$categories = null;
$stats = [
    'medicines' => 0,
    'stock' => 0,
    'low_stock' => 0,
    'expiring' => 0,
    'sales_total' => 0
];

if (!$dbError) {
    $stats['medicines'] = (int) ($conn->query("SELECT COUNT(*) AS total FROM medicine")->fetch_assoc()['total'] ?? 0);
    $stats['stock'] = (int) ($conn->query("SELECT COALESCE(SUM(StockQuantity), 0) AS total FROM medicine")->fetch_assoc()['total'] ?? 0);
    $stats['low_stock'] = (int) ($conn->query("SELECT COUNT(*) AS total FROM medicine WHERE StockQuantity < $lowStockThreshold")->fetch_assoc()['total'] ?? 0);
    $stats['expiring'] = (int) ($conn->query("SELECT COUNT(*) AS total FROM medicine WHERE ExpiryDate <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)")->fetch_assoc()['total'] ?? 0);
    $stats['sales_total'] = (float) ($conn->query("SELECT COALESCE(SUM(TotalAmount), 0) AS total FROM sales")->fetch_assoc()['total'] ?? 0);
    $categories = $conn->query("SELECT CategoryID, CategoryName FROM category ORDER BY CategoryName");

    $sql = "SELECT m.MedicineID, m.MedicineName, c.CategoryName, s.SupplierName,
                   m.SellingPrice, m.StockQuantity, m.ExpiryDate, m.BatchNumber
            FROM medicine m
            JOIN category c ON m.CategoryID = c.CategoryID
            JOIN supplier s ON m.SupplierID = s.SupplierID";
    $conditions = [];
    $types = "";
    $params = [];

    if ($search !== "") {
        $conditions[] = "(m.MedicineName LIKE ? OR m.BatchNumber LIKE ? OR s.SupplierName LIKE ?)";
        $like = "%" . $search . "%";
        $types .= "sss";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($categoryFilter > 0) {
        $conditions[] = "m.CategoryID = ?";
        $types .= "i";
        $params[] = $categoryFilter;
    }

    if ($conditions) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY m.MedicineID";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
    }
}

page_header("Gilead Pharmacy - Inventory", "inventory");
?>

<?php if ($dbError): ?>
    <?php show_db_error($dbError); ?>
<?php else: ?>
    <section class="page-title">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1>Medicine Inventory</h1>
        </div>
        <a class="button" href="add_medicine.php">Add Medicine</a>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <span>Total Medicines</span>
            <strong><?php echo $stats['medicines']; ?></strong>
        </div>
        <div class="stat-card">
            <span>Units in Stock</span>
            <strong><?php echo $stats['stock']; ?></strong>
        </div>
        <div class="stat-card warning">
            <span>Low Stock</span>
            <strong><?php echo $stats['low_stock']; ?></strong>
        </div>
        <div class="stat-card danger">
            <span>Expiring Soon</span>
            <strong><?php echo $stats['expiring']; ?></strong>
        </div>
        <div class="stat-card">
            <span>Total Sales</span>
            <strong>GHS <?php echo number_format($stats['sales_total'], 2); ?></strong>
        </div>
    </section>

    <section class="card">
        <div class="section-heading">
            <div>
                <h2>Inventory List</h2>
                <p class="muted">Search by medicine, batch number, or supplier.</p>
            </div>
        </div>

        <form class="filters" method="GET" action="index.php">
            <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search inventory">
            <select name="category_id">
                <option value="0">All categories</option>
                <?php while ($categories && $cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['CategoryID']; ?>" <?php echo $categoryFilter === (int) $cat['CategoryID'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['CategoryName']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Filter</button>
            <a class="button ghost" href="index.php">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Batch</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Expiry</th>
                    <th>Status</th>
                </tr>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
                            $stock = (int) $row['StockQuantity'];
                            $expiry = strtotime($row['ExpiryDate']);
                            $soon = $expiry <= strtotime("+90 days");
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['MedicineID']); ?></td>
                            <td><strong><?php echo htmlspecialchars($row['MedicineName']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['CategoryName']); ?></td>
                            <td><?php echo htmlspecialchars($row['SupplierName']); ?></td>
                            <td><?php echo htmlspecialchars($row['BatchNumber']); ?></td>
                            <td>GHS <?php echo number_format($row['SellingPrice'], 2); ?></td>
                            <td class="<?php echo $stock < $lowStockThreshold ? 'low-stock' : ''; ?>"><?php echo $stock; ?></td>
                            <td><?php echo htmlspecialchars($row['ExpiryDate']); ?></td>
                            <td>
                                <?php if ($stock < $lowStockThreshold): ?>
                                    <span class="badge low">Low Stock</span>
                                <?php elseif ($soon): ?>
                                    <span class="badge warn">Expiring</span>
                                <?php else: ?>
                                    <span class="badge ok">OK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9">No medicines match your filters.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </section>
<?php endif; ?>

<?php page_footer($conn); ?>
