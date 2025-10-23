<?php
// Обработчик формы для отправки заявок на электронную почту.
// Скрипт принимает POST-запросы, собирает данные из формы и отправляет
// электронное письмо на указанный адрес, затем возвращает JSON-ответ.

// Указываем тип содержимого ответа
header('Content-Type: application/json; charset=utf-8');

// Настройки получателя и отправителя
$to      = 'profzashchita@internet.ru';            // Адрес для получения заявок
$subject = 'Новая заявка с сайта Профзащита';      // Тема письма
$from    = 'no-reply@profzashchita.ru';            // Адрес отправителя (должен существовать на домене)

// Принимаем только POST-запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Method not allowed']);
    exit;
}

// Получаем и очищаем входные данные
$name    = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '');
$phone   = trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '');
$case    = trim(filter_input(INPUT_POST, 'case', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '');
$message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '');

// Проверяем обязательные поля
if ($name === '' || $phone === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Пожалуйста, заполните имя и телефон']);
    exit;
}

// Формируем текст письма
$body  = "Имя: {$name}\n";
$body .= "Телефон: {$phone}\n";
if ($case !== '') {
    $body .= "Тип дела: {$case}\n";
}
if ($message !== '') {
    $body .= "Сообщение:\n{$message}\n";
}
$body .= "\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'неизвестно') . "  UA: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'неизвестно');

// Заголовки письма
$headers  = "From: Профзащита <{$from}>\r\n";
$headers .= "Reply-To: {$from}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Отправляем письмо
$ok = @mail($to, $subject, $body, $headers);

// Возвращаем JSON-ответ
echo json_encode(['ok' => $ok ? true : false]);
?>