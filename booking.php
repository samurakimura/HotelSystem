<?php
include_once 'includes/db_connect.php';
include_once 'includes/functions.php';

require_login(); // Only logged-in users can book

$room_id = isset($_GET['room_id']) ? intval($_GET['room_id']) : 0;
$room = null;
$message = '';

if ($room_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ? AND status = 'available'");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $room = $result->fetch_assoc();
    } else {
        $message = "Error: Room is not available or does not exist.";
    }
    $stmt->close();
} else {
     $message = "Error: Invalid room selection.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_booking'])) {
    $user_id = $_SESSION['user_id'];
    $check_in = sanitize_input($_POST['check_in_date']);
    $check_out = sanitize_input($_POST['check_out_date']);

    // Server-side validation
    if (empty($check_in) || empty($check_out) || $check_out <= $check_in) {
        $message = "Error: Please select valid check-in and check-out dates.";
    } else {
        $check_in_date = new DateTime($check_in);
        $check_out_date = new DateTime($check_out);
        $interval = $check_in_date->diff($check_out_date);
        $num_nights = $interval->days;

        if ($num_nights > 0 && $room) {
            $total_price = $num_nights * $room['price_per_night'];

            $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, check_in_date, check_out_date, total_price, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt->bind_param("iissd", $user_id, $room_id, $check_in, $check_out, $total_price);
            
            if ($stmt->execute()) {
                // Optionally update room status to 'occupied' here or have admin confirm first
                header("Location: profile.php?booking=success");
                exit();
            } else {
                $message = "Error: Could not process your booking. Please try again.";
            }
            $stmt->close();
        } else {
            $message = "Error: Invalid date range or room data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Room - The Astral Haven</title>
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
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Confirm Your Booking</h2>
        <?php if ($message): ?>
            <p class="message error"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if ($room): ?>
            <div class="booking-summary">
                <h3>You are booking: <?php echo htmlspecialchars($room['room_type']); ?></h3>
                <img src="<?php echo htmlspecialchars($room['image_url']); ?>" alt="<?php echo htmlspecialchars($room['room_type']); ?>" style="max-width: 400px; border-radius: 8px;">
                <p><?php echo htmlspecialchars($room['description']); ?></p>
                <p><strong>Price per night:</strong> KES <?php echo number_format($room['price_per_night'], 2); ?></p>
            </div>
            
            <form action="booking.php?room_id=<?php echo $room_id; ?>" method="post" class="styled-form" id="booking-form">
                <div class="form-group">
                    <label for="check_in_date">Check-in Date:</label>
                    <input type="date" id="check_in_date" name="check_in_date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="check_out_date">Check-out Date:</label>
                    <input type="date" id="check_out_date" name="check_out_date" required>
                </div>
                <div class="form-group">
                    <p>Total Nights: <span id="total-nights">0</span></p>
                    <p>Total Price: KES <span id="total-price">0.00</span></p>
                </div>
                <input type="hidden" id="price-per-night" value="<?php echo $room['price_per_night']; ?>">
                <button type="submit" name="confirm_booking" class="btn">Confirm Booking</button>
            </form>
        <?php else: ?>
            <p>Please <a href="rooms.php">select an available room</a> to proceed with a booking.</p>
        <?php endif; ?>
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