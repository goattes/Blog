<?php
session_start();
if (!isset($_SESSION["username"])) {
    header('Location: ../../login.php');
    die();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nickname = trim($_POST["username"]);

    require_once(__DIR__ . '/../../db.php');

    if (empty($nickname)) {
        header('Location: ../../uzivatele.php?zprava=' . urlencode("Nickname nesmí být prázdný!"));
        die();
    }

    try {
        // Jen admin smí upravovat uživatele
        $sql = "SELECT is_admin FROM users WHERE username = ?";
        $statement = $pdo->prepare($sql);
        $statement->execute([$_SESSION["username"]]);
        $prihlaseny = $statement->fetch();
        if (!$prihlaseny || $prihlaseny["is_admin"] != 1) {
            header('Location: ../../dashboard.php');
            die();
        }

        // Nickname nesmí mít jiný uživatel
        $sql = "SELECT id FROM users WHERE username = ? AND id != ?";
        $statement = $pdo->prepare($sql);
        $statement->execute([$nickname, $id]);
        if ($statement->fetch()) {
            header('Location: ../../uzivatele.php?zprava=' . urlencode("Nickname už má jiný uživatel!"));
            die();
        }

        // Původní jméno kvůli úpravě session, pokud admin mění sám sebe
        $sql = "SELECT username FROM users WHERE id = ?";
        $statement = $pdo->prepare($sql);
        $statement->execute([$id]);
        $puvodni = $statement->fetch();

        $sql = "UPDATE users SET username = ? WHERE id = ?";
        $statement = $pdo->prepare($sql);
        $statement->execute([$nickname, $id]);

        if ($puvodni && $puvodni["username"] === $_SESSION["username"]) {
            $_SESSION["username"] = $nickname;
        }

        header('Location: ../../uzivatele.php?zprava=' . urlencode("Uloženo"));

    } catch (PDOException $e) {
        die("Chyba připojení " . $e->getMessage());
    }
}
