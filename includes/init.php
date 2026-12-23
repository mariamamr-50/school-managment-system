<?php
/**
 * Loaded first by every page: session, helpers, database, CSRF, flash messages.
 */
if (session_status() === PHP_SESSION_NONE) {
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    }
    session_start();
}

const BASE = '/school_managment';

require_once __DIR__ . '/../Connect.php';
require_once __DIR__ . '/ui.php';
require_once __DIR__ . '/crud.php';

/** Escape for HTML output (SEC-4). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['id']);
}

/** One shared connection; shows a friendly page when the database is down. */
function db(): Connect
{
    static $db = null;
    if ($db === null) {
        $db = new Connect();
        if (!$db->isConnected()) {
            http_response_code(503);
            echo '<!DOCTYPE html><meta charset="utf-8"><title>Service unavailable</title>'
                . '<body style="font-family:system-ui;text-align:center;padding:15vh 1rem;color:#334155">'
                . '<h1>Database unavailable</h1><p>The system cannot reach the database right now. '
                . 'Please start MySQL and try again.</p></body>';
            exit;
        }
    }
    return $db;
}

/** Every management page needs a signed-in user (SEC-3, BR-1). */
function require_login(): void
{
    if (!is_logged_in()) {
        flash('warning', 'Please sign in to continue.');
        redirect('users/login.php');
    }
}

// ---- flash messages -------------------------------------------------------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_render(): string
{
    $html = '';
    foreach ($_SESSION['flash'] ?? [] as $f) {
        $html .= '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
            . e($f['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

// ---- CSRF -----------------------------------------------------------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/** Stops any POST that does not carry this session's token. */
function csrf_verify(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && !hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['_csrf'] ?? ''))) {
        http_response_code(403);
        exit('Your session expired or the request was invalid. Go back, reload the page and try again.');
    }
}

// ---- validation (SRS 5.4 Correctness, TBD-6) ---------------------------------
function validate(array $input, array $rules, array $ctx = []): array
{
    $clean = [];
    $errors = [];
    foreach ($rules as $name => $r) {
        $label = $r['label'] ?? ucfirst(str_replace('_', ' ', $name));
        $type = $r['type'] ?? 'text';
        $v = (string) ($input[$name] ?? '');
        if ($type !== 'password') {
            $v = trim($v);
        }
        if ($v === '') {
            if ($r['required'] ?? true) {
                $errors[$name] = "$label is required.";
            } else {
                $clean[$name] = '';
            }
            continue;
        }
        if (mb_strlen($v) > ($r['max'] ?? 250)) {
            $errors[$name] = "$label is too long.";
        } elseif ($type === 'email' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $errors[$name] = 'Enter a valid email address.';
        } elseif ($type === 'number' && filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $r['min'] ?? 0, 'max_range' => $r['max_value'] ?? 100000]]) === false) {
            $errors[$name] = "$label must be a whole number between " . ($r['min'] ?? 0) . ' and ' . ($r['max_value'] ?? 100000) . '.';
        } elseif ($type === 'date' && (!($d = DateTime::createFromFormat('Y-m-d', $v)) || $d->format('Y-m-d') !== $v)) {
            $errors[$name] = 'Enter a valid date.';
        } elseif ($type === 'select' && !array_key_exists($v, $r['options'] ?? [])) {
            $errors[$name] = "Choose a valid $label.";
        } elseif ($type === 'password' && strlen($v) < 6) {
            $errors[$name] = 'Password must be at least 6 characters.';
        } elseif (!empty($r['unique']) && db()->exists($ctx['table'], $name, $v, (int) ($ctx['id'] ?? 0))) {
            $errors[$name] = "This $label is already taken.";
        }
        $clean[$name] = $v;
    }
    return [$clean, $errors];
}
