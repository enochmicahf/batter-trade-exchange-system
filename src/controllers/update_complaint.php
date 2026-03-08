<?php

require_once '../src/auth.php';
require_once '../src/complaints.php';

if (!is_logged_in() || (get_current_user_role() !== 'admin' && get_current_user_role() !== 'staff')) {
    header('Location: /login');
    return;
}

if (isset($_POST['complaint_id']) && isset($_POST['update_text']) && isset($_POST['new_status'])) {
    $complaint_id = $_POST['complaint_id'];
    $staff_id = $_SESSION['user_id'];
    $update_text = $_POST['update_text'];
    $new_status = $_POST['new_status'];

    if (update_complaint_status($complaint_id, $staff_id, $update_text, $new_status)) {
        $complaint = get_complaint($complaint_id);
        $message = "Your complaint #{$complaint_id} status has been updated to '{$new_status}'. Note: {$update_text}";
        create_notification($complaint['student_id'], $message);

        header('Location: /view-complaint?id=' . $complaint_id);
    } else {
        header('Location: /admin-dashboard');
    }
} else {
    header('Location: /admin-dashboard');
}
