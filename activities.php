<?php
include_once 'includes/db_connect.php';
include_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities & Experiences - The Astral Haven</title>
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
            <h1>Unforgettable Nairobi Experiences</h1>
        </div>
    </header>

    <main class="container">
        <p style="text-align: center; max-width: 800px; margin: 0 auto 3rem auto;">Immerse yourself in the vibrant culture and breathtaking nature of Nairobi. The Astral Haven is pleased to offer curated experiences to make your stay truly memorable. To book an activity, please log in and visit your profile or contact our concierge.</p>
        
        <div class="room-listing"> <?php
            $sql = "SELECT * FROM activities ORDER BY name ASC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='room-list-item'>";
                    echo "<img src='" . htmlspecialchars($row['image_url']) . "' alt='" . htmlspecialchars($row['name']) . "'>";
                    echo "<div class='room-details'>";
                    echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                    echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                    echo "<div class='room-price'>KES " . number_format($row['price'], 2) . " per person</div>";
                    
                    // The activity_bookings table exists but for simplicity on the front-end,
                    // we direct users to their profile or to log in to inquire about booking.
                    // A more advanced version would have a dedicated activity booking form.
                    if (is_logged_in()) {
                         echo "<a href='profile.php' class='btn'>Inquire Now</a>";
                    } else {
                         echo "<a href='login.php' class='btn'>Login to Inquire</a>";
                    }
                   
                    echo "</div>"; // end room-details
                    echo "</div>"; // end room-list-item
                }
            } else {
                echo "<p>No activities are available at the moment. Please check back later.</p>";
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