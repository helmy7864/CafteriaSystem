<?php
/**
 * Handles the login form: checks the credentials and sends each account
 * type to its own dashboard.
 */
require_once __DIR__ . '/../ConnectDB_ZC_Cafe.php';
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Index.php');
    exit;
}

$email = trim($_POST['e_mail'] ?? '');
$password = $_POST['pass'] ?? '';

$type = ($email !== '' && $password !== '') ? SignIn($email, $password) : false;

if ($type === false || !isset(HOME_BY_TYPE[$type])) {
    header('Location: ../Index.php?error=NoUser');
    exit;
}

// New session id after login prevents session fixation.
session_regenerate_id(true);
$_SESSION['Type'] = $type;
$_SESSION['Email'] = $email;

header('Location: ../' . HOME_BY_TYPE[$type]);
exit;
