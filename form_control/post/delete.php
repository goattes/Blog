<?php
if($_SERVER["REQUEST_METHOD"] == "GET"){

    require_once(__DIR__ . '/../../db.php');

    try {
        // Příprava SQL dotazu s otazníky jako zástupnámi znaky

        //DELETE SQL Příkaz
        // =)
        $sql = "DELETE from posts WHERE id = ?";
        $statement = $pdo->prepare($sql);

        $statement->execute([$_GET["id"]]);
        echo "Smazáno";
        echo '<a href="../../index.php">Back</a>';

    } catch (PDOException $e) {
        die("Chyba připojení " . $e->getMessage());
    }

}

?>