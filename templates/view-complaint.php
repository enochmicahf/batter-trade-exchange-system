<?php include 'header.php'; ?>
<?php require_once '../src/complaints.php'; ?>
<?php require_once '../src/auth.php'; ?>

<?php
if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "Complaint ID missing.";
    return;
}

$complaint = get_complaint($id);
if (!$complaint) {
    echo "Complaint not found.";
    return;
}

$role = get_current_user_role();
if ($role === 'student' && $complaint['student_id'] != $_SESSION['user_id']) {
    echo "Unauthorized.";
    return;
}

$attachments = get_complaint_attachments($id);
$updates = get_complaint_updates($id);
$feedback = get_complaint_feedback($id);
?>

<h1>Complaint Details #<?= $complaint['id'] ?></h1>
<p><strong>Title:</strong> <?= htmlspecialchars($complaint['title']) ?></p>
<p><strong>Category:</strong> <?= htmlspecialchars($complaint['category_name']) ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars($complaint['status']) ?></p>
<p><strong>Student:</strong> <?= htmlspecialchars($complaint['student_name']) ?></p>
<p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($complaint['description'])) ?></p>

<?php if (!empty($attachments)): ?>
    <h2>Attachments</h2>
    <ul>
        <?php foreach ($attachments as $attachment): ?>
            <li><a href="<?= $attachment['file_path'] ?>" target="_blank"><?= htmlspecialchars($attachment['file_name']) ?></a></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2>Updates/Timeline</h2>
<?php if (empty($updates)): ?>
    <p>No updates yet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($updates as $update): ?>
            <li>
                <strong><?= $update['created_at'] ?> - <?= htmlspecialchars($update['staff_name']) ?>:</strong><br>
                <?= nl2br(htmlspecialchars($update['update_text'])) ?>
                <?php if ($update['status_after_update']): ?>
                    <br><small>Status changed to: <?= htmlspecialchars($update['status_after_update']) ?></small>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($role === 'staff' || $role === 'admin'): ?>
    <h2>Add Update</h2>
    <form action="/update-complaint" method="post">
        <input type="hidden" name="complaint_id" value="<?= $id ?>">
        <label for="update_text">Note/Action Taken:</label>
        <textarea id="update_text" name="update_text" required></textarea>

        <label for="new_status">Update Status:</label>
        <select id="new_status" name="new_status" required>
            <option value="pending" <?= $complaint['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="in-progress" <?= $complaint['status'] === 'in-progress' ? 'selected' : '' ?>>In-Progress</option>
            <option value="resolved" <?= $complaint['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
            <option value="closed" <?= $complaint['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
        </select>
        <button type="submit">Update Complaint</button>
    </form>
<?php endif; ?>

<?php if ($role === 'student' && $complaint['status'] === 'resolved' && !$feedback): ?>
    <h2>Provide Feedback</h2>
    <form action="/submit-feedback" method="post">
        <input type="hidden" name="complaint_id" value="<?= $id ?>">
        <label for="rating">Rating (1-5):</label>
        <input type="number" id="rating" name="rating" min="1" max="5" required>

        <label for="comments">Comments:</label>
        <textarea id="comments" name="comments" required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>
<?php endif; ?>

<?php if ($feedback): ?>
    <h2>Student Feedback</h2>
    <p><strong>Rating:</strong> <?= $feedback['rating'] ?> / 5</p>
    <p><strong>Comments:</strong><br><?= nl2br(htmlspecialchars($feedback['comments'])) ?></p>
<?php endif; ?>

<?php include 'footer.php'; ?>
