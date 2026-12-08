<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Нужен POST'], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input');
if ($raw === false || strlen($raw) > 8000) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Слишком длинная заявка'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Некорректные данные'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (trim((string) ($data['company'] ?? '')) !== '') {
    echo json_encode(['ok' => true, 'skipped' => true]);
    exit;
}

function line(array $data, string $key, int $max): string
{
    $value = trim((string) ($data[$key] ?? ''));
    $value = str_replace(["\r", "\n"], ' ', $value);
    if (mb_strlen($value) > $max) {
        $value = mb_substr($value, 0, $max);
    }
    return $value;
}

$name = line($data, 'name', 80);
$phone = line($data, 'phone', 30);
$page = line($data, 'page', 120);
$comment = trim((string) ($data['comment'] ?? ''));
$comment = str_replace(["\r\n", "\r"], "\n", $comment);
if (mb_strlen($comment) > 1000) {
    $comment = mb_substr($comment, 0, 1000);
}

if ($name === '' || $phone === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Укажите имя и телефон'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!preg_match('/^[0-9+()\-\s]{5,30}$/u', $phone)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Проверьте номер телефона'], JSON_UNESCAPED_UNICODE);
    exit;
}

$to = 'welcome@clean-clinic.ru';
$subject = 'Заявка с clinicvl.ru: ' . ($page !== '' ? $page : 'сайт');
$body = "Имя: {$name}\nТелефон: {$phone}\nСтраница: {$page}\n\nКомментарий:\n{$comment}\n";
$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$headers = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'From: clinicvl.ru <noreply@clinicvl.ru>',
]);

if (!function_exists('mail') || !@mail($to, $encodedSubject, $body, $headers)) {
    http_response_code(502);
    echo json_encode(['ok' => false, 'error' => 'Почта хостинга не приняла письмо. Позвоните в клинику.'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
