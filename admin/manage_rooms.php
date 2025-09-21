<?php
include_once __DIR__ . '/../includes/db_connect.php';
include_once 'includes/header.php';

require_role(['admin', 'manager']);

// Handle form submissions for adding/editing rooms
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_room'])) {
    $room_id = intval($_POST['room_id']);
    $room_type = sanitize_input($_POST['room_type']);
    $description = sanitize_input($_POST['description']);
    $price_per_night = floatval($_POST['price_per_night']);
    $capacity = intval($_POST['capacity']);
    $status = sanitize_input($_POST['status']);
    
    if ($room_id > 0) { // Update existing room
        $stmt = $conn->prepare("UPDATE rooms SET room_type=?, description=?, price_per_night=?, capacity=?, status=? WHERE id=?");
        $stmt->bind_param("ssdisi", $room_type, $description, $price_per_night, $capacity, $status, $room_id);
    } else { // Insert new room
        // For simplicity, we'll hardcode a placeholder image URL. In a real app, you'd handle file uploads.
        $image_url = 'assets/images/room_placeholder.jpg';
        $stmt = $conn->prepare("INSERT INTO rooms (room_type, description, price_per_night, capacity, status, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiss", $room_type, $description, $price_per_night, $capacity, $status, $image_url);
    }

    if ($stmt->execute()) {
        $message = "<p class='message success'>Room saved successfully.</p>";
    } else {
        $message = "<p class='message error'>Error saving room.</p>";
    }
    $stmt->close();
}

$edit_room = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_room = $result->fetch_assoc();
    $stmt->close();
}
?>

<?php include 'includes/sidebar.php'; ?>

<div class="content-body">
    <h3>Manage Rooms</h3>
    <?php echo $message; ?>

    <div class="form-container">
        <h4><?php echo $edit_room ? 'Edit Room' : 'Add New Room'; ?></h4>
        <form action="manage_rooms.php" method="post" class="styled-form-admin">
            <input type="hidden" name="room_id" value="<?php echo $edit_room['id'] ?? 0; ?>">
            <div class="form-group">
                <label>Room Type</label>
                <input type="text" name="room_type" value="<?php echo $edit_room['room_type'] ?? ''; ?>" required>
            </div>
             <div class="form-group">
                <label>Description</label>
                <textarea name="description" required><?php echo $edit_room['description'] ?? ''; ?></textarea>
            </div>
             <div class="form-group">
                <label>Price Per Night (KES)</label>
                <input type="number" name="price_per_night" step="0.01" value="<?php echo $edit_room['price_per_night'] ?? ''; ?>" required>
            </div>
             <div class="form-group">
                <label>Capacity</label>
                <input type="number" name="capacity" value="<?php echo $edit_room['capacity'] ?? ''; ?>" required>
            </div>
             <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="available" <?php echo (isset($edit_room) && $edit_room['status'] == 'available') ? 'selected' : ''; ?>>Available</option>
                    <option value="occupied" <?php echo (isset($edit_room) && $edit_room['status'] == 'occupied') ? 'selected' : ''; ?>>Occupied</option>
                    <option value="maintenance" <?php echo (isset($edit_room) && $edit_room['status'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                </select>
            </div>
            <button type="submit" name="save_room" class="btn">Save Room</button>
            <?php if ($edit_room): ?>
                <a href="manage_rooms.php" class="btn-secondary">Cancel Edit</a>
            <?php endif; ?>
        </form>
    </div>

    <h4>Existing Rooms</h4>
     <table class="styled-table">
        <thead>
            <tr>
                <th>Room Type</th>
                <th>Price/Night</th>
                <th>Capacity</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                    <td>KES <?php echo number_format($row['price_per_night']); ?></td>
                    <td><?php echo htmlspecialchars($row['capacity']); ?></td>
                    <td><span class="status-<?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></span></td>
                    <td><a href="manage_rooms.php?edit=<?php echo $row['id']; ?>">Edit</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>