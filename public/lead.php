<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const RECIPIENT = 'info.clean-clinic@bk.ru';
const ALLOWED_ORIGINS = [
    'https://clinicvl.ru',
    'https://www.clinicvl.ru',
    'http://clinicvl.ru',
    'http://www.clinicvl.ru',
];
const MIN_FILL_MS = 2000;
const MAX_AGE_MS = 12 * 60 * 60 * 1000;
const IP_GAP_SECONDS = 30;
const IP_HOUR_LIMIT = 8;
const PHONE_GAP_SECONDS = 30 * 60;
const GLOBAL_HOUR_LIMIT = 30;

function fail(int $status, string $error): void
{
    http_response_code($status);
    echo json_encode(['ok' => false, 'error' => $error], JSON_UNESCAPED_UNICODE);
    exit;
}

function accept(bool $skipped = false): void
{
    echo json_encode($skipped ? ['ok' => true, 'skipped' => true] : ['ok' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

function requestOrigin(): string
{
    $origin = trim((string) ($_SERVER['HTTP_ORIGIN'] ?? ''));
    if ($origin !== '') {
        return rtrim($origin, '/');
    }

    $parts = parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''));
    if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
        return '';
    }

    return $parts['scheme'] . '://' . $parts['host'];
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

/**
 * Общий предел защищает ящик: даже с тысяч адресов за час уйдёт не больше GLOBAL_HOUR_LIMIT писем.
 * Возвращает текст отказа или null, если отправку можно делать.
 */
function admit(string $ip, string $phone): ?string
{
    $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'clinicvl-lead-rate.json';
    $fh = fopen($path, 'c+');
    if ($fh === false) {
        return 'Заявку сейчас не отправить. Позвоните в клинику.';
    }
    if (!flock($fh, LOCK_EX)) {
        fclose($fh);
        return 'Заявку сейчас не отправить. Позвоните в клинику.';
    }

    $state = json_decode((string) stream_get_contents($fh), true);
    if (!is_array($state)) {
        $state = [];
    }

    $now = time();
    $hits = [];
    foreach (is_array($state['hits'] ?? null) ? $state['hits'] : [] as $hit) {
        if (is_array($hit) && ($hit['t'] ?? 0) >= $now - 3600) {
            $hits[] = ['ip' => (string) ($hit['ip'] ?? ''), 't' => (int) $hit['t']];
        }
    }

    $phones = [];
    foreach (is_array($state['phones'] ?? null) ? $state['phones'] : [] as $key => $sentAt) {
        if (is_string($key) && is_int($sentAt) && $sentAt >= $now - PHONE_GAP_SECONDS) {
            $phones[$key] = $sentAt;
        }
    }

    $ipHits = array_values(array_filter($hits, static fn (array $hit): bool => $hit['ip'] === $ip));
    $lastIp = 0;
    foreach ($ipHits as $hit) {
        $lastIp = max($lastIp, $hit['t']);
    }

    $reason = null;
    if ($now - $lastIp < IP_GAP_SECONDS) {
        $reason = 'Подождите немного и отправьте ещё раз или позвоните в клинику.';
    } elseif (count($ipHits) >= IP_HOUR_LIMIT) {
        $reason = 'Слишком много заявок с вашего адреса. Позвоните в клинику.';
    } elseif (count($hits) >= GLOBAL_HOUR_LIMIT) {
        $reason = 'Сейчас много заявок. Позвоните в клинику.';
    } elseif (isset($phones[$phone]) && $now - $phones[$phone] < PHONE_GAP_SECONDS) {
        $reason = 'Заявка с этим номером уже есть. Администратор перезвонит.';
    }

    if ($reason === null) {
        $hits[] = ['ip' => $ip, 't' => $now];
        $phones[$phone] = $now;
        rewind($fh);
        ftruncate($fh, 0);
        fwrite($fh, json_encode(['hits' => $hits, 'phones' => $phones], JSON_UNESCAPED_UNICODE));
        fflush($fh);
    }

    flock($fh, LOCK_UN);
    fclose($fh);
    return $reason;
}

/** Слот занимается до отправки. Если почта не приняла письмо, отдаём его обратно. */
function release(string $ip, string $phone): void
{
    $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'clinicvl-lead-rate.json';
    $fh = fopen($path, 'c+');
    if ($fh === false || !flock($fh, LOCK_EX)) {
        if (is_resource($fh)) {
            fclose($fh);
        }
        return;
    }

    $state = json_decode((string) stream_get_contents($fh), true);
    if (!is_array($state)) {
        flock($fh, LOCK_UN);
        fclose($fh);
        return;
    }

    $hits = is_array($state['hits'] ?? null) ? $state['hits'] : [];
    for ($i = count($hits) - 1; $i >= 0; $i--) {
        if (is_array($hits[$i]) && ($hits[$i]['ip'] ?? '') === $ip) {
            array_splice($hits, $i, 1);
            break;
        }
    }
    $phones = is_array($state['phones'] ?? null) ? $state['phones'] : [];
    unset($phones[$phone]);

    rewind($fh);
    ftruncate($fh, 0);
    fwrite($fh, json_encode(['hits' => $hits, 'phones' => $phones], JSON_UNESCAPED_UNICODE));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    fail(405, 'Нужен POST');
}

$contentType = strtolower(trim(explode(';', (string) ($_SERVER['CONTENT_TYPE'] ?? ''), 2)[0]));
if ($contentType !== 'application/json') {
    fail(415, 'Некорректные данные');
}

$length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
if ($length < 2 || $length > 8000) {
    fail(400, 'Слишком длинная заявка');
}

if (!in_array(requestOrigin(), ALLOWED_ORIGINS, true)) {
    fail(403, 'Откройте форму на сайте клиники.');
}

$raw = file_get_contents('php://input');
if ($raw === false || strlen($raw) > 8000) {
    fail(400, 'Слишком длинная заявка');
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    fail(400, 'Некорректные данные');
}

if (trim((string) ($data['company'] ?? '')) !== '') {
    accept(true);
}

$name = line($data, 'name', 80);
$phone = line($data, 'phone', 30);
$page = line($data, 'page', 80);
$comment = trim((string) ($data['comment'] ?? ''));
$comment = str_replace(["\r\n", "\r"], "\n", $comment);
if (mb_strlen($comment) > 1000) {
    $comment = mb_substr($comment, 0, 1000);
}

if ($name === '' || $phone === '') {
    fail(422, 'Укажите имя и телефон');
}

$digits = preg_replace('/\D+/', '', $phone) ?? '';
$dropPrefix = str_starts_with(trim($phone), '+')
    || str_starts_with($digits, '8')
    || str_starts_with($digits, '7');
$national = $dropPrefix ? substr($digits, 1) : $digits;
if (strlen($national) !== 10) {
    fail(422, 'Проверьте номер телефона');
}
$phone = sprintf(
    '+7 (%s) %s-%s-%s',
    substr($national, 0, 3),
    substr($national, 3, 3),
    substr($national, 6, 2),
    substr($national, 8, 2),
);
$digits = $national;

if (preg_match('/https?:|www\./i', $name . "\n" . $comment) === 1) {
    accept(true);
}

if (!preg_match('/^[\p{L}\p{N} .,—-]{1,80}$/u', $page)) {
    $page = 'сайт';
}

$started = (int) ($data['started'] ?? 0);
$elapsed = (int) round(microtime(true) * 1000) - $started;
// Отрицательный elapsed — часы посетителя спешат. Большой уход в будущее или прошлое отклоняем.
if ($started <= 0 || $elapsed > MAX_AGE_MS || $elapsed < -120000 || ($elapsed >= 0 && $elapsed < MIN_FILL_MS)) {
    fail(422, 'Отправьте заявку ещё раз.');
}

$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
if ($ip === '') {
    fail(403, 'Заявку сейчас не отправить. Позвоните в клинику.');
}

$phoneKey = hash('sha256', $digits);
$reason = admit($ip, $phoneKey);
if ($reason !== null) {
    fail(429, $reason);
}

$subject = 'Заявка с clinicvl.ru: ' . $page;
$body = "Имя: {$name}\nТелефон: {$phone}\nСтраница: {$page}\n\nКомментарий:\n{$comment}\n";
$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$headers = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'From: Clean Clinic <noreply@clinicvl.ru>',
]);

if (!function_exists('mail') || !@mail(RECIPIENT, $encodedSubject, $body, $headers)) {
    release($ip, $phoneKey);
    fail(502, 'Почта хостинга не приняла письмо. Позвоните в клинику.');
}

accept();
