
<?php

session_start();

// Verify authentication.
if (empty($_SESSION["authenticated"])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars(
    $_SESSION["username"],
    ENT_QUOTES,
    'UTF-8'
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>

    <h1>Welcome, <?= $username ?>!</h1>

    <p>Authentication successful.</p>

    <p>Your PHP session is active.</p>

    <a href="logout.php">Logout</a>

</body>
</html>
