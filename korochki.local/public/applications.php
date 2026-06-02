<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

$result = $cms->query("SELECT * FROM applications
WHERE user_id='$user_id'
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заявки</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
                    <a href="create_application.php">Создать заявку</a>
                        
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
    <div class="slider">
        <div class="slide">
            <img src="images/digital-class_701961-507.jpg">
        </div>
        <div class="slide">
            <img src="images/i.jpg">
        </div>
        <div class="slide">
            <img src="images/team-writes-code-programming-for-app-or-website-free-vector.jpg">
        </div>
    </div>

    <h1>Мои заявки</h1>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Курс</th>
            <th>Дата обучения</th>
            <th>Оплата</th>
            <th>Статус</th>
        </tr>

        <?php while($application = $result->fetch_assoc()){ ?>

            <tr>
                <td>
                    <?php echo $application['id']; ?>
                </td>

                <td>
                    <?php echo $application['course_name']; ?>
                </td>

                <td>
                    <?php echo $application['study_date']; ?>
                </td>

                <td>
                    <?php echo $application['payment_method']; ?>
                </td>

                <td>
                    <?php echo $application['status']; ?>
                </td>
            </tr>

        <?php } ?>

    </table>

</div>

<script src="script.js"></script>

</body>
</html>