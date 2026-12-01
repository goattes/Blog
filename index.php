<?php
session_start();
require_once('db.php');
$prispevky = null;
try {
    $sql = "SELECT * FROM posts";
    $statement = $pdo->query($sql);

    $prispevky = $statement->fetchAll();

} catch (PDOException $e) {
    die("Chyba připojení " . $e->getMessage());
}
?>
<?php
require_once("layout/header.php");
require_once("layout/navigation.php");
?>
    <div class="container mt-3">
        <?php
        if(isset($_SESSION["username"])) {
            echo ('<a href="create_post.php" class="btn btn-primary mt-2 mb-2">Přidat příspěvek</a>');
        }
        ?>
        <?php
        foreach ($prispevky as $prispevek) {
            echo ('
            <div class="post">
            <div class="card" style="width: 100%">
                <div class="card-body">
                    <h5 class="card-title">'.$prispevek['title'].'</h5>
                    <p class="card-text">'.$prispevek["content"].'</p>
                     <a href="edit_post.php?id='.$prispevek["id"].'" class="btn btn-warning">Editovat</a>
                     <a href="delete.php?id='.$prispevek["id"].'" class="btn btn-danger">Smazat</a>
                </div>
            </div>
            <br>
        </div>
            ');
        }
        ?>

    </div>

<?php
require_once("layout/footer.php");