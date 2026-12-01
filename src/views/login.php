
    <title>Logowanie</title>
</head>
<body>
    <h1>Logowanie</h1>
    <form action="/login" method="post">
        <label for="login">Login:</label>
        <input type="text" name="login" id="login" required><br><br>
        <label for="password">Hasło:</label>
        <input type="password" name="password" id="password" required><br><br>
        <button type="submit">Zaloguj się</button>
    </form>
    
    <?php if (isset($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <a href="/">Strona główna</a>
    
