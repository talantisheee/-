<?php
$token = "7788219185:AAH3H91UI5aYhNbGsoHtLO7Wh_HAoE6aHs0"; // токен без ; внутри
$chat_id = "8009046486"; // без пробелов

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $company = htmlspecialchars($_POST['company']);
    $phone = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);

    $txt = "📩 Новая заявка с сайта:\n";
    $txt .= "Имя: $name\nКомпания: $company\nТелефон: $phone\nЗадача: $message";

    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=".urlencode($txt);

    $result = file_get_contents($url);
    if ($result) {
        echo "Сообщение отправлено!";
    } else {
        echo "Ошибка при отправке!";
    }
}
?>
