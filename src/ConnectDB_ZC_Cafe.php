<?php
/**
 * Database access layer for the ZC Cafeteria system.
 *
 * Every query goes through call_procedure() / run_query(), which use
 * prepared statements so user input is never concatenated into SQL.
 * Connection settings live in config.php (copy config.example.php).
 */

$configFile = __DIR__ . '/config.php';
if (!file_exists($configFile)) {
    $configFile = __DIR__ . '/config.example.php';
}
$config = require $configFile;

// Throw exceptions on SQL errors instead of failing silently.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($config['host'], $config['user'], $config['password'], $config['database']);
    $conn->set_charset('utf8mb4'); // Arabic product names need utf8mb4
} catch (mysqli_sql_exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('The service is temporarily unavailable.');
}

/**
 * Run a stored procedure with bound parameters.
 *
 * @param string $procedure Procedure name (trusted, never user input).
 * @param string $types     mysqli bind types, e.g. "is" = int, string.
 * @param array  $params    Values for the procedure's IN parameters.
 * @return mysqli_result|bool Result set for SELECT procedures, true for writes, false on error.
 */
function call_procedure(string $procedure, string $types = '', array $params = [])
{
    $placeholders = implode(',', array_fill(0, count($params), '?'));
    return run_query("CALL {$procedure}({$placeholders})", $types, $params);
}

/**
 * Prepare, bind and execute one SQL statement.
 *
 * @return mysqli_result|bool
 */
function run_query(string $sql, string $types = '', array $params = [])
{
    global $conn;
    try {
        clearStoredResults();
        $stmt = $conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result === false ? true : $result;
    } catch (mysqli_sql_exception $e) {
        error_log("Query failed ({$sql}): " . $e->getMessage());
        return false;
    }
}

/** Free pending result sets left by CALL so the next query can run. */
function clearStoredResults(): void
{
    global $conn;
    while ($conn->more_results() && $conn->next_result()) {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    }
}

// ---------------------------------------------------------------------------
// Accounts
// ---------------------------------------------------------------------------

/**
 * Check a user's credentials.
 *
 * Passwords are stored as password_hash() hashes. A legacy plain-text
 * password is still accepted once and immediately re-hashed, so an old
 * database upgrades itself on each user's next login.
 *
 * @return int|false The account type (1-4) on success, false otherwise.
 */
function SignIn(string $email, string $password)
{
    $result = run_query('SELECT Type, Password FROM account WHERE Username = ?', 's', [$email]);
    if (!$result || !($row = $result->fetch_assoc())) {
        return false;
    }

    $stored = $row['Password'];
    $isHash = !empty(password_get_info($stored)['algo']);

    if ($isHash) {
        if (!password_verify($password, $stored)) {
            return false;
        }
    } elseif (!hash_equals($stored, $password)) {
        return false;
    }

    if (!$isHash || password_needs_rehash($stored, PASSWORD_DEFAULT)) {
        run_query('UPDATE account SET Password = ? WHERE Username = ?', 'ss', [password_hash($password, PASSWORD_DEFAULT), $email]);
    }

    return (int) $row['Type'];
}

/** Check a manager confirmation code; returns a result set with the account Type. */
function CheckConfCode(string $code)
{
    return call_procedure('CheckConfCode', 's', [$code]);
}

// ---------------------------------------------------------------------------
// Products
// ---------------------------------------------------------------------------

/** All products with their Arabic names, prices and stock. */
function ProductArabiaInfo()
{
    return call_procedure('ProductArabiaInfo');
}

/** Product info for one barcode. */
function ProductBarCodeInfo(string $barcode)
{
    return call_procedure('ProductBarCodeInfo', 's', [$barcode]);
}

/** Add a product's fixed info (barcode and names). */
function AddProduct(string $barcode, string $englishName, string $arabicName)
{
    return call_procedure('AddProduct', 'sss', [$barcode, $englishName, $arabicName]);
}

/** Look up a product number from its barcode. */
function ProductNumber(string $barcode)
{
    return call_procedure('ProductNumber', 's', [$barcode]);
}

/** Add a product's changing info (price and expiry date). */
function AddProductInfo(float $sellingPrice, string $expirationDate, int $productNumber)
{
    return call_procedure('AddProductInfo', 'dsi', [$sellingPrice, $expirationDate, $productNumber]);
}

/** Change a product's selling price. */
function EditProductPrice(int $productNumber, float $price)
{
    return call_procedure('EditProductPrice', 'id', [$productNumber, $price]);
}

/** Record a returned product (call increase_quantity() afterwards to restock it). */
function ReturnProduct(int $productNumber, int $quantity, float $sellingPrice)
{
    return call_procedure('ReturnProduct', 'iid', [$productNumber, $quantity, $sellingPrice]);
}

/** Remove sold items from stock. */
function decrease_quantity(int $quantity, int $productNumber)
{
    return call_procedure('decrease_quantity', 'ii', [$quantity, $productNumber]);
}

/** Add received items to stock. */
function increase_quantity(int $quantity, int $productNumber)
{
    return call_procedure('increase_quantity', 'ii', [$quantity, $productNumber]);
}

// ---------------------------------------------------------------------------
// Orders (selling)
// ---------------------------------------------------------------------------

/** Open a new order. */
function createOrder()
{
    return call_procedure('CreateOrder');
}

/** Number of the most recent order. */
function KnowOrder()
{
    return call_procedure('KnowOrder');
}

/** Add one product line to an order. */
function SellProducts(int $orderNumber, int $productNumber, int $quantity, float $sellingPrice)
{
    return call_procedure('SellProducts', 'iiid', [$orderNumber, $productNumber, $quantity, $sellingPrice]);
}

/** Close an order with its total cash. */
function EndOrder(float $cash, int $orderNumber)
{
    return call_procedure('EndOrder', 'di', [$cash, $orderNumber]);
}

// ---------------------------------------------------------------------------
// Inventory (receiving stock)
// ---------------------------------------------------------------------------

/** Open a new inventory (stock-receiving) process. */
function NewInventoryProcess(string $note)
{
    return call_procedure('NewInventoryProcess', 's', [$note]);
}

/** Number of the most recent inventory process. */
function knowInventory()
{
    return call_procedure('knowInventory');
}

/** Add one product line to an inventory process. */
function EnterProducts(int $inventoryNumber, int $productNumber, int $quantity, float $price)
{
    return call_procedure('EnterProducts', 'iiid', [$inventoryNumber, $productNumber, $quantity, $price]);
}

/** Close an inventory process with its total cost. */
function EndInventory(int $inventoryNumber, float $cash)
{
    return call_procedure('EndInventory', 'id', [$inventoryNumber, $cash]);
}
