<?php
session_start(['use_strict_mode' => 1, 'cookie_httponly' => 1, 'cookie_samesite' => 'Lax']);
function input(array $data, string $key): string {
    return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : '';
}
function id(array $data, string $key = 'id'): int {
    return filter_var(input($data, $key), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
}
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $location): never {
    header('Location: ' . $location, true, 303);
    exit;
}
function require_login(): void {
    if (!isset($_SESSION['user_id'])) redirect('login.php');
}
function token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function check_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Use the form to submit this action.');
    }
    if (!hash_equals(token(), input($_POST, 'csrf'))) {
        http_response_code(403);
        exit('The form expired. Reload the page and try again.');
    }
}
function csrf_field(): void {
    echo '<input type="hidden" name="csrf" value="' . e(token()) . '">';
}

