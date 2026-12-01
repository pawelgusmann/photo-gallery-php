<?php
require_once __DIR__ . '/../models/dbModel.php';

function getThumbnails($imagesDirectory, $offset, $limit) {
    $thumbnails = glob($imagesDirectory . 'thumbnail_*');
    return array_slice($thumbnails, $offset, $limit);
}

function getTotalImages($imagesDirectory) {
    $thumbnails = glob($imagesDirectory . 'thumbnail_*');
    return count($thumbnails);
}

function saveImageToDatabase($filePath, $watermarkedPath, $title, $author, $thumbnailPath,  $visibility, $author_id) {
    $db = get_db();
    $collection = $db->images;

    $document = [
        'title' => $title,
        'author' => $author,
        'filePath' => $filePath,
        'watermarkedPath' => $watermarkedPath,
        'thumbnailPath' => $thumbnailPath,
        'visibility' => $visibility,
        'author_id' => $author_id,
        'uploadedAt' => new MongoDB\BSON\UTCDateTime()
    ];

    $result = $collection->insertOne($document);
    if ($result->getInsertedCount() == 1) {
        echo "Dane zostały zapisane w bazie danych.";
    } else {
        echo "Błąd podczas zapisywania danych w bazie.";
    }
}

function getImages() {
    $db = get_db();
    $collection = $db->images;
   
    $isLoggedIn = isset($_SESSION['user_id']); 

    if ($isLoggedIn) {
        $userId = $_SESSION['user_id']; 

        return $collection->find([
            '$or' => [
                ['visibility' => 'public'], 
                ['author_id' => $userId]      
            ]
        ])->toArray();
    }
    
    return $collection->find(['visibility' => 'public'])->toArray();
}



function uploadImage($file, $watermarkText, $title, $author,  $visibility, $author_id) {
    global $imagesDirectory;
    $allowedTypes = ['image/png', 'image/jpeg'];
    $maxFileSize = 1 * 1024 * 1024; // 1 MB

    if (!in_array($file['type'], $allowedTypes)) {
        echo "Niedozwolony format pliku. Dozwolone formaty to PNG i JPG.";
        return;
    }

    if ($file['size'] > $maxFileSize) {
        echo "Plik jest za duży. Maksymalny rozmiar to 1 MB.";
        return;
    }

    if (!is_dir($imagesDirectory)) {
        mkdir($imagesDirectory, 0755, true);
    }

    $filePath = $imagesDirectory . basename($file['name']);
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        echo "Plik został przesłany pomyślnie.";

        $watermarkedFilePath = $imagesDirectory . 'watermarked_' . basename($file['name']);
        addWatermark($filePath, $watermarkedFilePath, $watermarkText);

        $thumbnailFilePath = $imagesDirectory . 'thumbnail_' . basename($file['name']);
        createThumbnail($filePath, $thumbnailFilePath, 200, 125);

        saveImageToDatabase($filePath, $watermarkedFilePath, $title, $author, $thumbnailFilePath, $visibility, $author_id);

        echo " Znak wodny i miniaturka zostały wygenerowane.";
    } else {
        echo "Wystąpił błąd podczas przesyłania pliku.";
    }
}

function addWatermark($sourceFile, $destinationFile, $watermarkText) {
    $image = null;
    $imageType = exif_imagetype($sourceFile);

    if ($imageType == IMAGETYPE_PNG) {
        $image = imagecreatefrompng($sourceFile);
    } elseif ($imageType == IMAGETYPE_JPEG) {
        $image = imagecreatefromjpeg($sourceFile);
    }

    if ($image) {
        $fontSize = 20;
        $fontColor = imagecolorallocate($image, 255, 255, 255);
        $backgroundColor = imagecolorallocate($image, 0, 0, 0); 
        $fontFile = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
        if (!file_exists($fontFile)) {
            echo "Plik czcionki nie istnieje: $fontFile";
            return;
        }
        $x = 10;
        $y = imagesy($image) - 40;

        $textBox = imagettfbbox($fontSize, 0, $fontFile, $watermarkText);
        $textWidth = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        imagefilledrectangle($image, $x - 5, $y - $textHeight - 5, $x + $textWidth + 5, $y + 5, $backgroundColor);

        $result = imagettftext($image, $fontSize, 0, $x, $y, $fontColor, $fontFile, $watermarkText);
        if ($result === false) {
            echo "Błąd podczas nakładania znaku wodnego.";
            return;
        }

        if ($imageType == IMAGETYPE_PNG) {
            imagepng($image, $destinationFile);
        } elseif ($imageType == IMAGETYPE_JPEG) {
            imagejpeg($image, $destinationFile);
        }

        imagedestroy($image);
    }
}

function createThumbnail($sourceFile, $destinationFile, $width, $height) {
    $image = null;
    $imageType = exif_imagetype($sourceFile);

    if ($imageType == IMAGETYPE_PNG) {
        $image = imagecreatefrompng($sourceFile);
    } elseif ($imageType == IMAGETYPE_JPEG) {
        $image = imagecreatefromjpeg($sourceFile);
    }

    if ($image) {
        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);

        $thumbnail = imagecreatetruecolor($width, $height);
        imagecopyresampled($thumbnail, $image, 0, 0, 0, 0, $width, $height, $originalWidth, $originalHeight);

        if ($imageType == IMAGETYPE_PNG) {
            imagepng($thumbnail, $destinationFile);
        } elseif ($imageType == IMAGETYPE_JPEG) {
            imagejpeg($thumbnail, $destinationFile);
        }

        imagedestroy($image);
        imagedestroy($thumbnail);
    }
}
?>