
<?php

session_start();

require_once "connect.php";
require_once "config/database.php";

$message = "";

if (isset($_POST['loginnew'])) {

    // Get login details
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find user by email
    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $conn->prepare($sql);

    // Execute query
    $stmt->execute([
        ':email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify password
    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];

        header("Location: dashboard.php");
        exit;

    } else {

        $message = "Invalid email address or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Login | Ecom Store</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>Ecom Store</h1>

    <nav>
        <a href="loginnew.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<main>

    <h2>Customer Login</h2>

    <?php if (!empty($message)): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form action="loginnew.php" method="POST" class="account-form">

        <label>Email Address:</label>

        <input
            type="email"
            name="email"
            required
        >

        <label>Password:</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit" name="loginnew">
            Login
        </button>

    </form>

</main>

<footer>
    <p>&copy; 2026 Ecom Store. All Rights Reserved.</p>
</footer>

</body>
</html>
