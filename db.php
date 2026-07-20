<?php
// ============================================================
// db.php - Database driver connection
// Phase 8: Web Interface Integration
// ============================================================

$DB_HOST = "sql313.byetcluster.com";   // your real InfinityFree MySQL hostname
$DB_USER = "if0_42449238";             // your real InfinityFree MySQL username
$DB_PASS = "PUT_YOUR_CPANEL_PASSWORD_HERE";
$DB_NAME = "if0_42449238_gilead";      // your real InfinityFree database name

mysqli_report(MYSQLI_REPORT_OFF); // avoid uncaught exceptions on connect failure; use connect_error below instead

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
