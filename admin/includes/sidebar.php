<aside class="sidebar">
    <div class="sidebar-header">
        <h3>The Astral Haven</h3>
        <p>Admin Panel</p>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            
            <?php // Manager and Admin access ?>
            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'manager'): ?>
                <li><a href="manage_rooms.php">Manage Rooms</a></li>
            <?php endif; ?>
            
            <?php // Manager, Admin, Customer Care access ?>
             <?php if (in_array($_SESSION['role'], ['admin', 'manager', 'customercare'])): ?>
                <li><a href="manage_bookings.php">Manage Bookings</a></li>
            <?php endif; ?>

            <?php // HR, Manager, and Admin access ?>
            <?php if (in_array($_SESSION['role'], ['admin', 'manager', 'hr'])): ?>
                <li><a href="manage_staff.php">Manage Staff</a></li>
            <?php endif; ?>

            <?php // Accounts, Manager, and Admin access ?>
            <?php if (in_array($_SESSION['role'], ['admin', 'manager', 'accounts'])): ?>
                <li><a href="reports.php">Financial Reports</a></li>
            <?php endif; ?>
             
            <?php // IT and Admin access ?>
            <?php if (in_array($_SESSION['role'], ['admin', 'it'])): ?>
                <li><a href="#">System Logs (Simulated)</a></li>
            <?php endif; ?>

            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>
</aside>
<main class="main-content">
    <header class="main-header">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</h2>
    </header>