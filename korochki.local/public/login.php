<?php
session_start();
include '../config/db.php';

$message = "";

if (isset($_POST['login'])) {

    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE login='$login'";
    $result = $cms->query($sql);

    if ($result && $result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if ($user['password'] == $password) {

            $_SESSION['user'] = $user;

            if ($user['role'] == 'admin') {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: applications.php");
                exit();
            }

        } else {
            $message = "Неверный пароль";
        }

    } else {
        $message = "Пользователь не найден";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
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
                <a href="index.php">Регистрация</a>

                <?php if(isset($_SESSION['user'])){ ?>
                    <a href="create_application.php">Создать заявку</a>
                    <a href="applications.php">Мои заявки</a>
   
                    <?php if($_SESSION['user']['role'] == 'admin'){ ?>
                        <a href="admin.php">Админ панель</a>
  
                    <?php } ?>

                    <a href="logout.php">Выход</a>

                <?php } ?>
            </nav>
        </div>
    </div>
</header>

<div class="container">

    <h1>Авторизация</h1>

    <form method="POST">

        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit" name="submit_login">Войти</button>
    
    </form>

        <div class="form-link">
            Еще не зарегистрированы?
            <a href="index.php">Зарегистрироваться</a>
        </div>

    <br>

    <?php
    if (!empty($message)) {
        echo "<p>$message</p>";
    }
    ?>

</div>

</body>
</html>