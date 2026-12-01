<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = $_POST["title"];
    $content = $_POST["content"];
    $minTitleLength = 5;

    require_once(__DIR__ . '/../../db.php');


    if(empty($title)) {
        echo "Musíš vyplnit nadpis";
        die();
    }
    if(empty($content)) {
        echo "Musíš vyplnit obsah";
        die();
    }
    if(strlen($title) < $minTitleLength) {
        echo "Minimální délka nadpisu je: " . $minTitleLength;
        die();
    }


    try {
        $sql = "INSERT INTO posts (title, content) VALUES (?, ?)";
        $statement = $pdo->prepare($sql);

        $statement->execute([$title, $content]);
        echo "Přidáno";

    } catch (PDOException $e) {
        die("Chyba připojení " . $e->getMessage());
    }

}

?>