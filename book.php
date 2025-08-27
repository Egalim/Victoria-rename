<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width">
        <link rel="stylesheet" href="style/main.css">
        <link rel="stylesheet" href="style/style.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
        <title>Victoria</title>
    </head>
    <body>
    <div class="container"> 
        
         <div class="header">
            <div class="logo">
            <img src="icon/logo.svg" alt="logo">
            </div>
            <ul class="nav">
                <li><a href="index.html">Главная</a></li>
                <li><a href="rooms.html">Номера</a></li>
                <li><a href="service.html">Услуги</a></li>
                <li><a href="feedback.html">Отзывы</a></li>
                <li><a href="contact.html">Контакты</a></li>
            </ul>
            <div class="contact-header">
                <p>телефон ресепшн</p>
                <a href="tel:+7 (3532) 75-76-12">+7 (3532) 75-76-12</a>
            </div>
        </div>
<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "victoria";

$conn = mysqli_connect($servername, $username, $password, $dbname);


if(isset($_POST['submit'])) {
$errors = []; // массив для хранения ошибок

// проверка заполнения полей
if(empty($_POST['checkin'])) {
  $errors[] = 'Пожалуйста, укажите дату заезда';
}

if(empty($_POST['checkout'])) {
  $errors[] = 'Пожалуйста, укажите дату выезда';
}

if(empty($_POST['guests'])) {
  $errors[] = 'Пожалуйста, укажите количество гостей';
}
    
if(empty($_POST['phone'])) {
  $errors[] = 'Пожалуйста, укажите номер телефона';
}

if(empty($_POST['room_type'])) {
  $errors[] = 'Пожалуйста, укажите тип номера';
}

if(empty($_POST['name'])) {
  $errors[] = 'Пожалуйста, укажите ваше имя';
}

if(empty($_POST['email'])) {
  $errors[] = 'Пожалуйста, укажите адрес электронной почты';
}
}


if(empty($errors)) {
  $checkin = $_POST['checkin'];
  $checkout = $_POST['checkout'];
  $guests = $_POST['guests'];
  $name = $_POST['name'];
  $email = $_POST['email'];
    $phone = $_POST['phone'];
  
  // сохранение данных в базу данных
  // Проверка наличия свободных номеров заданного типа
$room_type = $_POST['room_type'];

$sql = "SELECT * FROM rooms WHERE is_booked=0 AND room_type='$room_type'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // Бронирование номера
    $row = mysqli_fetch_assoc($result);
    $room_number = $row['room_number'];
    
    $sql = "INSERT INTO customers (name, email, phone)
        VALUES ('$name', '$email', '$phone')";
    mysqli_query($conn, $sql);

    $customer_id = mysqli_insert_id($conn);

    // Бронирование номера и добавление информации о брони в базу данных
    $sql = "UPDATE rooms SET is_booked=1 WHERE room_number=$room_number";
    mysqli_query($conn, $sql);

    $sql = "INSERT INTO bookings (customer_id, room_number, checkin, checkout)
            VALUES ($customer_id, $room_number, '$checkin', '$checkout')";
    mysqli_query($conn, $sql);

    echo "Номер $room_number типа $room_type успешно забронирован!";
} else {
    echo "Извините, свободных номеров типа $room_type на выбранные даты нет. Попробуйте выбрать другой тип или даты.";
}
  
  // отправка письма подтверждения бронирования
$to = $email; // адрес электронной почты пользователя
$subject = 'Подтверждение бронирования номера';
$message = "Спасибо за ваше бронирование.\n\n";
$message .= "Вы забронировали номер на следующие даты: \n";
$message .="Датазаезда:".checkin."\n";
$message .="Датавыезда:".checkout."\n";
$message .="Типномера:".room_type."\n\n";
$message .="Вашеимя:".name."\n";
$headers .= "From: elegalimele@gmail.com\r\n";
$headers .= "Reply-To: elegalimele@gmail.com\r\n";

if(mail($to, $subject, $message, headers)) {
    echo 'Спасибо за вашу бронь. Письмо подтверждения отправлено на '.email;
}
else {
echo 'Ошибка при отправке письма подтверждения';
}
}

// если есть ошибки, выводим их пользователю
else {
echo '<ul>';
foreach ($errors as $error) {
    echo '<li>'. $error .'</li>';
}
echo '</ul>';
}
        
mysqli_close($conn);
?>


    <footer>
        <h4>© 2013 Гостиница «Виктория» в Оренбурге, все права защищены.</h4>
    </footer>

</div>
</body>
</html>