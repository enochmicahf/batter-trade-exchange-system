<?php

require_once 'database.php';

function get_complaint_categories() {
    $pdo = get_db_connection();
    $stmt = $pdo->query("SELECT * FROM complaint_categories ORDER BY name");
    return $stmt->fetchAll();
}

function submit_complaint($student_id, $category_id, $title, $description) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("INSERT INTO complaints (student_id, category_id, title, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$student_id, $category_id, $title, $description]);
    return $pdo->lastInsertId();
}

function add_complaint_attachment($complaint_id, $file_path, $file_name) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("INSERT INTO complaint_attachments (complaint_id, file_path, file_name) VALUES (?, ?, ?)");
    return $stmt->execute([$complaint_id, $file_path, $file_name]);
}

function get_student_complaints($student_id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("
        SELECT c.*, cat.name as category_name
        FROM complaints c
        JOIN complaint_categories cat ON c.category_id = cat.id
        WHERE c.student_id = ?
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
}

function get_all_complaints() {
    $pdo = get_db_connection();
    $stmt = $pdo->query("
        SELECT c.*, cat.name as category_name, u.full_name as student_name
        FROM complaints c
        JOIN complaint_categories cat ON c.category_id = cat.id
        JOIN users u ON c.student_id = u.id
        ORDER BY c.created_at DESC
    ");
    return $stmt->fetchAll();
}

function get_complaint($complaint_id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("
        SELECT c.*, cat.name as category_name, u.full_name as student_name
        FROM complaints c
        JOIN complaint_categories cat ON c.category_id = cat.id
        JOIN users u ON c.student_id = u.id
        WHERE c.id = ?
    ");
    $stmt->execute([$complaint_id]);
    return $stmt->fetch();
}

function get_complaint_attachments($complaint_id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM complaint_attachments WHERE complaint_id = ?");
    $stmt->execute([$complaint_id]);
    return $stmt->fetchAll();
}

function get_complaint_updates($complaint_id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("
        SELECT cu.*, u.full_name as staff_name
        FROM complaint_updates cu
        JOIN users u ON cu.staff_id = u.id
        WHERE cu.complaint_id = ?
        ORDER BY cu.created_at ASC
    ");
    $stmt->execute([$complaint_id]);
    return $stmt->fetchAll();
}

function update_complaint_status($complaint_id, $staff_id, $update_text, $new_status) {
    $pdo = get_db_connection();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO complaint_updates (complaint_id, staff_id, update_text, status_after_update) VALUES (?, ?, ?, ?)");
        $stmt->execute([$complaint_id, $staff_id, $update_text, $new_status]);

        $stmt = $pdo->prepare("UPDATE complaints SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $complaint_id]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function submit_feedback($complaint_id, $rating, $comments) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("INSERT INTO complaint_feedback (complaint_id, rating, comments) VALUES (?, ?, ?)");
    return $stmt->execute([$complaint_id, $rating, $comments]);
}

function get_complaint_feedback($complaint_id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM complaint_feedback WHERE complaint_id = ?");
    $stmt->execute([$complaint_id]);
    return $stmt->fetch();
}

function create_notification($user_id, $message) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    return $stmt->execute([$user_id, $message]);
}

function get_user_notifications($user_id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function mark_notification_as_read($notification_id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE id = ?");
    return $stmt->execute([$notification_id]);
}

function get_complaint_summary() {
    $pdo = get_db_connection();
    $summary = [];

    // Complaints by Category
    $stmt = $pdo->query("SELECT cat.name, COUNT(*) as count FROM complaints c JOIN complaint_categories cat ON c.category_id = cat.id GROUP BY cat.name");
    $summary['categories'] = $stmt->fetchAll();

    // Complaints by Status
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM complaints GROUP BY status");
    $summary['statuses'] = $stmt->fetchAll();

    // Average Resolution Time (in hours)
    $stmt = $pdo->query("
        SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_time
        FROM complaints
        WHERE status = 'resolved' OR status = 'closed'
    ");
    $summary['avg_resolution_time'] = $stmt->fetch()['avg_time'];

    return $summary;
}
