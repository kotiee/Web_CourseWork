<?php
// Подключение к базе данных (замените данными своей базы данных)
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "JapanSymphonyBooking";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Получение данных из формы
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $date = isset($_POST['date']) ? $_POST['date'] : '';
    $time = isset($_POST['time']) ? $_POST['time'] : '';
    $restaurantAddress = isset($_POST['restaurantAddress']) ? $_POST['restaurantAddress'] : '';

    $currentDateTime = date("Y-m-d H:i:s");
$reservationDateTime = $date . ' ' . $time;

// Определение времени открытия и закрытия ресторана
$openingTime = strtotime('10:00:00');
$closingTime = strtotime('22:00:00');
$reservationTime = strtotime($time);

// Проверка наличия значений перед записью в базу данных
if (!empty($name) && !empty($email) && !empty($phone) && !empty($date) && !empty($time) && !empty($restaurantAddress)) {
    // Проверка на прошедшую дату и время
    if ($currentDateTime > $reservationDateTime) {
        $response = array(
            'success' => false,
            'error' => 'Выбранное время для бронирования уже прошло.'
        );
    } elseif ($reservationTime < $openingTime || $reservationTime > $closingTime) {
        $response = array(
            'success' => false,
            'error' => 'Бронирование доступно только с 10:00 до 22:00.'
        );
    } else {
        // Запись данных в базу данных
        $sql = "INSERT INTO reservations (name, email, phone, reservation_date, reservation_time, restaurant_address) 
                VALUES ('$name', '$email', '$phone', '$date', '$time', '$restaurantAddress')";

        if ($conn->query($sql) === TRUE) {
            $response = array(
                'success' => true,
                'message' => 'Вы забронировали столик на ' . $date . ' и ' . $time
            );
        } else {
            $response = array(
                'success' => false,
                'error' => 'Ошибка при записи в базу данных: ' . $conn->error
            );
        }
    }
} else {
    $response = array(
        'success' => false,
        'error' => 'Не все данные были переданы.'
    );
}

} else {
    // Если запрос не является POST-запросом, возвращаем ошибку
    $response = array(
        'success' => false,
        'error' => 'Invalid request method'
    );
}

// Отправка ответа в формате JSON
header('Content-Type: application/json');
echo json_encode($response);

$conn->close();
?>
