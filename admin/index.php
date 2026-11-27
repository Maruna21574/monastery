<?php
/**
 * Administrácia denného menu – Hostinec Monastery
 * Prihlásenie heslom z inc/config.php (admin_password_hash).
 */
require dirname(__DIR__) . '/inc/bootstrap.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name('monastery_admin');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => base_path() . '/admin/',
    'secure'   => $secure,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];
$self = url('admin/');

/* ---------- Ochrana proti hádaniu hesla (podľa IP) ---------- */
function attempts_file(): string { return DATA_DIR . '/login-attempts.json'; }
function attempts_get(): array
{
    $all = is_file(attempts_file()) ? (json_decode((string) file_get_contents(attempts_file()), true) ?: []) : [];
    $ip = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . cfg('secret'));
    $rec = $all[$ip] ?? ['n' => 0, 't' => 0];
    if (time() - $rec['t'] > 900) { $rec = ['n' => 0, 't' => time()]; }
    return [$all, $ip, $rec];
}
function attempts_put(array $all, string $ip, ?array $rec): void
{
    if ($rec === null) { unset($all[$ip]); } else { $all[$ip] = $rec; }
    foreach ($all as $k => $r) { if (time() - ($r['t'] ?? 0) > 900) unset($all[$k]); }
    @file_put_contents(attempts_file(), json_encode($all), LOCK_EX);
}

$flash = '';
$flashType = 'ok';

/* ---------- Odhlásenie ---------- */
if (isset($_GET['odhlasit'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: ' . $self);
    exit;
}

/* ---------- Prihlásenie ---------- */
if (empty($_SESSION['auth'])) {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$all, $ip, $rec] = attempts_get();
        if ($rec['n'] >= 8) {
            $error = 'Príliš veľa pokusov. Skúste to znova o 15 minút.';
        } elseif (hash_equals($csrf, (string) ($_POST['csrf'] ?? ''))
            && password_verify((string) ($_POST['password'] ?? ''), (string) cfg('admin_password_hash'))) {
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            attempts_put($all, $ip, null);
            header('Location: ' . $self);
            exit;
        } else {
            $rec['n']++;
            $rec['t'] = $rec['t'] ?: time();
            attempts_put($all, $ip, $rec);
            sleep(1);
            $error = 'Nesprávne heslo.';
        }
    }
    ?><!doctype html>
<html lang="sk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Prihlásenie – administrácia | <?= e(cfg('name')) ?></title>
<link rel="icon" href="<?= e(url('favicon.ico')) ?>">
<link rel="stylesheet" href="<?= e(asset('admin/admin.css')) ?>">
</head>
<body class="login">
    <form class="login-card" method="post" action="<?= e($self) ?>">
        <img src="<?= e(url('assets/img/brand/logo-dark.png')) ?>" alt="<?= e(cfg('name')) ?>" width="220">
        <h1>Administrácia denného menu</h1>
        <?php if ($error): ?><p class="alert alert--error"><?= e($error) ?></p><?php endif; ?>
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <label for="pw">Heslo</label>
        <input id="pw" type="password" name="password" autocomplete="current-password" required autofocus>
        <button class="btn" type="submit">Prihlásiť sa</button>
        <a class="back" href="<?= e(url()) ?>">← Späť na web</a>
    </form>
</body>
</html><?php
    exit;
}

/* ---------- Uloženie menu ---------- */
$menu = menu_load();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string) ($_POST['csrf'] ?? ''))) {
        $flash = 'Platnosť formulára vypršala. Skúste to prosím znova.';
        $flashType = 'error';
    } else {
        $t = fn($v, $max = 300) => trim(mb_substr(strip_tags((string) $v), 0, $max));
        $date = fn($v) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? (string) $v : '';
        $in = $_POST;

        $new = [
            'valid_from' => $date($in['valid_from'] ?? ''),
            'valid_to'   => $date($in['valid_to'] ?? ''),
            'soup_info'  => $t($in['soup_info'] ?? '', 120),
            'soup_price' => $t($in['soup_price'] ?? '', 10),
            'days'       => [],
            'weekly'     => [],
            'note'       => $t($in['note'] ?? '', 300),
        ];
        for ($i = 0; $i < 5; $i++) {
            $d = $in['days'][$i] ?? [];
            $meals = [];
            foreach (($d['meals'] ?? []) as $m) {
                if ($t($m['name'] ?? '') !== '') {
                    $meals[] = ['name' => $t($m['name']), 'allergens' => $t($m['allergens'] ?? '', 40)];
                }
            }
            $new['days'][$i] = [
                'soup'           => $t($d['soup'] ?? '', 160),
                'soup_allergens' => $t($d['soup_allergens'] ?? '', 40),
                'meals'          => $meals,
                'price'          => $t($d['price'] ?? '', 10),
                'closed'         => !empty($d['closed']),
                'closed_note'    => $t($d['closed_note'] ?? '', 160),
            ];
        }
        foreach (($in['weekly'] ?? []) as $g) {
            $items = [];
            foreach (($g['items'] ?? []) as $it) {
                if ($t($it['name'] ?? '') !== '') {
                    $items[] = ['no' => $t($it['no'] ?? '', 5), 'name' => $t($it['name']), 'allergens' => $t($it['allergens'] ?? '', 40)];
                }
            }
            if ($items) {
                $new['weekly'][] = ['title' => 'Týždenná ponuka', 'items' => $items, 'price' => $t($g['price'] ?? '', 10)];
            }
        }

        if ($new['valid_from'] && $new['valid_to'] && $new['valid_from'] > $new['valid_to']) {
            $flash = 'Dátum „od“ musí byť skôr ako dátum „do“.';
            $flashType = 'error';
        } elseif (menu_save($new)) {
            header('Location: ' . $self . '?ulozene=1');
            exit;
        } else {
            $flash = 'Menu sa nepodarilo uložiť – skontrolujte práva zápisu do priečinka /data.';
            $flashType = 'error';
        }
        $menu = array_replace($menu, $new);
    }
}
if (isset($_GET['ulozene'])) {
    $flash = 'Menu bolo uložené a je zverejnené na webe.';
}

