<?php
require_once __DIR__ . '/../models/dbModel.php';

function registerUser($email, $login, $password) {
    $db = get_db();
    $collection = $db->users;

    // Sprawdź, czy login już istnieje
    $query = ['login' => $login];
    $rows = $collection->find($query)->toArray();
    if (count($rows) > 0) {
        return false; // Login już istnieje
    }

    // Hashowanie hasła
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Zapisz użytkownika w bazie danych
    $result = $collection->insertOne([
        'email' => $email,
        'login' => $login,
        'password' => $hashedPassword
    ]);

    // Sprawdź, czy wstawienie się powiodło i zwróć ID wstawionego dokumentu
    if ($result->getInsertedCount() > 0) {
        return (string)$result->getInsertedId();
    } else {
        return false;
    }
}

function authenticateUser($login, $password) {
    $db = get_db();
    $collection = $db->users;

    // Znajdź użytkownika po loginie
    $query = ['login' => $login];
    $rows = $collection->find($query)->toArray();

    if (count($rows) === 0) {
        return false; // Użytkownik nie istnieje
    }

    $user = $rows[0];

    // Sprawdź hasło
    if (password_verify($password, $user['password'])) {
        return (string)$user['_id'];
    } else {
        return false; // Nieprawidłowe hasło
    }
}

function getUserById($userId) {
    $db = get_db();
    $collection = $db->users;

    // Znajdź użytkownika po ID
    $query = ['_id' => new MongoDB\BSON\ObjectId($userId)];
    $rows = $collection->find($query)->toArray();

    return count($rows) > 0 ? $rows[0] : null;
}
?>