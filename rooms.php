<?php
include_once 'includes/db_connect.php';
include_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Rooms - The Astral Haven</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <header class="page-header">
        <nav>
             <a href="index.php" class="logo">The Astral Haven</a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="rooms.php">Rooms</a></li>
                <li><a href="activities.php">Activities</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
         <div class="hero-small">
            <h1>Our Luxurious Rooms & Suites</h1>
        </div>
    </header>

    <main class="container">
        <div class="room-listing">
            <?php
            $sql = "SELECT * FROM rooms ORDER BY price_per_night ASC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='room-list-item'>";
                    echo "<img src='" . htmlspecialchars($row['image_url']) . "' alt='" . htmlspecialchars($row['room_type']) . "'>";
                    echo "<div class='room-details'>";
                    echo "<h3>" . htmlspecialchars($row['room_type']) . "</h3>";
                    echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                    echo "<div class='room-meta'>";
                    echo "<span>Capacity: " . htmlspecialchars($row['capacity']) . " guests</span>";
                    echo "<span>Status: <strong class='" . htmlspecialchars($row['status']) . "'>" . ucfirst(htmlspecialchars($row['status'])) . "</strong></span>";
                    echo "</div>";
                    echo "<div class='room-price'>KES " . number_format($row['price_per_night'], 2) . " / night</div>";
                    if ($row['status'] == 'available') {
                        echo "<a href='booking.php?room_id=" . $row['id'] . "' class='btn'>Book Now</a>";
                    } else {
                        echo "<a href='#' class='btn disabled'>Unavailable</a>";
                    }
                    echo "</div>"; // end room-details
                    echo "</div>"; // end room-list-item
                }
            } else {
                echo "<p>No rooms available at the moment. Please check back later.</p>";
            }
            $conn->close();
            ?>
        </div>
    </main>

    <footer>
        
        <div class="footer-container">
        <div class="footer-column">
            <h3>The Astral Haven</h3>
            <p>Experience the heart of Nairobi with a blend of modern luxury and authentic Kenyan warmth.</p>
        </div>
        <div class="footer-column">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="rooms.php">Our Rooms</a></li>
                <li><a href="activities.php">Experiences</a></li>
                <li><a href="booking.php">Make a Booking</a></li>
                <li><a href="login.php">Customer Login</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Contact Us</h4>
            <p><i class="fa-solid fa-location-dot"></i> George Padmore Road, Kilimani</p>
            <p>Nairobi, Kenya</p>
            <p><i class="fa-solid fa-phone"></i> +254 712 345 678</p>
            <p><i class="fa-solid fa-envelope"></i> reservations@astralhaven.com</p>
        </div>
        <div class="footer-column">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> The Astral Haven. All Rights Reserved.</p>
    </div>
    </footer>
</body>
</html>