<?php
session_start();
if (!isset($_SESSION["username"])) {
    header('Location: ../../login.php');
    die();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once(__DIR__ . '/../../db.php');

    try {
        // Jen admin smí mazat uživatele
        $sql = "SELECT id, is_admin FROM users WHERE username = ?";
        $statement = $pdo->prepare($sql);
        $statement->execute([$_SESSION["username"]]);
        $prihlaseny = $statement->fetch();
        if (!$prihlaseny || $prihlaseny["is_admin"] != 1) {
            header('Location: ../../dashboard.php');
            die();
        }

        $sql = "DELETE FROM users WHERE id = ?";
        $statement = $pdo->prepare($sql);
        $statement->execute([$_POST["id"]]);

        // Pokud admin smazal sám sebe, odhlásíme ho
        if ($prihlaseny["id"] == $_POST["id"]) {
            header('Location: ../../logout.php');
            die();
        }

        header('Location: ../../uzivatele.php?zprava=' . urlencode("Smazáno"));

    } catch (PDOException $e) {
        die("Chyba připojení " . $e->getMessage());
    }
}
