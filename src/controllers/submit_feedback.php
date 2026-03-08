<?php

require_once '../src/auth.php';
require_once '../src/complaints.php';

if (!is_logged_in() || get_current_user_role() !== 'student') {
    header('Location: /login');
    return;
}

if (isset($_POST['complaint_id']) && isset($_POST['rating']) && isset($_POST['comments'])) {
    $complaint_id = $_POST['complaint_id'];
    $rating = (int)$_POST['rating'];
    $comments = $_POST['comments'];

    if ($rating < 1 || $rating > 5) {
        header('Location: /view-complaint?id=' . $complaint_id);
        return;
    }

    if (submit_feedback($complaint_id, $rating, $comments)) {
        header('Location: /view-complaint?id=' . $complaint_id);
    } else {
        header('Location: /my-complaints');
    }
} else {
    header('Location: /my-complaints');
}
