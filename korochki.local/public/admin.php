<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['user']['role'] != 'admin'){
    header("Location: applications.php");
    exit();
}

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $status = $_POST['status'];

    $cms->query("UPDATE applications
    SET status='$status'
    WHERE id='$id'");

}

$result = $cms->query("SELECT applications.*, users.fio
FROM applications
INNER JOIN users
ON applications.user_id = users.id
ORDER BY applications.id DESC");

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель</title>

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
                <a href="logout.php">Выход</a>       
            </nav>
        </div>
    </div>
</header>

<div class="container">

    <h1>Админ панель</h1>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Курс</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Изменить</th>
        </tr>

        <?php while($application = $result->fetch_assoc()){ ?>

            <tr>
                <td>
                    <?php echo $application['id']; ?>
                </td>
                <td>
                    <?php echo $application['fio']; ?>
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
                <td>

                    <form method="POST">

                        <input type="hidden" name="id" value="<?php echo $application['id']; ?>">
                            
                        <select name="status">
                            <option>Новая</option>
                            <option>Идет обучение</option>
                            <option>Обучение завершено</option>
                        </select>

                        <button type="submit" name="update">Изменить</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>