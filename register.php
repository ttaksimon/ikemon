<?php
// session_start();
require_once "classes/auth.php";
$auth = new Auth();
function is_empty($input, $key)
{
    return !(isset($input[$key]) && trim($input[$key]) !== "");
}
function validate($input, &$errors, $auth)
{
    if (is_empty($input, "username")) {
        $errors[] = "Entering an username is mandatory.";
    }

    if (is_empty($input, "email")) {
        $errors[] = "Entering an email is mandatory.";
    } else if (!filter_var($input["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "The e-mail format is incorrect.";
    }

    if (is_empty($input, "password1") || is_empty($input, "password2")) {
        $errors[] = "Entering a password is mandatory.";
    } else if ($input["password1"] !== $input["password2"]) {
        $errors[] = "The password does not match.";
    }

    if (count($errors) == 0) {
        if ($auth->user_exists($input['username'])) {
            $errors[] = "User already exists.";
        }
    }

    return !(bool) $errors;
}

$errors = [];
if (count($_POST) != 0) {
    if (validate($_POST, $errors, $auth)) {
        $_POST["password"] = $_POST["password1"];
        unset($_POST["password1"]);
        unset($_POST["password2"]);
        $_POST["money"] = 600;
        $_POST["admin"] = false;
        $_POST["cards"] = [];
        $auth->register($_POST);
        header('Location: login.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKémon | Registration</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header>
        <h1><a href="index.php">IKémon</a> > Registration</h1>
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
            <label for="username">Username: </label>
            <input type="text" name="username" id="username" value="<?=$_POST["username"] ?? ""?>"><br>

            <label for="email">E-mail:</label>
            <input type="text" name="email" id="email" value="<?=$_POST["email"] ?? ""?>"><br>

            <label for="password1">Password:</label>
            <input type="password" name="password1" id="password1"><br>

            <label for="password2">Password:</label>
            <input type="password" name="password2" id="password2"><br>

            <input type="submit" value="Registration">
        </form>
        <a href="login.php">Login</a>
    </div>
    <footer>
        <p>IKémon | ELTE IK Webprogramozás</p>
    </footer>
</body>
</html>