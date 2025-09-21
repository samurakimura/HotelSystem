<?php
include_once 'includes/db_connect.php';
include_once 'includes/functions.php';

require_login(); // Ensure user is logged in

$user_id = $_SESSION['user_id'];

// Fetch user's bookings
$bookings_sql = "SELECT b.id, r.room_type, b.check_in_date, b.check_out_date, b.total_price, b.status 
                 FROM bookings b 
                 JOIN rooms r ON b.room_id = r.id 
                 WHERE b.user_id = ? 
                 ORDER BY b.booked_at DESC";
$stmt = $conn->prepare($bookings_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings_result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - The Astral Haven</title>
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
    </header>
    
    <main class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>

        <?php if(isset($_GET['booking']) && $_GET['booking'] == 'success'): ?>
            <p class="message success">Your booking request has been received! Its status is 'pending' and will be confirmed by our team shortly.</p>
        <?php endif; ?>

        <div class="profile-content">
            <h3>My Booking History</h3>
            <?php if ($bookings_result->num_rows > 0): ?>
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Room Type</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total Price (KES)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['room_type']); ?></td>
                                <td><?php echo date("d M, Y", strtotime($booking['check_in_date'])); ?></td>
                                <td><?php echo date("d M, Y", strtotime($booking['check_out_date'])); ?></td>
                                <td><?php echo number_format($booking['total_price'], 2); ?></td>
                                <td><span class="status-<?php echo strtolower($booking['status']); ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You have no bookings yet. <a href="rooms.php">Explore our rooms</a> to make your first booking!</p>
            <?php endif; ?>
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