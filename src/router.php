<?php
class Router {
    public function route($uri) {
        $uri = parse_url($uri, PHP_URL_PATH);

        if ($uri == '' || $uri == '/') {
            require_once 'controllers/mainController.php';
            showMainPage();
        } elseif ($uri == '/gallery') {
            require_once 'controllers/galleryController.php';
            showGallery();
        } elseif ($uri == '/upload') {
            require_once 'controllers/uploadController.php';
            showUploadForm();
        } elseif ($uri == '/register') {
            require_once 'controllers/authController.php';
            showRegisterForm();
        } elseif ($uri == '/login') {
            require_once 'controllers/authController.php';
            showLoginForm();
        } elseif ($uri == '/logout') {
            require_once 'controllers/authController.php';
            logout();
        } else {
            echo "404 Not Found";
        }
    }
}
?>