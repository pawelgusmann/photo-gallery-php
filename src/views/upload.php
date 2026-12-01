
<title>Przesyłanie plików</title>
</head>

<?php
require_once __DIR__ . '/../models/userModel.php';
?>

<body>
    <h1>Przesyłanie plików do galerii</h1>
    <form action="/upload" method="post" enctype="multipart/form-data">
    <label for="file">Wybierz plik (PNG, JPG):</label>
    <input type="file" name="file" id="file" required><br><br>

    <label for="title">Tytuł:</label>
    <input type="text" name="title" id="title" required><br><br>

    <label for="author">Autor:</label>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <input type="text" name="author" id="author" required><br><br>
    <?php else: ?>
        <?php
        $user = getUserById($_SESSION['user_id']);
        if ($user): ?>
            <input type="text" name="author" id="author" value=<?php echo htmlspecialchars($user->login); ?> readonly required><br><br>
        <?php endif; ?>

    <?php endif; ?>

    <label>Czy zdjęcie ma być:</label><br>
    <input type="radio" name="visibility" value="public" id="public" required>
    <label for="public">Publiczne</label><br>

    <?php if (!isset($_SESSION['user_id'])): ?>
    <?php else: ?>
        <input type="radio" name="visibility" value="private" id="private" required>
        <label for="private">Prywatne</label><br><br>

    <?php endif; ?>

    <label for="watermark">Znak wodny:</label>
    <input type="text" name="watermark" id="watermark" required><br><br>

    <button type="submit">Prześlij</button>
</form>

    <br>
    <a href="/gallery">Zobacz galerię</a>
    <a href="/">Strona główna</a>
