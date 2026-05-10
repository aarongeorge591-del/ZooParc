<?php
include 'php/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Food Outlets - ZooParc</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* General */
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: white;
        }

        /* Header (always visible) */
        header {
            background-color: #2a7f62; 
            color: white;
            padding: 15px 0;
            position: relative;
            z-index: 10;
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

        /* Background slideshow */
        .bg-slideshow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-size: cover;
            background-position: center;
            transition: background-image 1.5s ease-in-out;
        }

        /* Overlay for readability */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,50,0,0.5); /* dark green overlay */
            z-index: 0;
        }

        /* Container for content */
        .container {
            position: relative;
            z-index: 1;
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        h1 {
            text-align: center;
            color: white; /* green heading */
            margin-bottom: 20px;
        }

        /* Scrollable food outlets box */
        .food-box {
            background-color: rgba(39, 174, 96, 0.9); /* semi-transparent green */
            border-radius: 12px;
            padding: 20px;
            max-height: 500px; /* scrollable box height */
            overflow-y: auto;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .food-card {
            background-color: rgba(255,255,255,0.95); /* white card for readability */
            color: #2c3e50;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .food-card h2 {
            margin-top: 0;
            color: #27ae60;
        }

        .food-card p {
            margin: 5px 0;
        }

        @media (max-width: 768px) {
            .container {
                width: 95%;
                margin: 20px auto;
            }

            .food-box {
                max-height: 400px;
            }
        }
    </style>
</head>
<body>

<!-- Background slideshow -->
<div class="bg-slideshow" id="bg-slideshow"></div>

<!-- Overlay -->
<div class="overlay"></div>

<!-- Header -->
<header>
    <div class="logo">
        <h1>ZooParc Zoological Park</h1>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="programs.php">Programs</a></li>
            <li><a href="volunteer.php">Volunteer</a></li>
            <li><a href="food.php" class="active">Food</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<!-- Main Content -->
<div class="container">
    <h1>ZooParc Food Outlets</h1>

    <div class="food-box">
        <?php
        $stmt = $conn->prepare("SELECT name, type, location, opening_hours FROM food_outlets");
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="food-card">';
                echo '<h2>' . htmlspecialchars($row['name']) . '</h2>';
                echo '<p><strong>Type:</strong> ' . htmlspecialchars($row['type']) . '</p>';
                echo '<p><strong>Location:</strong> ' . htmlspecialchars($row['location']) . '</p>';
                echo '<p><strong>Opening Hours:</strong> ' . htmlspecialchars($row['opening_hours']) . '</p>';
                echo '</div>';
            }
        } else {
            echo '<p>No food outlets found.</p>';
        }
        ?>
    </div>
</div>

<!-- JS Slideshow -->
<script>
const images = [
    'images/food1.jpg',
    'images/food2.jpg',
    'images/food3.jpg',
    'images/food4.jpg'
];

let index = 0;
const bg = document.getElementById('bg-slideshow');

function changeBackground() {
    bg.style.backgroundImage = `url('${images[index]}')`;
    index = (index + 1) % images.length;
}

// Initial display
changeBackground();
// Change every 6 seconds
setInterval(changeBackground, 6000);
</script>

</body>
</html>
