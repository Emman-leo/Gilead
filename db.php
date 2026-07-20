<?php
// ============================================================
// db.php - Database driver connection
// Phase 8: Web Interface Integration
// ============================================================

$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_NAME = getenv('DB_NAME') ?: 'gilead';
$DB_PORT = getenv('DB_PORT') ?: 3307;

$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

mysqli_report(MYSQLI_REPORT_OFF);


$dbError = null;

if ($conn->connect_error) {
    $dbError = 'Database connection failed: ' . $conn->connect_error;
    $conn = null;
}
?>
