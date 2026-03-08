<?php include 'header.php'; ?>
<?php require_once '../src/complaints.php'; ?>
<?php require_once '../src/auth.php'; ?>

<?php
if (!is_logged_in() || get_current_user_role() !== 'admin') {
    header('Location: /login');
    exit;
}
$summary = get_complaint_summary();
?>

<h1>Reports and Summaries</h1>

<h2>Complaints by Category</h2>
<table>
    <thead>
        <tr>
            <th>Category</th>
            <th>Count</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($summary['categories'] as $cat): ?>
            <tr>
                <td><?= htmlspecialchars($cat['name']) ?></td>
                <td><?= $cat['count'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Complaints by Status</h2>
<table>
    <thead>
        <tr>
            <th>Status</th>
            <th>Count</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($summary['statuses'] as $status): ?>
            <tr>
                <td><?= htmlspecialchars($status['status']) ?></td>
                <td><?= $status['count'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Performance Metrics</h2>
<p><strong>Average Resolution Time:</strong> <?= $summary['avg_resolution_time'] ? round($summary['avg_resolution_time'], 2) . ' hours' : 'N/A' ?></p>

<?php include 'footer.php'; ?>
