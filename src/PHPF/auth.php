<?php
/**
 * Session helpers shared by every staff page.
 *
 * Account types: 1 = Mrs Sara, 2 = Mrs Marwa, 3 = inventory (Mr Sherief), 4 = seller.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

/** Home page for each account type, relative to src/. */
const HOME_BY_TYPE = [
    1 => 'MrsSara/Dashboard.php',
    2 => 'MrsMarwa/Dashboard.php',
    3 => 'Inventory/NewInventory.php',
    4 => 'Seller/Selling.php',
];

/** Send visitors who are not logged in back to the login page. */
function require_login(): void
{
    if (empty($_SESSION['Type'])) {
        header('Location: ../Index.php?error=login');
        exit;
    }
}

/** Escape a value for safe output inside HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
