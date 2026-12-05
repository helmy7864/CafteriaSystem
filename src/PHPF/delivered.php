<?php

require_once __DIR__ . '/../ConnectDB_ZC_Cafe.php';
require_once __DIR__ . '/auth.php';
require_login();

$delivered = $_GET['delivered'] ?? '';

// TODO: record that the money was delivered (procedure not written yet)

// here the procedure of delivering the money