<?php
require_once __DIR__ . '/../models/imageModel.php';

function showUploadForm() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file']) && isset($_POST['watermark']) && isset($_POST['title']) && isset($_POST['author'])) {
        $file = $_FILES['file'];
        $watermarkText = $_POST['watermark'];
        $title = $_POST['title'];
        $author = $_POST['author'];
        $visibility = $_POST['visibility'];
        $author_id = null;
        if ($visibility === 'private') {
            $author_id = $_SESSION['user_id'];
        }

        uploadImage($file, $watermarkText, $title, $author,  $visibility, $author_id);
    }

    include __DIR__ . '/../views/header.php';
    include __DIR__ . '/../views/upload.php';
    include __DIR__ . '/../views/footer.php';
}
?>