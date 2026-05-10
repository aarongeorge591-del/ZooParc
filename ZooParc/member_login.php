<?php
session_start();
include 'php/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, full_name, password FROM volunteers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['volunteer_id'] = $user['id'];
            $_SESSION['volunteer_name'] = $user['full_name'];
            header("Location: member_dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Email not registered.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Member Login - ZooParc</title>
<link rel="stylesheet" href="css/style.css">
<style>
body, html {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #e8f5e9; /* very light green page background */
    color: #1f4e79; /* dark green text */
}

/* Header */
header {
    background-color: #27ae60; /* green header */
    padding: 15px 0;
    text-align: center;
}

header h1 {
    margin: 0;
    color: white;
}

nav ul {
    list-style: none;
    display: flex;
    justify-content: center;
    padding: 0;
    margin: 10px 0 0 0;
}

nav ul li {
    margin: 0 20px;
}

nav ul li a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

nav ul li a.active {
    text-decoration: underline;
}

/* Login box */
.container {
    max-width: 400px;
    margin: 50px auto;
    background-color: white; /* clean white box */
    color: #1f4e79; /* dark green text inside box */
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    border: 2px solid #27ae60; /* green border accent */
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #27ae60; /* green heading */
}

form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #1f4e79;
}

form input[type="email"],
form input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #27ae60; /* green border */
    background-color: #f9f9f9; /* subtle off-white input */
    color: #1f4e79;
}

form input[type="submit"] {
    width: 100%;
    padding: 12px;
    background-color: #27ae60; /* green button */
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}

form input[type="submit"]:hover {
    background-color: #1f4e79; /* dark green hover */
}

.error {
    background-color: #e74c3c; /* red error box */
    color: white;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
}
</style>
</head>
<body>

<header>
    <h1>ZooParc Zoological Park</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="programs.php">Programs</a></li>
            <li><a href="food.php">Food</a></li>
            <li><a href="member_login.php" class="active">Member Login</a></li>
            <li><a href="admin_login.php">Admin Login</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>Member Login</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <input type="submit" value="Login">
    </form>
</div>

</body>
</html>
