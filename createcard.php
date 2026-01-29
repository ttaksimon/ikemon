<?php
require_once "classes/auth.php";
require_once "classes/card.php";
require_once "classes/user.php";
session_start();
$auth = new Auth();
$card_repository = new CardRepository();
$user_repository = new UserRepository();

if (!$auth->is_authenticated()) {
    header('Location: login.php');
    die();
} else if (!$auth->getInformation($_SESSION["user"])["admin"]) {
    header('Location: login.php');
    die();
}

function is_empty($input, $key)
{
    return !(isset($input[$key]) && trim($input[$key]) !== "");
}
function validate($input, &$errors, $auth)
{
    if (is_empty($input, "name") ||
        is_empty($input, "type") ||
        is_empty($input, "hp") ||
        is_empty($input, "attack") ||
        is_empty($input, "defense") ||
        is_empty($input, "price") ||
        is_empty($input, "description") ||
        is_empty($input, "image")) {
            $errors[] = "Entering all fields are mandatory.";
    }

    return !(bool) $errors;
}

$errors = [];
if (count($_POST) != 0) {
    if (validate($_POST, $errors, $auth)) {
        $new_card = new Card($_POST["name"], $_POST["type"], $_POST["hp"], $_POST["attack"], 
            $_POST["defense"], $_POST["price"], $_POST["description"], $_POST["image"]);
        $card_repository->add($new_card);

        // az admin kártyái közé kell rakni
        $admin_user = "admin";
        $_POST['numberOfCards'] = count($card_repository->all())-1;
        $filter = function ($item) use ($admin_user) {
            return $item->username === $admin_user;
        };
        $user_repository->update($filter, function(&$item){
            $admin_card_list = (array)$item->cards;
            array_push($admin_card_list, 'card' . $_POST['numberOfCards']);
            $item->cards = $admin_card_list;
        });

        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKémon | New card</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header>
        <div id="logout">
            <a href="logout.php">LOGOUT</a>
        </div>
        <h1><a href="index.php">IKémon</a> > New card</h1>
    </header>
    <div id="content">
        <?php if ($errors) {?>
        <ul>
            <?php foreach ($errors as $error) {?>
            <li><?=$error?></li>
            <?php }?>
        </ul>
        <?php }?>
        <form action="" method="post">
            <label for="name">Name: </label>
            <input type="text" name="name" id="name"><br>
            <label for="type">Type: </label>
            <input type="text" name="type" id="type"><br>
            <label for="hp">HP: </label>
            <input type="number" name="hp" id="hp"><br>
            <label for="attack">Attack: </label>
            <input type="number" name="attack" id="attack"><br>
            <label for="defense">Defense: </label>
            <input type="number" name="defense" id="defense"><br>
            <label for="price">Price: </label>
            <input type="number" name="price" id="price"><br>
            <label for="description">Description: </label>
            <textarea name="description" id="description" cols="20" rows="4"></textarea><br>
            <label for="image">Image: </label>
            <input type="url" name="image" id="image"><br>

            <button type="submit">Save</button>
        </form>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>
</html>