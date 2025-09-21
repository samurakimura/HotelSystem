<?php
include_once __DIR__ . '/../includes/db_connect.php';
include_once 'includes/header.php';

require_role(['admin', 'manager', 'customercare']);

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_status = sanitize_input($_POST['status']);

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $booking_id);
    $stmt->execute();
    $stmt->close();
    // Redirect to avoid form resubmission
    header("Location: manage_bookings.php");
    exit();
}
?>

<?php include 'includes/sidebar.php'; ?>

<div class="content-body">
    <h3>Manage Bookings</h3>
    <table class="styled-table">
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT b.id, u.full_name, r.room_type, b.check_in_date, b.check_out_date, b.total_price, b.status 
                    FROM bookings b
                    JOIN users u ON b.user_id = u.id
                    JOIN rooms r ON b.room_id = r.id
                    ORDER BY b.booked_at DESC";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                    <td><?php echo date("d M, Y", strtotime($row['check_in_date'])); ?></td>
                    <td><?php echo date("d M, Y", strtotime($row['check_out_date'])); ?></td>
                    <td>KES <?php echo number_format($row['total_price'], 2); ?></td>
                    <td><span class="status-<?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></span></td>
                    <td>
                        <form action="manage_bookings.php" method="post" style="display: flex; gap: 5px;">
                            <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                            <select name="status">
                                <option value="pending" <?php if($row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                                <option value="confirmed" <?php if($row['status'] == 'confirmed') echo 'selected'; ?>>Confirmed</option>
                                <option value="cancelled" <?php if($row['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn-small">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>