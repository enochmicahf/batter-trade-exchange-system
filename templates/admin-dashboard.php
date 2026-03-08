<?php include 'header.php'; ?>
<?php require_once '../src/complaints.php'; ?>
<?php require_once '../src/auth.php'; ?>

<?php
if (!is_logged_in() || (get_current_user_role() !== 'admin' && get_current_user_role() !== 'staff')) {
    header('Location: /login');
    exit;
}
$complaints = get_all_complaints();
?>

<h1>Admin Dashboard - All Complaints</h1>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($complaints as $complaint): ?>
            <tr>
                <td><?= $complaint['id'] ?></td>
                <td><?= htmlspecialchars($complaint['student_name']) ?></td>
                <td><?= htmlspecialchars($complaint['title']) ?></td>
                <td><?= htmlspecialchars($complaint['category_name']) ?></td>
                <td><?= htmlspecialchars($complaint['status']) ?></td>
                <td><?= $complaint['created_at'] ?></td>
                <td><a href="/view-complaint?id=<?= $complaint['id'] ?>">View Details</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
