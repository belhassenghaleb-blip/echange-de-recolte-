<?php

declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}


function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


function url(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(['page' => $page] + $params);
}

function redirect(string $page, array $params = []): never
{
    header('Location: ' . url($page, $params));
    exit;
}



// Renvoie $_GET[$key] seulement si c'est une chaîne (?q[]=x donne un tableau => $default)
function get_string(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? null;
    return is_string($value) ? $value : $default;
}

// Numéro de page >= 1 : uniquement des chiffres, sinon 1
function get_page(): int
{
    $p = get_string('p', '1');
    if (!ctype_digit($p) || strlen($p) > 6) {
        return 1;
    }
    return max(1, (int) $p);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function consume_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}



function csrf_token(): string
{
    if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf']) || $_SESSION['csrf'] === '') {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['csrf'] ?? null;
    $expected = $_SESSION['csrf'] ?? null;
    if (!is_string($sent) || $sent === '' || !is_string($expected) || !hash_equals($expected, $sent)) {
        http_response_code(419);
        exit('Session expirée ou requête invalide. Rechargez la page et réessayez.');
    }
}



function date_fr(string $datetime): string
{
    $t = strtotime($datetime);
    return $t ? date('d/m/Y', $t) : '';
}

function qty(float $value): string
{
    return rtrim(rtrim(number_format($value, 2, ',', ' '), '0'), ',');
}

function category_icon(string $category): string
{
    return ['graines' => '🌱', 'fruits' => '🍊', 'légumes' => '🥕', 'herbes' => '🌿'][$category] ?? '🌾';
}

function status_badge(string $status): string
{
    $class = match ($status) {
        'active', 'acceptée'    => 'ok',
        'échangée'              => 'info',
        'signalée', 'refusée'   => 'danger',
        default                 => 'wait',
    };
    return '<span class="badge badge-' . $class . '">' . e($status) . '</span>';
}

function photo_url(string $photo): string
{
    return 'uploads/annonces/' . rawurlencode($photo);
}
