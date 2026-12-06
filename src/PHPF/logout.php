<?php
/** Ends the staff session and returns to the login page. */
require_once __DIR__ . '/auth.php';

$_SESSION = [];
session_destroy();
header('Location: ../Index.php');
exit;
