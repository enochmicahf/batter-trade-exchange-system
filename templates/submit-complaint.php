<?php include 'header.php'; ?>
<?php require_once '../src/complaints.php'; ?>
<?php require_once '../src/auth.php'; ?>

<?php
if (!is_logged_in() || get_current_user_role() !== 'student') {
    header('Location: /login');
    exit;
}
$categories = get_complaint_categories();
?>

<h1>Submit a Complaint</h1>
<form action="/submit-complaint" method="post" enctype="multipart/form-data">
    <label for="category_id">Category:</label>
    <select id="category_id" name="category_id" required>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <label for="title">Title:</label>
    <input type="text" id="title" name="title" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description" required></textarea>

    <label for="attachments">Attachments (optional):</label>
    <input type="file" id="attachments" name="attachments[]" multiple>

    <button type="submit">Submit Complaint</button>
</form>

<?php include 'footer.php'; ?>
