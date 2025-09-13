<?php
namespace App\Controllers;

// Simple file upload handler
require_once __DIR__ . '/../../core/session.php';
require_once __DIR__ . '/../../system/audit_log.php';

class FileUploadController {
    public static function handle() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            $file = $_FILES['file'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','gif','pdf','txt'];
                if (!in_array($ext, $allowed)) {
                    echo 'File type not allowed.';
                    return;
                }
                $dest = __DIR__ . '/../../storage/uploads/';
                if (!is_dir($dest)) mkdir($dest, 0777, true);
                $filename = uniqid('upload_', true) . '.' . $ext;
                move_uploaded_file($file['tmp_name'], $dest . $filename);
                audit_log('file_upload', $_SESSION['user']['id'] ?? null, ['file' => $filename]);
                echo 'Upload successful!';
            } else {
                echo 'Upload error.';
            }
        } else {
            echo '<form method="post" enctype="multipart/form-data">'
                .'<input type="file" name="file" required>'
                .'<button type="submit">Upload</button>'
                .'</form>';
        }
    }
}

// Route: /upload
if (basename($_SERVER['SCRIPT_NAME']) === 'FileUploadController.php') {
    FileUploadController::handle();
}
