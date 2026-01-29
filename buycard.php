<?php
session_start();
require_once "classes/auth.php";
require_once "classes/card.php";
require_once "classes/user.php";
$auth = new Auth();
$card_repository = new CardRepository();
$user_repository = new UserRepository();
$cards = $card_repository->all();

if (isset($_GET['buy']) && in_array($_GET['buy'], $auth->getInformation('admin')["cards"]) &&
        $auth->getInformation($_SESSION['user'])['money'] >= $cards[$_GET['buy']]->price &&
        count($auth->getInformation($_SESSION['user'])['cards']) < 5) {
    // Megvásárlás
    $user = $_SESSION['user'];
    $filter = function ($item) use ($user) {
        return isset($item->username) && $item->username === $user;
    };
    $_POST['card_price'] = $cards[$_GET['buy']]->price;
    $user_repository->update($filter, function (&$item) {
        $item->money = $item->money - $_POST['card_price'];
        $user_card_list = (array)$item->cards;
        array_push($user_card_list, $_GET['buy']);
        $item->cards = $user_card_list;
    });
    
    // az admintól pedig el kell venni a kártyát.
    $admin_user = "admin";
    $filter = function ($item) use ($admin_user) {
        return $item->username === $admin_user;
    };
    $user_repository->update($filter, function (&$item) {
        $admin_card_list = (array)$item->cards;
        $key = array_search($_GET['buy'], $admin_card_list);
        if ($key !== false) {
            unset($admin_card_list[$key]);
        }
        $item->cards = array_values($admin_card_list);
    });
}
header('Location: index.php');
die();
?>
    