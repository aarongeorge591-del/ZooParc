<?php
include 'php/db_connect.php';
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone = trim($_POST['phone']);
    $reg_date = date("Y-m-d H:i:s");

    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO volunteers (name, email, password, phone, registration_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $hashed_password, $phone, $reg_date);

    if ($stmt->execute()) {
        $message = "Registration successful! You can now log in.";
    } else {
        $message = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volunteer Registration - ZooParc</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
        // JS validation
        function validateForm() {
            var name = document.forms["volunteerForm"]["name"].value;
            var email = document.forms["volunteerForm"]["email"].value;
            var password = document.forms["volunteerForm"]["password"].value;
            var phone = document.forms["volunteerForm"]["phone"].value;
            var emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

            if (name == "" || email == "" || password == "" || phone == "") {
                alert("All fields are required.");
                return false;
            }

            if (!email.match(emailPattern)) {
                alert("Please enter a valid email.");
                return false;
            }

            if (password.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }

            return true;
        }
    </script>
    <style>
        /* Page styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        /* Header same as Home page */
        header {
            background-color: #1e5e45;
            color: white;
            padding: 15px 0;
        }

        header .logo h1 {
            margin: 0;
            text-align: center;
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

        /* Centered container for form */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 80vh;
        }

        /* Embossed card style */
        .form-card {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .form-card h1 {
            margin-bottom: 30px;
            color: #1e5e45;
        }

        .form-card input[type="text"],
        .form-card input[type="password"] {
            width: 90%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .form-card input[type="submit"] {
            background-color: #2ecc71; 
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .form-card input[type="submit"]:hover {
            background-color: #27ae60;
        }

        .form-card p {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Header -->
<header>
    <div class="logo">
        <h1>ZooParc Zoological Park</h1>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="programs.php">Programs</a></li>
            <li><a href="volunteer.php" class="active">Volunteer</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<!-- Main Content -->
<div class="container">
    <div class="form-card">
        <h1>Volunteer Registration</h1>
        <?php if($message != "") { echo "<p>$message</p>"; } ?>

        <form name="volunteerForm" method="POST" onsubmit="return validateForm()">
            <input type="text" id="name" name="name" placeholder="Full Name"><br>
            <input type="text" id="email" name="email" placeholder="Email"><br>
            <input type="password" id="password" name="password" placeholder="Password"><br>
            <input type="text" id="phone" name="phone" placeholder="Phone Number"><br>
            <input type="submit" value="Register">
        </form>
    </div>
</div>

</body>
</html>
