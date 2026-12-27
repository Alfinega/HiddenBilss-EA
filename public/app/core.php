<?php
// Shared by the website forms and the dashboard: settings, database, limits and small helpers.
declare(strict_types=1);
error_reporting(E_ALL); ini_set('display_errors', '0'); ini_set('log_errors', '1');
date_default_timezone_set('Africa/Kampala');

const STATUSES = ['new' => 'New', 'replied' => 'Replied', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'spam' => 'Spam'];
const MAIL_HOST = 'premium901.web-hosting.com'; // the name on the hosting's mail certificate; mail.hiddenblissea.com is refused
const LIVES = ['abroad' => 'Outside Uganda', 'resident' => 'Foreign resident in Uganda', 'eac' => 'East African citizen'];

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function site(): array { static $s; return $s ??= require __DIR__ . '/site.php'; }

/** The folder beside the website that visitors cannot open. It holds settings and anything waiting to be saved. */
function private_dir(): string {
    static $dir;
    if ($dir) return $dir;
    $d = dirname(__DIR__, 2) . '/private';
    if (!is_dir($d) && !@mkdir($d, 0700, true) && !is_dir($d)) throw new RuntimeException("Cannot create the folder $d");
    // Keep it closed even if the host placed it inside the public folder
    if (!is_file("$d/.htaccess") && @file_put_contents("$d/.htaccess", (string)file_get_contents(__DIR__ . '/.htaccess')) === false) throw new RuntimeException("Cannot write in the folder $d");
    return $dir = $d;
}

/* ---------- settings, kept in private/config.php ---------- */
function config(?array $new = null): array {
    static $c;
    $file = private_dir() . '/config.php';
    if ($new !== null) {
        $tmp = $file . '.' . bin2hex(random_bytes(4));
        if (file_put_contents($tmp, "<?php\n// Written by the dashboard. Holds passwords, so never share it.\nreturn " . var_export($new, true) . ";\n") === false || !chmod($tmp, 0600) || !rename($tmp, $file)) throw new RuntimeException('Could not save the settings.');
        if (function_exists('opcache_invalidate')) @opcache_invalidate($file, true);
        return $c = $new;
    }
    return $c ??= is_file($file) ? require $file : [];
}

