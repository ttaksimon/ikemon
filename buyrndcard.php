<?php
require_once "classes/user.php";
require_once "classes/auth.php";
require_once "classes/card.php";
session_start();
$auth = new Auth();
$user_repository = new UserRepository();
$card_repository = new CardRepository();
$cards = $card_repository->all();

$rnd_idx_card = rand(0, count($auth->getInformation("admin")['cards']));
$_SESSION['rnd_card'] = $auth->getInformation("admin")['cards'][$rnd_idx_card];

$user = $_SESSION['user'];
$filter = function ($item) use ($user) {
    return isset($item->username) && $item->username === $user;
};
$user_repository->update($filter, function (&$item) {
    $item->money = $item->money - 100;

    $user_card_list = (array)$item->cards;
    array_push($user_card_list, $_SESSION['rnd_card']);
    $item->cards = $user_card_list;
});

$user = "admin";
$filter = function ($item) use ($user) {
    return isset($item->username) && $item->username === $user;
};
$user_repository->update($filter, function (&$item) {
    $admin_card_list = (array)$item->cards;
    $key = array_search($_SESSION['rnd_card'], $admin_card_list);
    if ($key !== false) {
        unset($admin_card_list[$key]);
    }
    $item->cards = array_values($admin_card_list);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKémon | Buy a random card</title>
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
        <h2>Successful random card purchase! <span class="icon">🎉</span></h2>
        <div id="card-list">
        <div class="pokemon-card">
            <?php
            echo'
            <div class="image clr-' . $cards[$_SESSION['rnd_card']]->type . '">
                <img src="' . $cards[$_SESSION['rnd_card']]->image . '" alt="">
            </div>
            <div class="details">
                <h2><a href="details.php?id=' . $_SESSION['rnd_card'] . '">' . $cards[$_SESSION['rnd_card']]->name . '</a></h2>
                <span class="card-type"><span class="icon">🏷</span> ' . $cards[$_SESSION['rnd_card']]->type . '</span>
                <span class="attributes">
                    <span class="card-hp"><span class="icon">❤</span> ' . $cards[$_SESSION['rnd_card']]->hp . '</span>
                    <span class="card-attack"><span class="icon">⚔</span> ' . $cards[$_SESSION['rnd_card']]->attack . '</span>
                    <span class="card-defense"><span class="icon">🛡</span> ' . $cards[$_SESSION['rnd_card']]->defense . '</span>
                </span>
            </div>
            '?>
        </div>
        </div>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>
</html>