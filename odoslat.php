<?php
/**
 * Spracovanie dopytu z formulára (AJAX aj klasické odoslanie).
 */
require __DIR__ . '/inc/bootstrap.php';

$isAjax = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch')
    || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function respond(bool $ok, string $message, array $errors = []): never
{
    global $isAjax;
    if ($isAjax) {
        http_response_code($ok ? 200 : 422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $back = $_SERVER['HTTP_REFERER'] ?? url('kontakt');
    $back = preg_replace('/[?#].*$/', '', $back);
    if ($ok) {
        header('Location: ' . $back . '?odoslane=1#dopyt', true, 303);
        exit;
    }
    // Bez JS: jednoduchá chybová stránka
    http_response_code(422);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Chyba formulára</title>';
    echo '<body style="font-family:sans-serif;max-width:40rem;margin:4rem auto;padding:0 1rem;line-height:1.6">';
    echo '<h1>Formulár sa nepodarilo odoslať</h1><p>' . e($message) . '</p>';
    if ($errors) {
        echo '<ul><li>' . implode('</li><li>', array_map('e', $errors)) . '</li></ul>';
    }
    echo '<p><a href="javascript:history.back()">← Späť na formulár</a> alebo volajte <a href="tel:' . e(cfg('phone_href')) . '">' . e(cfg('phone')) . '</a></p></body>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('kontakt'), true, 303);
    exit;
}

// Antispam: honeypot + podpísaný čas načítania formulára
if (!empty($_POST['website'])) {
    respond(true, 'Ďakujeme!');
}
if (!form_token_valid((string) ($_POST['token'] ?? ''))) {
    respond(false, 'Formulár vypršal alebo bol odoslaný príliš rýchlo. Obnovte prosím stránku a skúste to znova.');
}

$clean = fn(string $k, int $max = 200) => trim(mb_substr(strip_tags((string) ($_POST[$k] ?? '')), 0, $max));
$data = [
    'type'    => $clean('type', 80),
    'date'    => $clean('date', 20),
    'guests'  => $clean('guests', 10),
    'time'    => $clean('time', 5),
    'name'    => $clean('name', 120),
    'phone'   => $clean('phone', 40),
    'email'   => $clean('email', 160),
    'message' => trim(mb_substr((string) ($_POST['message'] ?? ''), 0, 4000)),
    'source'  => $clean('source', 40),
];

$errors = [];
if ($data['name'] === '') {
    $errors['name'] = 'Vyplňte meno.';
}
if (!preg_match('/^[0-9 +()\/-]{9,}$/', $data['phone'])) {
    $errors['phone'] = 'Zadajte platné telefónne číslo.';
}
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'E-mail nemá správny tvar.';
}
if (empty($_POST['consent'])) {
    $errors['consent'] = 'Potrebujeme váš súhlas so spracovaním údajov.';
}
if ($data['date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date'])) {
    $errors['date'] = 'Neplatný dátum.';
}
if ($data['time'] !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $data['time'])) {
    $errors['time'] = 'Neplatný čas.';
}
if ($errors) {
    respond(false, 'Skontrolujte prosím zvýraznené polia.', $errors);
}

// Odoslanie e-mailu
$to = (string) cfg('form_to');
if ($to === '') {
    respond(false, 'Odosielanie formulára zatiaľ nie je nastavené. Zavolajte nám prosím na ' . cfg('phone') . '.');
}

$host = preg_replace('/^www\./', '', preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost'));
$from = cfg('form_from') ?: 'web@' . $host;

$dateHuman = $data['date'] ? date('j. n. Y', strtotime($data['date'])) : '—';
$lines = [
    'Nový dopyt z webu ' . cfg('name'),
    str_repeat('=', 40),
    'Typ akcie:     ' . ($data['type'] ?: '—'),
    'Dátum:         ' . $dateHuman,
    'Čas:           ' . ($data['time'] ?: '—'),
    'Počet hostí:   ' . ($data['guests'] ?: '—'),
    '',
    'Meno:          ' . $data['name'],
    'Telefón:       ' . $data['phone'],
    'E-mail:        ' . ($data['email'] ?: '—'),
    '',
    'Správa:',
    $data['message'] ?: '—',
    '',
    str_repeat('-', 40),
    'Odoslané: ' . date('j. n. Y H:i') . ' zo stránky /' . $data['source'],
];
$body = implode("\r\n", $lines);

$subject = 'Dopyt: ' . ($data['type'] ?: 'web') . ' – ' . $data['name'] . ($data['date'] ? ' (' . $dateHuman . ')' : '');
$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$fromName = '=?UTF-8?B?' . base64_encode(cfg('name') . ' – web') . '?=';

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'From: ' . $fromName . ' <' . $from . '>',
    'X-Mailer: PHP',
];
if ($data['email'] !== '') {
    $headers[] = 'Reply-To: ' . $data['email'];
}

$ok = @mail($to, $encodedSubject, $body, implode("\r\n", $headers), '-f' . $from);
if (!$ok) {
    // na niektorých hostingoch parameter -f nie je povolený
    $ok = @mail($to, $encodedSubject, $body, implode("\r\n", $headers));
}

if (!$ok) {
    respond(false, 'E-mail sa nepodarilo odoslať. Zavolajte nám prosím na ' . cfg('phone') . '.');
}

respond(true, 'Ďakujeme! Váš dopyt sme prijali a čoskoro sa vám ozveme.');
