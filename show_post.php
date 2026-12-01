<?php
require_once('db.php');

if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(isset($_GET["id"]) && is_numeric($_GET["id"])){
        $id = $_GET["id"];

        try {
            $sql = "SELECT * FROM posts WHERE id = ?";
            $statement = $pdo->prepare($sql);

            $statement->execute([$id]);
            $row = $statement->fetch();
            echo ('
                <h1>' . $row["title"] . '</h1>
                <p>' .$row["content"] .'</p>
            ');

        } catch (PDOException $e) {
            die("Chyba připojení " . $e->getMessage());
        }
    }
}
?>