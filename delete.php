<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form method="POST" action="form_control/edit.php">
    <?php
    require_once('db.php');

    if($_SERVER["REQUEST_METHOD"] == "GET"){
        if(isset($_GET["id"]) && is_numeric($_GET["id"])){
            $id = $_GET["id"];

            try {
                $sql = "DELETE FROM posts WHERE id = ?";
                $statement = $pdo->prepare($sql);

                $statement->execute([$id]);
                $row = $statement->fetch();
                echo ('Smazáno');

            } catch (PDOException $e) {
                die("Chyba připojení " . $e->getMessage());
            }
        }
    }
    ?>


</form>
</body>
</html>
<?php
