<?php
session_start();
include '../config/db.php';

$errors = [];

if (isset($_POST['register'])) {

    $login = $_POST['login'];
    $password = $_POST['password'];
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    if (!preg_match("/^[A-Za-z0-9]{6,}$/", $login)) {
        $errors[] = "Логин должен содержать минимум 6 символов";
    }

    if (strlen($password) < 8) {
        $errors[] = "Пароль должен содержать минимум 8 символов";
    }

    if (!preg_match("/^[А-Яа-яЁё ]+$/u", $fio)) {
        $errors[] = "ФИО должно содержать только кириллицу";
    }

    if (!preg_match("/^8\\([0-9]{3}\\)[0-9]{3}-[0-9]{2}-[0-9]{2}$/", $phone)) {
        $errors[] = "Телефон должен быть в формате 8(XXX)XXX-XX-XX";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Неверный email";
    }

    $check = $cms->query("SELECT * FROM users WHERE login='$login'");

    if ($check->num_rows > 0) {
        $errors[] = "Логин уже занят";
    }

    if (empty($errors)) {

        $cms->query("INSERT INTO users(login,password,fio,phone,email,role)
        VALUES('$login','$password','$fio','$phone','$email','user')");

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корочки.есть</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<header>
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <img src="images/загруженное.svg" alt="Логотип">
            </div>
            <nav>
                <a href="login.php">Авторизация</a>
            </nav>
        </div>
    </div>
</header>

<div class="container">

    <h1>Портал онлайн-курсов «Корочки.есть»</h1>

    <form method="POST">
        <?php
            if (!empty($errors)) {
                foreach ($errors as $error) {
                    echo "<p>$error</p>";
                }
            }
            ?>

        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <input type="text" name="fio" placeholder="ФИО" required>
        <input type="text" name="phone" placeholder="8(999)999-99-99" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit" name="register">Зарегистрироваться</button>

    </form>

    <div class="form-link">
        Уже зарегистрированы?
        <a href="login.php">Войти</a>
    </div>

    <br>

</div>

</body>
</html>