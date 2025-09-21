<?php include_once 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Astral Haven - Luxury Hotel in Nairobi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <header>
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
        <div class="hero">
            <h1>Experience Nairobi's Finest Luxury</h1>
            <p>Where modern elegance meets Afro-centric warmth.</p>
            <a href="rooms.php" class="btn">Explore Rooms</a>
        </div>
    </header>

    <main>
        <section class="about">
            <h2>Welcome to The Astral Haven</h2>
            <p>Nestled in the heart of Nairobi, The Astral Haven offers a unique blend of sophisticated luxury and authentic Kenyan hospitality. Our hotel is a sanctuary of comfort, providing stunning views of the city skyline and the nearby Nairobi National Park. Discover a world of elegance, inspired by the vibrant culture and rich heritage of Kenya.</p>
            
        </section>

        <section class="featured-rooms">
            <h2>Our Signature Rooms</h2>
            <div class="room-container">
                <div class="room-card">
                    <img src="assets/images/room_savannah.jpg" alt="Savannah Deluxe King Room">
                    <h3>Savannah Deluxe King</h3>
                    <p>Breathtaking views of the Nairobi National Park.</p>
                    <a href="rooms.php" class="btn-secondary">View Details</a>
                </div>
                 <div class="room-card">
                    <img src="assets/images/room_acacia.jpg" alt="Acacia Business Suite">
                    <h3>Acacia Business Suite</h3>
                    <p>The perfect blend of comfort and productivity.</p>
                    <a href="rooms.php" class="btn-secondary">View Details</a>
                </div>
                 <div class="room-card">
                    <img src="assets/images/room_presidential.jpg" alt="The Baobab Presidential Suite">
                    <h3>The Baobab Presidential Suite</h3>
                    <p>The ultimate expression of luxury and space.</p>
                    <a href="rooms.php" class="btn-secondary">View Details</a>
                </div>
            </div>
        </section>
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
    <script src="assets/js/main.js"></script>
</body>
</html>