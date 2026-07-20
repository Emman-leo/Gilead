<?php
require "db.php";
require "layout.php";
require_login();

$message = "";
$messageType = "";
$categories = null;

if (!$dbError && $_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['category_name'] ?? "");
    $description = trim($_POST['description'] ?? "");

    if ($name === "") {
        $message = "Category name is required.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO category (CategoryName, Description) VALUES (?, NULLIF(?, ''))");
        $stmt->bind_param("ss", $name, $description);

        if ($stmt->execute()) {
            $message = "Category added successfully.";
            $messageType = "success";
        } else {
            $message = "Could not add category: " . $stmt->error;
            $messageType = "error";
        }
        $stmt->close();
    }
}

if (!$dbError) {
    $categories = $conn->query(
        "SELECT c.CategoryID, c.CategoryName, c.Description, COUNT(m.MedicineID) AS MedicineCount
         FROM category c
         LEFT JOIN medicine m ON c.CategoryID = m.CategoryID
         GROUP BY c.CategoryID, c.CategoryName, c.Description
         ORDER BY c.CategoryName"
    );
}

page_header("Gilead Pharmacy - Categories", "categories");
?>

<?php if ($dbError): ?>
    <?php show_db_error($dbError); ?>
<?php else: ?>
    <section class="page-title">
        <div>
            <p class="eyebrow">Inventory Setup</p>
            <h1>Categories</h1>
        </div>
    </section>

    <section class="split-layout">
        <div class="card">
            <h2>Add Category</h2>
            <?php if ($message): ?>
                <div class="alert <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST" action="categories.php">
                <label>Category Name *</label>
                <input type="text" name="category_name" required>

                <label>Description</label>
                <textarea name="description" rows="4"></textarea>

                <button type="submit">Save Category</button>
            </form>
        </div>

        <div class="card">
            <h2>Category List</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Medicines</th>
                    </tr>
                    <?php if ($categories && $categories->num_rows > 0): ?>
                        <?php while ($row = $categories->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['CategoryName']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['Description']); ?></td>
                                <td><?php echo htmlspecialchars($row['MedicineCount']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No categories found.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php page_footer($conn); ?>
