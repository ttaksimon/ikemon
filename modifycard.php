<?php
require_once "classes/auth.php";
require_once "classes/card.php";
session_start();
$auth = new Auth();
$card_repository = new CardRepository();
$cards = $card_repository->all();
if (!$auth->is_authenticated()) {
    header('Location: login.php');
    die();
} else if (!$auth->getInformation($_SESSION["user"])["admin"]) {
    header('Location: login.php');
    die();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKémon | Card modification</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header>
        <div id="logout">
            <a href="logout.php">LOGOUT</a>
        </div>
        <h1><a href="index.php">IKémon</a> > Card modification</h1>
    </header>
    <div id="content">
        <form action="" method="post">
            <label for="card_list">Select a card: </label>
            <?php
                $cardsOfAdmin = $auth->getInformation($_SESSION["user"])["cards"];
            ?>
            <select name="card_list" id="card_list">
            <?php
                for ($i = 0; $i < count($cardsOfAdmin); $i++) {
                    echo '<option value="' . $cardsOfAdmin[$i] . '">' . $cards[$cardsOfAdmin[$i]]->name . '</option>';
                }
            ?>
            </select>
            <button type="submit">Request</button><br>
        </form>
        <?php 
        if (count($_POST) != 0) {
            $_SESSION['card_list'] = $_POST['card_list'];
            require_once "modifycardform.php"; 
        }
        ?>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>
</html>