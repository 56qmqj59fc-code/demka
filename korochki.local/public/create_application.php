<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['create'])){

    $user_id = $_SESSION['user']['id'];

    $course_name = $_POST['course_name'];
    $study_date = $_POST['study_date'];
    $payment_method = $_POST['payment_method'];

    $cms->query("INSERT INTO applications
    (user_id, course_name, study_date, payment_method, status)
    VALUES
    ('$user_id','$course_name','$study_date','$payment_method','Новая')");

    $message = "Заявка успешно создана";

}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создание заявки</title>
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
                <?php if(isset($_SESSION['user'])){ ?>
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

    <h1>Создание заявки</h1>

    <form method="POST">

        <select name="course_name" required>

            <option value="">Выберите курс</option>
            <option>Основы алгоритмизации и программирования</option>
            <option>Основы веб-дизайна</option>
            <option>Основы проектирования баз данных</option>
   
        </select>

        <input type="date" name="study_date" required>
    
        <select name="payment_method" required>

            <option value="">Способ оплаты</option>
            <option>Наличные</option>
            <option>Банковская карта</option>

        </select>

        <button type="submit" name="create"> Создать заявку </button>
            
    </form>

    <br>

    <?php

    if(isset($message)){
        echo "<p class='success'>$message</p>";
    }

    ?>

</div>

</body>
</html>