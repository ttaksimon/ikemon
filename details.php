<?php
require_once "classes/card.php";
$card_repository = new CardRepository();
$cards = $card_repository->all();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo '<title>IKémon | ' . $cards[$_GET["id"]]->name . '</title>'; ?>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/details.css">
</head>

<body>
    <header><?php
        echo '<h1><a href="index.php">IKémon</a> > ' . $cards[$_GET["id"]]->name . '</h1>';
    ?></header>
    <div id="content">
        <div id="details">
            <?php
                echo '
                <div class="image clr-' . $cards[$_GET["id"]]->type . '">
                    <img src="' . $cards[$_GET["id"]]->image . '" alt="">
                </div>
                <div class="info">
                    <div class="description">
                        ' . $cards[$_GET["id"]]->description . '
                    </div>
                    <span class="card-type"><span class="icon">🏷</span> Type: ' . $cards[$_GET["id"]]->type . '</span>
                    <div class="attributes">
                        <div class="card-hp"><span class="icon">❤</span> Health: ' . $cards[$_GET["id"]]->hp . '</div>
                        <div class="card-attack"><span class="icon">⚔</span> Attack: ' . $cards[$_GET["id"]]->attack . '</div>
                        <div class="card-defense"><span class="icon">🛡</span> Defense: ' . $cards[$_GET["id"]]->defense . '</div>
                    </div>
                </div>';
            ?>
        </div>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>
</html>