// Prázdne riadky navyše, aby sa dalo pridávať
$MEALS_ROWS = 3;
$WEEKLY_GROUPS = 4;
$WEEKLY_ITEMS = 3;
?><!doctype html>
<html lang="sk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Denné menu – administrácia | <?= e(cfg('name')) ?></title>
<link rel="icon" href="<?= e(url('favicon.ico')) ?>">
<link rel="stylesheet" href="<?= e(asset('admin/admin.css')) ?>">
</head>
<body>
<header class="topbar">
    <img src="<?= e(url('assets/img/brand/logo-light.png')) ?>" alt="<?= e(cfg('name')) ?>" height="38">
    <span class="topbar__title">Denné menu</span>
    <nav>
        <a href="<?= e(url('denne-menu')) ?>" target="_blank">Zobraziť na webe ↗</a>
        <a href="<?= e($self) ?>?odhlasit=1">Odhlásiť</a>
    </nav>
</header>

<main class="wrap">
    <?php if ($flash): ?><p class="alert alert--<?= $flashType === 'ok' ? 'ok' : 'error' ?>"><?= e($flash) ?></p><?php endif; ?>

    <form method="post" action="<?= e($self) ?>" class="menu-form" id="menuForm">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <section class="card">
            <div class="card__head">
                <h2>Platnosť menu</h2>
                <button type="button" class="btn btn--light" id="nextWeek">Nastaviť na budúci týždeň</button>
            </div>
            <div class="grid grid--4">
                <label>Platné od<input type="date" name="valid_from" value="<?= e($menu['valid_from']) ?>" required></label>
                <label>Platné do<input type="date" name="valid_to" value="<?= e($menu['valid_to']) ?>" required></label>
                <label>Info o polievke<input type="text" name="soup_info" value="<?= e($menu['soup_info']) ?>"></label>
                <label>Cena samostatnej polievky (€)<input type="text" name="soup_price" value="<?= e($menu['soup_price']) ?>" inputmode="decimal"></label>
            </div>
            <p class="hint">Alergény píšte ako čísla oddelené čiarkou, napr. <code>1,3,7</code>. Ceny bez znaku €, napr. <code>7</code> alebo <code>7,50</code>. Prázdne riadky sa ignorujú.</p>
        </section>

        <?php foreach (MENU_DAYS as $i => $dayName):
            $d = $menu['days'][$i];
            $meals = array_pad($d['meals'], max($MEALS_ROWS, count($d['meals'])), ['name' => '', 'allergens' => '']); ?>
            <section class="card day<?= $d['closed'] ? ' is-closed' : '' ?>">
                <div class="card__head">
                    <h2><?= e($dayName) ?> <small data-daydate="<?= $i ?>"></small></h2>
                    <label class="switch"><input type="checkbox" name="days[<?= $i ?>][closed]" value="1"<?= $d['closed'] ? ' checked' : '' ?> data-closed> Zatvorené / bez menu</label>
                </div>
                <div class="closed-note">
                    <label>Poznámka (napr. Štátny sviatok – zatvorené)<input type="text" name="days[<?= $i ?>][closed_note]" value="<?= e($d['closed_note']) ?>"></label>
                </div>
                <div class="day-body">
                    <div class="row row--soup">
                        <label class="grow">Polievka<input type="text" name="days[<?= $i ?>][soup]" value="<?= e($d['soup']) ?>"></label>
                        <label class="small">Alergény<input type="text" name="days[<?= $i ?>][soup_allergens]" value="<?= e($d['soup_allergens']) ?>"></label>
                    </div>
                    <?php foreach ($meals as $n => $m): ?>
                        <div class="row">
                            <span class="num"><?= $n + 1 ?></span>
                            <label class="grow"><span class="sr">Jedlo <?= $n + 1 ?></span><input type="text" name="days[<?= $i ?>][meals][<?= $n ?>][name]" value="<?= e($m['name']) ?>" placeholder="Jedlo <?= $n + 1 ?>"></label>
                            <label class="small"><span class="sr">Alergény</span><input type="text" name="days[<?= $i ?>][meals][<?= $n ?>][allergens]" value="<?= e($m['allergens'] ?? '') ?>" placeholder="1,3,7"></label>
                        </div>
                    <?php endforeach; ?>
                    <div class="row row--price">
                        <label class="small">Cena menu (€)<input type="text" name="days[<?= $i ?>][price]" value="<?= e($d['price']) ?>" inputmode="decimal"></label>
                        <button type="button" class="btn btn--light btn--sm" data-copy-price>Použiť túto cenu pre všetky dni</button>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <section class="card">
            <div class="card__head"><h2>Týždenná ponuka</h2></div>
            <p class="hint">Každá skupina má spoločnú cenu. Číslo jedla je voliteľné (napr. 3, 4, 5…).</p>
            <?php
            $groups = array_pad($menu['weekly'], max($WEEKLY_GROUPS, count($menu['weekly'])), ['items' => [], 'price' => '']);
            foreach ($groups as $gi => $g):
                $items = array_pad($g['items'], max($WEEKLY_ITEMS, count($g['items'])), ['no' => '', 'name' => '', 'allergens' => '']); ?>
                <fieldset class="group">
                    <legend>Skupina <?= $gi + 1 ?></legend>
                    <?php foreach ($items as $ii => $it): ?>
                        <div class="row">
                            <label class="tiny"><span class="sr">Číslo</span><input type="text" name="weekly[<?= $gi ?>][items][<?= $ii ?>][no]" value="<?= e($it['no'] ?? '') ?>" placeholder="č."></label>
                            <label class="grow"><span class="sr">Jedlo</span><input type="text" name="weekly[<?= $gi ?>][items][<?= $ii ?>][name]" value="<?= e($it['name']) ?>" placeholder="Názov jedla"></label>
                            <label class="small"><span class="sr">Alergény</span><input type="text" name="weekly[<?= $gi ?>][items][<?= $ii ?>][allergens]" value="<?= e($it['allergens'] ?? '') ?>" placeholder="1,3,7"></label>
                        </div>
                    <?php endforeach; ?>
                    <div class="row row--price">
                        <label class="small">Cena (€)<input type="text" name="weekly[<?= $gi ?>][price]" value="<?= e($g['price']) ?>" inputmode="decimal"></label>
                    </div>
                </fieldset>
            <?php endforeach; ?>
        </section>

        <section class="card">
            <label>Poznámka pod menu<input type="text" name="note" value="<?= e($menu['note']) ?>"></label>
        </section>

        <div class="savebar">
            <span><?= $menu['updated_at'] ? 'Naposledy uložené: ' . e(date('j. n. Y H:i', strtotime($menu['updated_at']))) : '' ?></span>
            <button class="btn" type="submit">Uložiť a zverejniť menu</button>
        </div>
    </form>
