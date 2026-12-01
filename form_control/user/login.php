<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once(__DIR__ . '/../../db.php');

    if (empty($_POST["username"])) {
        echo "Vyplň uživatelské jméno!";
        die();
    } else if (empty($_POST["password"])) {
        echo "Vyplň heslo!";
        die();
    }
    try {
        $sql = "SELECT * FROM users WHERE username = ?";
        $statement = $pdo->prepare($sql);

        $statement->execute([$_POST["username"]]);
        $user = $statement->fetch();

        if($user){
            if(password_verify($_POST["password"], $user["hash_password"])){
                session_start();
                $_SESSION["username"] = $user["username"];
                header("Location: ../../dashboard.php");

            } else {
                echo "Heslo není správně!";
            }
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }

}