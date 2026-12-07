
<?php
// Start PHP session.
session_start();

// Demo credentials - LOCAL LAB ONLY.
$valid_username = "admin";
$valid_password = "Lab@12345";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve submitted credentials.
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    // Validate credentials.
    if (
        hash_equals($valid_username, $username) &&
        hash_equals($valid_password, $password)
    ) {

        // Regenerate session ID after authentication.
        session_regenerate_id(true);

        // Mark user as authenticated.
        $_SESSION["authenticated"] = true;
        $_SESSION["username"] = $username;

        // Redirect to protected dashboard.
        header("Location: dashboard.php");
        exit();

    } else {

        // Invalid credentials.
        http_response_code(401);
        $message = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Security Lab - Login</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #151a23;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-box {
            background: #222b38;
            padding: 35px;
            border-radius: 12px;
            width: 300px;
        }

        h2 {
            text-align: center;
        }

        input, button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            box-sizing: border-box;
            border-radius: 5px;
        }

        input {
            border: 1px solid #555;
        }

        button {
            background: #1685e8;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: #ff6868;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>🔐 Security Lab</h2>

    <p>Login to your local laboratory</p>

    <?php if ($message): ?>
        <p class="error">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">Login</button>

    </form>

</div>

</body>
</html>