</main>

<script>
(() => {
  const form = document.getElementById('menuForm');
  const from = form.elements['valid_from'];
  const to = form.elements['valid_to'];
  const days = ['Po', 'Ut', 'St', 'Št', 'Pi'];
  const fmt = (d) => d.getDate() + '. ' + (d.getMonth() + 1) + '.';
  const iso = (d) => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

  function updateDates() {
    if (!from.value) return;
    const start = new Date(from.value + 'T12:00:00');
    const monday = new Date(start); monday.setDate(start.getDate() - ((start.getDay() + 6) % 7));
    document.querySelectorAll('[data-daydate]').forEach((el) => {
      const d = new Date(monday); d.setDate(monday.getDate() + Number(el.dataset.daydate));
      el.textContent = fmt(d);
    });
  }
  from.addEventListener('change', updateDates);
  updateDates();

  document.getElementById('nextWeek').addEventListener('click', () => {
    const now = new Date();
    const monday = new Date(now); monday.setHours(12); monday.setDate(now.getDate() + ((8 - now.getDay()) % 7 || 7));
    const friday = new Date(monday); friday.setDate(monday.getDate() + 4);
    from.value = iso(monday); to.value = iso(friday);
    updateDates();
  });

  document.querySelectorAll('[data-closed]').forEach((cb) => {
    cb.addEventListener('change', () => cb.closest('.day').classList.toggle('is-closed', cb.checked));
  });

  document.querySelectorAll('[data-copy-price]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const val = btn.closest('.row').querySelector('input').value;
      document.querySelectorAll('input[name$="[price]"]').forEach((inp) => { if (/^days/.test(inp.name)) inp.value = val; });
    });
  });

  let dirty = false;
  form.addEventListener('input', () => { dirty = true; });
  form.addEventListener('submit', () => { dirty = false; });
  window.addEventListener('beforeunload', (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();
</script>
</body>
</html>
