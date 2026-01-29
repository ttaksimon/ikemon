<?php
require_once "classes/auth.php";
require_once "classes/card.php";
// session_start();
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

if ($errors) {
    echo '<ul>';
        foreach ($errors as $error) {
        echo '<li>' . $error . '</li>';
        }
    echo '</ul>';
}
$give_card = $_SESSION['card_list'];
echo '
    <form action="" method="post">
        <label for="name">Name: </label>
        <input type="text" name="name" id="name" value="' . $cards[$_SESSION['card_list']]->name . '"><br>
        <label for="type">Type: </label>
        <input type="text" name="type" id="type" value="' . $cards[$_SESSION['card_list']]->type . '"><br>
        <label for="hp">HP: </label>
        <input type="number" name="hp" id="hp" value="' . $cards[$_SESSION['card_list']]->hp . '"><br>
        <label for="attack">Attack: </label>
        <input type="number" name="attack" id="attack" value="' . $cards[$_SESSION['card_list']]->attack . '"><br>
        <label for="defense">Defense: </label>
        <input type="number" name="defense" id="defense" value="' . $cards[$_SESSION['card_list']]->defense . '"><br>
        <label for="price">Price: </label>
        <input type="number" name="price" id="price" value="' . $cards[$_SESSION['card_list']]->price . '"><br>
        <label for="description">Description: </label>
        <textarea name="description" id="description" cols="40" rows="4">' . $cards[$_SESSION['card_list']]->description . '</textarea><br>
        <label for="image">Image: </label>
        <input type="url" name="image" id="image" value="' . $cards[$_SESSION['card_list']]->image . '"><br>

        <button type="submit">Save</button>   
    </form>';
var_dump($_POST);
if (count($_POST) != 0) {
    if (validate($_POST, $errors, $auth)) {
        $card = $cards[$give_card]->name;
        $filter = function($item) use ($card) {
            return $item->name === $card;
        };
        $card_repository->update($filter, function(&$item) {
            $item->name = $_POST['name'];
            $item->type = $_POST['type'];
            $item->hp = $_POST['hp'];
            $item->defense = $_POST['defense'];
            $item->price = $_POST['price'];
            $item->description = $_POST['description'];
            $item->image = $_POST['image'];
        });
        header('Location: index.php');
        exit();
    }
}
?>