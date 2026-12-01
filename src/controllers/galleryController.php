<?php
require_once __DIR__ . '/../models/imageModel.php';

function showGallery() {
    $imagesPerPage = 2; // Liczba zdjęć na stronę
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $imagesPerPage;

    $images = getImages();
    $totalImages = count($images);
    $totalPages = ceil($totalImages / $imagesPerPage);
    $images = array_slice($images, $offset, $imagesPerPage);

    include __DIR__ . '/../views/header.php';
    include __DIR__ . '/../views/gallery.php';
    include __DIR__ . '/../views/footer.php';
}
?>