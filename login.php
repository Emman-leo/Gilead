<?php
require "db.php";
require "auth.php";

if (current_user()) {
    header("Location: index.php");
    exit;
}

$message = "";

if (!$dbError && $_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($username === "" || $password === "") {
        $message = "Enter your username and password.";
    } else {
        $stmt = $conn->prepare("SELECT UserID, FullName, Username, PasswordHash, Role FROM users WHERE Username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['PasswordHash'])) {
            $_SESSION['user'] = [
                'UserID' => $user['UserID'],
                'FullName' => $user['FullName'],
                'Username' => $user['Username'],
                'Role' => $user['Role']
            ];
            header("Location: index.php");
            exit;
        }

        $message = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gilead Pharmacy - Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
<main class="login-shell">
    <section class="login-panel">
        <div class="login-copy">
            <span class="brand-mark">+</span>
            <p class="eyebrow">Secure access</p>
            <h1>Gilead Pharmacy Dashboard</h1>
            <p>Manage inventory, suppliers, categories, and sales from one clean workspace.</p>
        </div>

        <form class="login-card" method="POST" action="login.php">
            <h2>Sign In</h2>

            <?php if ($dbError): ?>
                <div class="alert error"><?php echo htmlspecialchars($dbError); ?></div>
            <?php elseif ($message): ?>
                <div class="alert error"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <label>Username</label>
            <input type="text" name="username" autocomplete="username" required>

            <label>Password</label>
            <input type="password" name="password" autocomplete="current-password" required>

            <button type="submit">Login</button>
            <p class="login-hint">
                Don't have an account?
                <a href="signup.php">Create one</a>
            </p>
        </form>
    </section>
</main>
</body>
</html>
<?php if ($conn) { $conn->close(); } ?>
