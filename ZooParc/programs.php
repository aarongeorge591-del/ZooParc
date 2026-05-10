<?php
include 'php/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ZooParc Programs</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
    <style>
        /* Container & body styling to match Home page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
            color: #2a7f62;
        }

       
        .program {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        
        .program h2 {
            margin-top: 0;
            color: #2ecc71; 

        .program p {
            margin: 5px 0;
        }

        .program span {
            font-weight: bold;
        }

        
        @media (max-width: 768px) {
            .container {
                width: 95%;
                margin: 20px auto;
            }
        }
    </style>
</head>
<body>

<!-- HEADER: same as index.php -->
<header>
    <div class="logo">
        <h1>ZooParc Zoological Park</h1>
    </div>
    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="programs.php" class="active">Programs</a></li>
            <li><a href="volunteer.php">Volunteer</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h1>ZooParc Programs</h1>

    <?php
    $stmt = $conn->prepare("SELECT id, name, description, date, time, location FROM programs");
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="program">';
            echo '<h2>' . htmlspecialchars($row['name']) . '</h2>';
            echo '<p>' . htmlspecialchars($row['description']) . '</p>';
            echo '<p><span>Date:</span> ' . $row['date'] . ' <span>Time:</span> ' . $row['time'] . '</p>';
            echo '<p><span>Location:</span> ' . htmlspecialchars($row['location']) . '</p>';
            echo '</div>';
        }
    } else {
        echo '<p>No programs found.</p>';
    }
    ?>
</div>

</body>
</html>
