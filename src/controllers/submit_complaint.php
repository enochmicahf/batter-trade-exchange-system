<?php

require_once '../src/auth.php';
require_once '../src/complaints.php';

if (!is_logged_in() || get_current_user_role() !== 'student') {
    header('Location: /login');
    return;
}

if (isset($_POST['title']) && isset($_POST['description']) && isset($_POST['category_id'])) {
    $student_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];

    $complaint_id = submit_complaint($student_id, $category_id, $title, $description);

    if ($complaint_id) {
        // Handle file uploads
        if (!empty($_FILES['attachments']['name'][0])) {
            $upload_dir = '../public/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
            foreach ($_FILES['attachments']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['attachments']['error'][$key] === UPLOAD_ERR_OK) {
                    $file_name = $_FILES['attachments']['name'][$key];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    if (in_array($file_ext, $allowed_extensions)) {
                        $file_path = $upload_dir . time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
                        if (move_uploaded_file($tmp_name, $file_path)) {
                            add_complaint_attachment($complaint_id, $file_path, $file_name);
                        }
                    }
                }
            }
        }
        header('Location: /my-complaints');
    } else {
        header('Location: /submit-complaint');
    }
} else {
    header('Location: /submit-complaint');
}
