<?php
require_once "classes/auth.php";
require_once "classes/card.php";
require_once "classes/user.php";
session_start();
$auth = new Auth();
$card_repository = new CardRepository();
$user_repository = new UserRepository();

if (count($_GET) != 0 && $_GET["type"] != "all") {
    $cards = $card_repository->getCardsByType($_GET["type"]);
} else {
    $cards = $card_repository->all();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKémon | Home</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/cards.css">
</head>

<body>
    <header>
        <div id="logout">
            <?php
                if (isset($_SESSION["user"])) { ?>
                    <a href="logout.php">LOGOUT</a>
                <?php } else { ?>
                    <a href="login.php">LOGIN</a> | 
                    <a href="register.php">REGISTRATION</a>
                <?php }
            ?>
        </div>
        <h1><a href="index.php">IKémon</a> > Home</h1>
        <div id="userinterface">
            <?php
                if (isset($_SESSION["user"])) {
                    echo("Welcome "); ?>
                    <a href="profile.php">
                        <?php echo($_SESSION["user"]); ?>
                    </a>
                    <?php 
                        echo '!';
                        if (!$auth->getInformation($_SESSION["user"])["admin"]) {
                            echo(' Your balance is: <span class="icon">💰</span> ' . $auth->getInformation($_SESSION["user"])["money"]);
                        }
                }    
            ?>
        </div>
    </header>
    <div id="content">
        <a href="filter.php">FILTER THE CARDS</a>
        <?php 
        if (isset($_SESSION["user"]) && !$auth->getInformation($_SESSION["user"])["admin"]) {
            echo '<br><a href="buyrndcard.php">BUY A RANDOM CARD FOR <span class="icon">💰</span> <b>100</b></a>';
        }
        ?>
        <div id="card-list">
            <?php
                foreach ($cards as $id => $c) {
                    echo '
                    <div class="pokemon-card">
                        <div class="image clr-' . $c->type . '">
                            <img src="' . $c->image . '" alt="">
                        </div>
                        <div class="details">
                            <h2><a href="details.php?id=' . $id . '">' . $c->name . '</a></h2>
                            <span class="card-type"><span class="icon">🏷</span> ' . $c->type . '</span>
                            <span class="attributes">
                                <span class="card-hp"><span class="icon">❤</span> ' . $c->hp . '</span>
                                <span class="card-attack"><span class="icon">⚔</span> ' . $c->attack . '</span>
                                <span class="card-defense"><span class="icon">🛡</span> ' . $c->defense . '</span>
                            </span>
                        </div>';
                        if (isset($_SESSION["user"]) && !$auth->getInformation($_SESSION["user"])["admin"]) {
                            $admin_card_list = $auth->getInformation('admin')["cards"];
                            if (in_array($id, $admin_card_list)) { // még nem eladott kártya
                                echo '<a href="buycard.php?buy=' . $id . '"><div class="buy">
                                        <span class="card-price"><span class="icon">💰</span> ' . $c->price . '</span>
                                    </div></a>';
                            } else { // már eladott kártya
                                echo '<div class="buy">
                                        <span class="card-price"><span class="icon">🚫</span> SOLD</span>
                                    </div>';
                            }
                        }
                    echo '</div>';
                }
            ?>
        </div>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>

</html>