/* ---------- database ---------- */
function connect(array $d): PDO {
    if (!in_array('pgsql', PDO::getAvailableDrivers(), true)) throw new RuntimeException('PHP on this hosting cannot talk to PostgreSQL yet. Turn on the pdo_pgsql extension.');
    foreach (['host', 'name'] as $k) if (preg_match('/[\s;=\'"\\\\]/', $d[$k])) throw new RuntimeException('The database host or name contains a character that is not allowed.');
    $local = in_array($d['host'], ['localhost', '127.0.0.1', '::1'], true);
    return new PDO("pgsql:host={$d['host']};port=" . (int)$d['port'] . ";dbname={$d['name']};connect_timeout=8;sslmode=" . ($local ? 'prefer' : 'require'), $d['user'], $d['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => !$local]);
}
function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    if (empty(config()['db'])) throw new RuntimeException('The database is not set up yet.');
    return $pdo = connect(config()['db']);
}
function create_tables(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS hb_requests (
        id bigserial PRIMARY KEY, uid text NOT NULL UNIQUE, kind text NOT NULL CHECK (kind IN ('booking','enquiry')), ref text UNIQUE,
        status text NOT NULL DEFAULT 'new', created_at timestamptz NOT NULL DEFAULT now(), name text NOT NULL, email text NOT NULL, phone text NOT NULL DEFAULT '',
        message text NOT NULL DEFAULT '', details json NOT NULL DEFAULT '{}', alert text NOT NULL DEFAULT 'waiting', thanks text NOT NULL DEFAULT 'waiting');
      CREATE INDEX IF NOT EXISTS hb_requests_list ON hb_requests (status, created_at DESC);
      CREATE TABLE IF NOT EXISTS hb_events (
        id bigserial PRIMARY KEY, request_id bigint NOT NULL REFERENCES hb_requests(id) ON DELETE CASCADE, at timestamptz NOT NULL DEFAULT now(), kind text NOT NULL, body text NOT NULL);
      CREATE INDEX IF NOT EXISTS hb_events_request ON hb_events (request_id, id)");
}
function query(string $sql, array $args = []): PDOStatement { $q = db()->prepare($sql); $q->execute($args); return $q; }
function add_event(int $id, string $kind, string $body): void { query('INSERT INTO hb_events (request_id, kind, body) VALUES (?, ?, ?)', [$id, $kind, $body]); }

/* ---------- requests ---------- */
/** Letters and numbers that are hard to mix up when read over the phone. */
function new_ref(): string {
    $abc = 'ACDEFGHJKMNPQRTUVWXY34679'; $s = '';
    for ($i = 0; $i < 6; $i++) $s .= $abc[random_int(0, strlen($abc) - 1)];
    return "HB-$s";
}
function insert_request(array $r): ?int {
    $q = query('INSERT INTO hb_requests (uid, kind, ref, created_at, name, email, phone, message, details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) ON CONFLICT (uid) DO NOTHING RETURNING id',
        [$r['uid'], $r['kind'], $r['ref'], $r['at'], $r['name'], $r['email'], $r['phone'], $r['message'], json_encode((object)$r['details'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    $id = $q->fetchColumn();
    if ($id === false) return null;
    add_event((int)$id, 'log', 'Received from the website');
    return (int)$id;
}
/** Save to the database. If it cannot be reached, keep the request in a file that the dashboard picks up later. */
function store(array &$r): ?int {
    try {
        for ($try = 0; ; $try++) {
            try { return insert_request($r); }
            catch (PDOException $x) { if ($x->getCode() !== '23505' || !$r['ref'] || $try > 4) throw $x; $r['ref'] = new_ref(); }
        }
    } catch (Throwable $x) {
        if (!empty(config()['db'])) error_log('hidden bliss: database unavailable, request kept in file: ' . $x->getMessage());
        $line = json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        if (@file_put_contents(private_dir() . '/enquiries.jsonl', $line, FILE_APPEND | LOCK_EX) !== strlen($line)) throw new RuntimeException('Could not save the request.');
        return null;
    }
}
/** Move requests from the waiting file into the database. Also reads the format used by the first version of the form. */
function import_waiting(): int {
    $file = private_dir() . '/enquiries.jsonl';
    if (!is_file($file) || !filesize($file)) return 0;
    $fh = fopen($file, 'c+'); if (!$fh || !flock($fh, LOCK_EX)) return 0;
    $all = (string)stream_get_contents($fh); $n = 0;
    db()->beginTransaction();
    try {
        foreach (array_filter(explode("\n", $all)) as $line) {
            $r = json_decode($line, true);
            if (!is_array($r)) { error_log('hidden bliss: unreadable line kept in the imported file'); continue; }
            if (!isset($r['uid'])) $r = ['uid' => hash('sha256', $line), 'kind' => 'enquiry', 'ref' => null, 'at' => $r['at'], 'name' => $r['name'], 'email' => $r['email'], 'phone' => $r['phone'] ?? '', 'message' => $r['message'],
                'details' => array_filter(['Trip' => site()['trips'][$r['trip'] ?? ''] ?? '', 'When' => $r['when'] ?? '', 'Who' => $r['who'] ?? '', 'Needs' => $r['need'] ?? ''])];
            if (insert_request($r) !== null) $n++;
        }
        if (file_put_contents(private_dir() . '/enquiries-imported.jsonl', $all, FILE_APPEND | LOCK_EX) !== strlen($all)) throw new RuntimeException('Could not keep a copy of the waiting requests.');
        db()->commit(); ftruncate($fh, 0);
    } catch (Throwable $x) { db()->rollBack(); throw $x; } finally { fclose($fh); }
    return $n;
}

/* ---------- limits, so nobody can flood the forms or guess the password ---------- */
function allow(string $key, int $max, int $seconds): bool {
    $fh = @fopen(private_dir() . '/limits.json', 'c+');
    if (!$fh || !flock($fh, LOCK_EX)) throw new RuntimeException('The private folder is not writable.');
    $now = time(); $all = json_decode((string)stream_get_contents($fh), true) ?: []; $key = substr(hash('sha256', $key), 0, 24);
    foreach ($all as $k => $ends) { $all[$k] = array_values(array_filter((array)$ends, fn($t) => $t > $now)); if (!$all[$k]) unset($all[$k]); }
    $ok = count($all[$key] ?? []) < $max;
    if ($ok) $all[$key][] = $now + $seconds;
    ftruncate($fh, 0); rewind($fh); fwrite($fh, (string)json_encode($all)); fclose($fh);
    return $ok;
}
function visitor(): string { return ($_SERVER['REMOTE_ADDR'] ?? '') . date('Y-m-d'); }
/** Trim, drop control characters, shorten. */
function clean($v, int $max, bool $lines = false): string {
    if (!is_string($v)) return '';
    $v = mb_scrub($v, 'UTF-8');
    return mb_substr(trim((string)preg_replace($lines ? '/[^\P{C}\n]+/u' : '/[\p{C}\s]+/u', $lines ? '' : ' ', str_replace("\r", '', $v))), 0, $max, 'UTF-8');
}
