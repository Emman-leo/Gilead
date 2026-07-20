<?php
require "db.php";
require "layout.php";
require_login();

$message = "";
$messageType = "";
$suppliers = null;

if (!$dbError && $_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['supplier_name'] ?? "");
    $contact = trim($_POST['contact_person'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $address = trim($_POST['address'] ?? "");

    if ($name === "" || $phone === "") {
        $message = "Supplier name and phone are required.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO supplier (SupplierName, ContactPerson, Phone, Email, Address)
             VALUES (?, ?, ?, NULLIF(?, ''), ?)"
        );
        $stmt->bind_param("sssss", $name, $contact, $phone, $email, $address);

        if ($stmt->execute()) {
            $message = "Supplier added successfully.";
            $messageType = "success";
        } else {
            $message = "Could not add supplier: " . $stmt->error;
            $messageType = "error";
        }
        $stmt->close();
    }
}

if (!$dbError) {
    $suppliers = $conn->query("SELECT SupplierID, SupplierName, ContactPerson, Phone, Email, Address FROM supplier ORDER BY SupplierName");
}

page_header("Gilead Pharmacy - Suppliers", "suppliers");
?>

<?php if ($dbError): ?>
    <?php show_db_error($dbError); ?>
<?php else: ?>
    <section class="page-title">
        <div>
            <p class="eyebrow">Directory</p>
            <h1>Suppliers</h1>
        </div>
    </section>

    <section class="split-layout">
        <div class="card">
            <h2>Add Supplier</h2>
            <?php if ($message): ?>
                <div class="alert <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST" action="suppliers.php">
                <label>Supplier Name *</label>
                <input type="text" name="supplier_name" required>

                <label>Contact Person</label>
                <input type="text" name="contact_person">

                <label>Phone *</label>
                <input type="text" name="phone" required>

                <label>Email</label>
                <input type="email" name="email">

                <label>Address</label>
                <textarea name="address" rows="3"></textarea>

                <button type="submit">Save Supplier</button>
            </form>
        </div>

        <div class="card">
            <h2>Supplier List</h2>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Phone</th>
                        <th>Email</th>
                    </tr>
                    <?php if ($suppliers && $suppliers->num_rows > 0): ?>
                        <?php while ($row = $suppliers->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['SupplierName']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['ContactPerson']); ?></td>
                                <td><?php echo htmlspecialchars($row['Phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['Email']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No suppliers found.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php page_footer($conn); ?>
