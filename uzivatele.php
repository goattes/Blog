<?php
session_start();
if(!isset($_SESSION["username"])) {
    header('Location: login.php');
    die();
}

require_once('db.php');
$uzivatele = null;

try {
    $sql = "SELECT is_admin FROM users WHERE username = ?";
    $statement = $pdo->prepare($sql);
    $statement->execute([$_SESSION["username"]]);
    $prihlaseny = $statement->fetch();

    if(!$prihlaseny || $prihlaseny["is_admin"] != 1) {
        header('Location: dashboard.php');
        die();
    }

    $sql = "SELECT id, username FROM users ORDER BY id";
    $statement = $pdo->query($sql);
    $uzivatele = $statement->fetchAll();

} catch (PDOException $e) {
    die("Chyba připojení " . $e->getMessage());
}

require_once('layout/header.php');
require_once('layout/navigation.php');
?>
    <div class="container mt-3">
        <h1>Uživatelé</h1>

        <?php
        if(isset($_GET["zprava"])) {
            echo ('<div class="alert alert-info">' . htmlspecialchars($_GET["zprava"]) . '</div>');
        }
        ?>

        <div class="border rounded-3 overflow-auto">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">nickname</th>
                    <th scope="col">akce</th>
                </tr>
                </thead>
                <tbody>
                <?php
                foreach ($uzivatele as $uzivatel) {
                    echo ('
                <tr>
                    <th scope="row">'.$uzivatel["id"].'</th>
                    <td>
                        <form method="POST" action="form_control/user/update.php" class="d-flex gap-2">
                            <input type="hidden" name="id" value="'.$uzivatel["id"].'">
                            <input type="text" name="username" class="form-control" value="'.htmlspecialchars($uzivatel["username"]).'" required>
                            <input type="submit" class="btn btn-primary" value="Uložit">
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="form_control/user/delete.php" onsubmit="return confirm(\'Opravdu smazat?\');">
                            <input type="hidden" name="id" value="'.$uzivatel["id"].'">
                            <input type="submit" class="btn btn-danger" value="Smazat">
                        </form>
                    </td>
                </tr>
                    ');
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
require_once('layout/footer.php');
