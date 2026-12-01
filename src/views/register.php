<title>Rejestracja</title>
</head>
<body>
    <h1>Rejestracja</h1>
    <form action="/register" method="post">
        <label for="email">Adres e-mail:</label>
        <input type="email" name="email" id="email" required><br><br>
        <label for="login">Login:</label>
        <input type="text" name="login" id="login" required><br><br>
        <label for="password">Hasło:</label>
        <input type="password" name="password" id="password" required><br><br>
        <label for="confirm_password">Powtórz hasło:</label>
        <input type="password" name="confirm_password" id="confirm_password" required><br><br>
        <button type="submit">Zarejestruj się</button>
    </form>
    <?php if (isset($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <a href="/">Strona główna</a>
