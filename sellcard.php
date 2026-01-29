<?php
session_start();
require_once "classes/card.php";
require_once "classes/user.php";
$card_repository = new CardRepository();
$user_repository = new UserRepository();
$cards = $card_repository->all();

if (isset($_GET['sell'])) {
    $user = $_SESSION['user'];
    $_SESSION['cards'] = $cards;
    $filter = function ($item) use ($user) {
        return isset($item->username) && $item->username === $user;
    };
    $user_repository->update($filter, function(&$item) {
        // elveszem az eladott kártyát a felhasználótól
        $user_card_list = (array)$item->cards;
        $key = array_search($_GET['sell'], $user_card_list);
        if ($key !== false) {
            unset($user_card_list[$key]);
        }
        $item->cards = array_values($user_card_list);

        // és a pénzt is odaadom a felhasználónak
        $item->money = $item->money + ($_SESSION['cards'][$_GET['sell']]->price * 0.9);
    });

    // visszaadom a kártyát az adminnak
    $user = "admin";
    $filter = function ($item) use ($user) {
        return isset($item->username) && $item->username === $user;
    };
    $user_repository->update($filter, function(&$item) {
        $admin_card_list = (array)$item->cards;
        array_push($admin_card_list, $_GET['sell']);
        $item->cards = $admin_card_list;
    });
}
header('Location: profile.php');
die();
?>