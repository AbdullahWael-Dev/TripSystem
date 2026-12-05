<?php
require_once __DIR__ . '/functions.php';
session_start();

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function dashboard_path()
{
    return $_SESSION['role'] . '/dashboard.php';
}

function require_role($role)
{
    if (!is_logged_in()) redirect('../login.php');
    if ($_SESSION['role'] !== $role) die('Access denied.');
}

function csrf_token()
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function check_csrf()
{
    if (csrf_token() !== post('csrf_token')) die('Invalid request.');
}