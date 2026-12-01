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

        $sql = "UPDATE posts SET title = ?, content = ? WHERE id = ?";
        $statement = $pdo->prepare($sql);

        $statement->execute([$title, $content, $_POST["id"]]);
        echo "Editováno";

    } catch (PDOException $e) {
        die("Chyba připojení " . $e->getMessage());
    }

}

?>