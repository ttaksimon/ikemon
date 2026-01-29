<?php
require_once "classes/auth.php";
require_once "classes/card.php";
require_once "classes/user.php";
session_start();
$auth = new Auth();
$card_repository = new CardRepository();
$user_repository = new UserRepository();
$cards = $card_repository->all();
if (!$auth->is_authenticated()) {
    header('Location: login.php');
    die();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKémon | Profile</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/cards.css">
</head>
<body>
    <header>
        <div id="logout">
            <a href="logout.php">LOGOUT</a>
        </div>
        <h1><a href="index.php">IKémon</a> > Profile</h1>
    </header>
    <div id="content">
        <?php
            echo '<span id="icon">🙋‍♂️</span> Username: '. $auth->getInformation($_SESSION["user"])["username"] . '<br>';
        ?>
        <?php
            if (!$auth->getInformation($_SESSION["user"])["admin"]) {
                echo '<span id="icon">📩</span> E-mail: ' . $auth->getInformation($_SESSION["user"])["email"] . '<br>';
            }
        ?>
        <?php
            if (!$auth->getInformation($_SESSION["user"])["admin"]) {
                echo '<span id="icon">💰</span> Money: '. $auth->getInformation($_SESSION["user"])["money"] . '<br>';
            }
        ?>
        <?php
            if ($auth->getInformation($_SESSION["user"])["admin"]) {
                echo '<a href="createcard.php">Create a new card.</a><br>';
                echo '<a href="modifycard.php">Modify a selected card.</a><br>';
            }
        ?>
        <!-- A felhasználó kártyái. -->
        <?php
            $cardsOfUser = $auth->getInformation($_SESSION["user"])["cards"];
            if (count($cardsOfUser) > 0) {
                echo '<div id="card-list">';
                foreach ($cardsOfUser as $c) {
                    echo '
                    <div class="pokemon-card">
                        <div class="image clr-' . $cards[$c]->type . '">
                            <img src="' . $cards[$c]->image . '" alt="">
                        </div>
                        <div class="details">
                            <h2><a href="details.php?id=' . $c . '">' . $cards[$c]->name . '</a></h2>
                            <span class="card-type"><span class="icon">🏷</span> ' . $cards[$c]->type . '</span>
                            <span class="attributes">
                                <span class="card-hp"><span class="icon">❤</span> ' . $cards[$c]->hp . '</span>
                                <span class="card-attack"><span class="icon">⚔</span> ' . $cards[$c]->attack . '</span>
                                <span class="card-defense"><span class="icon">🛡</span> ' . $cards[$c]->defense . '</span>
                            </span>
                        </div>';
                        if (!$auth->getInformation($_SESSION["user"])["admin"]) {
                            echo '<a href="sellcard.php?sell=' . $c . '"><div class="buy">
                                    <span class="card-price"><span class="icon">💰</span> SELL</span>
                                </div></a>';
                        }
                    echo '</div>';
                }
                echo '</div>';
            }
        ?>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>
</html>