<?php
// FILE: C:\xampp\htdocs\HotelSystem\admin\reports.php

include_once __DIR__ . '/../includes/db_connect.php';
include_once 'includes/header.php';

// A crucial security check. Only these roles can view financial data.
require_role(['admin', 'manager', 'accounts']);

// --- PHP Logic for fetching report data ---

// Set default date range to the current month
$start_date = date('Y-m-01');
$end_date = date('Y-m-t');

// If the user submits the form, update the date range
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filter_dates'])) {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
}

// Prepare the SQL query to get confirmed bookings within the date range
$sql = "SELECT b.id, u.full_name, r.room_type, b.check_in_date, b.total_price, b.booked_at
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN rooms r ON b.room_id = r.id
        WHERE b.status = 'confirmed' AND b.check_in_date BETWEEN ? AND ?
        ORDER BY b.check_in_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

// Calculate totals
$total_revenue = 0;
$total_bookings = $result->num_rows;
while ($row = $result->fetch_assoc()) {
    $total_revenue += $row['total_price'];
}
// We need to reset the result pointer to loop through it again for the table display
$result->data_seek(0);

?>

<?php include 'includes/sidebar.php'; ?>

<div class="content-body">
    <h3>Financial Reports</h3>

    <div class="form-container">
        <h4>Filter by Check-in Date</h4>
        <form action="reports.php" method="post" class="styled-form-admin" style="flex-direction: row; gap: 15px; align-items: flex-end;">
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
            </div>
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
            </div>
            <button type="submit" name="filter_dates" class="btn">Filter</button>
        </form>
    </div>

    <div class="dashboard-stats" style="grid-template-columns: repeat(2, 1fr);">
        <div class="stat-card">
            <h4>Total Confirmed Bookings</h4>
            <p><?php echo $total_bookings; ?></p>
        </div>
        <div class="stat-card">
            <h4>Total Revenue for Period</h4>
            <p>KES <?php echo number_format($total_revenue, 2); ?></p>
        </div>
    </div>

    <h4>Confirmed Bookings from <?php echo date("d M, Y", strtotime($start_date)); ?> to <?php echo date("d M, Y", strtotime($end_date)); ?></h4>
    <table class="styled-table">
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Customer Name</th>
                <th>Room Type</th>
                <th>Check-in Date</th>
                <th>Revenue (KES)</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                        <td><?php echo date("d M, Y", strtotime($row['check_in_date'])); ?></td>
                        <td><?php echo number_format($row['total_price'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No confirmed bookings found for this period.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php include 'includes/footer.php'; ?>