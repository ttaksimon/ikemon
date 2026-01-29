<?php
require_once "classes/card.php";
require_once "classes/auth.php";

session_start();

$auth = new Auth();
$card_repository = new CardRepository();
$categories = ["all", "bug", "electric", "fire", "grass", "normal", "poison", "water"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKémon | Filter</title>
    <link rel="stylesheet" href="styles/main.css">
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
        <h1><a href="index.php">IKémon</a> > Filter</h1>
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
        <ul>
            <?php
                foreach ($categories as $c) {
                    echo '<li><a href="index.php?type=' . $c . '">' . $c . '</a></li>';
                }
            ?>
        </ul>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>
</html>