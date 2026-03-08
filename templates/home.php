<?php include 'header.php'; ?>

<h1>Welcome to the KIU Student Complaint Registration and Management System</h1>
<p>This system allows students to submit, track, and manage their complaints online.</p>

<?php if (isset($_SESSION['user_id'])): ?>
    <p>Logged in as: <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['user_id']) ?> (<?= $_SESSION['role'] ?>)</p>
    <?php if ($_SESSION['role'] === 'student'): ?>
        <a href="/submit-complaint">Submit a New Complaint</a>
        <a href="/my-complaints">View My Complaints</a>
    <?php else: ?>
        <a href="/admin-dashboard">Go to Admin Dashboard</a>
    <?php endif; ?>
<?php else: ?>
    <p><a href="/login">Login</a> or <a href="/register">Register</a> to get started.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>
