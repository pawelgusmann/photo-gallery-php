<title>Strona glówna</title>
</head>
<body>

<?php
require_once __DIR__ . '/../models/userModel.php';
?>
    <h1>Witamy w galerii zdjęć</h1>
    <p>Wybierz jedną z opcji:</p>
    <ul>
        <li><a href="/upload">Przesyłanie plików</a></li>
        <li><a href="/gallery">Przeglądaj galerię</a></li>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <li><a href="/login">Logowanie</a></li>
            <li><a href="/register">Rejestracja</a></li>
        <?php else: ?>
            <?php
            $user = getUserById($_SESSION['user_id']);
            if ($user): ?>
                <li>Zalogowany jako: <?php echo htmlspecialchars($user->login); ?></li>
                <li><a href="/logout">Wyloguj się</a></li>
            <?php endif; ?>
        <?php endif; ?>
    </ul>
