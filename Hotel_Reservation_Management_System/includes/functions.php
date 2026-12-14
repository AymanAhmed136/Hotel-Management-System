<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function customer_logged_in() { return !empty($_SESSION['customer_id']); }
function admin_logged_in() { return !empty($_SESSION['admin_id']); }

function require_customer() {
    if (!customer_logged_in()) {
        header('Location: ../login.php');
        exit;
    }
}
function require_admin() {
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
function flash($message, $type = 'success') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
        unset($_SESSION['flash']);
    }
}
