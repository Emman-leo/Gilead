<?php
require "db.php";
require "auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$dbError) {

    $fullname = trim($_POST["fullname"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($fullname == "" || $username == "" || $password == "") {

        $message = "Please fill all fields.";

    } else {

        $check = $conn->prepare("SELECT UserID FROM users WHERE Username=?");
        $check->bind_param("s",$username);
        $check->execute();
        $check->store_result();

        if($check->num_rows>0){

            $message = "Username already exists.";

        } else {

            $hash = password_hash($password,PASSWORD_DEFAULT);

            $role = "Admin";

            $stmt = $conn->prepare("INSERT INTO users(FullName,Username,PasswordHash,Role) VALUES(?,?,?,?)");
            $stmt->bind_param("ssss",$fullname,$username,$hash,$role);

            if($stmt->execute()){

                header("Location: login.php");
                exit;

            }else{

                $message="Registration failed.";

            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

<div class="login-card">

<h2>Create Account</h2>

<?php if($message): ?>

<div class="alert error"><?php echo htmlspecialchars($message); ?></div>

<?php endif; ?>

<form method="POST">

<label>Full Name</label>
<input type="text" name="fullname" required>

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button>Create Account</button>

</form>

<br>

<a href="login.php">Already have an account?</a>

</div>

</body>
</html>