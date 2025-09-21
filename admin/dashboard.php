<?php
include_once __DIR__ . '/../includes/db_connect.php';
include_once 'includes/header.php'; // This includes functions.php which starts the session

// This is the main entry point for the admin panel. All staff roles are allowed here.
require_role(['admin', 'manager', 'customercare', 'accounts', 'hr', 'it']);

// Fetch some stats for the dashboard
// Total rooms
$total_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch_assoc()['count'];
// Available rooms
$available_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE status = 'available'")->fetch_assoc()['count'];
// Occupancy Rate
$occupancy_rate = ($total_rooms > 0) ? (($total_rooms - $available_rooms) / $total_rooms) * 100 : 0;
// Pending Bookings
$pending_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch_assoc()['count'];
// Total Revenue (from confirmed bookings)
$total_revenue = $conn->query("SELECT SUM(total_price) as sum FROM bookings WHERE status = 'confirmed'")->fetch_assoc()['sum'];

?>

<?php include 'includes/sidebar.php'; ?>

<div class="content-body">
    <h3>Dashboard Overview</h3>
    <div class="dashboard-stats">
        <div class="stat-card">
            <h4>Total Rooms</h4>
            <p><?php echo $total_rooms; ?></p>
        </div>
        <div class="stat-card">
            <h4>Available Rooms</h4>
            <p><?php echo $available_rooms; ?></p>
        </div>
        <div class="stat-card">
            <h4>Occupancy Rate</h4>
            <p><?php echo round($occupancy_rate, 2); ?>%</p>
        </div>
        <div class="stat-card">
            <h4>Pending Bookings</h4>
            <p><?php echo $pending_bookings; ?></p>
        </div>
         <div class="stat-card">
            <h4>Total Revenue</h4>
            <p>KES <?php echo number_format($total_revenue ?? 0, 2); ?></p>
        </div>
    </div>
    
    <div class="dashboard-section">
        <h3>Recent Bookings</h3>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Room Type</th>
                    <th>Check-in</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent_bookings_sql = "SELECT u.full_name, r.room_type, b.check_in_date, b.status 
                                        FROM bookings b
                                        JOIN users u ON b.user_id = u.id
                                        JOIN rooms r ON b.room_id = r.id
                                        ORDER BY b.booked_at DESC LIMIT 5";
                $result = $conn->query($recent_bookings_sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['room_type']) . "</td>";
                        echo "<td>" . date("d M, Y", strtotime($row['check_in_date'])) . "</td>";
                        echo "<td><span class='status-" . strtolower($row['status']) . "'>" . ucfirst($row['status']) . "</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No recent bookings found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>