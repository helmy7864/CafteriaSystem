<?php
/**
 * Adds a new product and records the stock received for it as an
 * inventory process.
 */
require_once __DIR__ . '/../ConnectDB_ZC_Cafe.php';
require_once __DIR__ . '/auth.php';
require_login();


$barcode = $_GET['barcode'] ?? '';
$Ar = $_GET['Ar'] ?? '';
$En = $_GET['En'] ?? '';
$amount = (int) ($_GET['amount'] ?? 0);
$paid = (float) ($_GET['paid'] ?? 0);      // total paid to the supplier
$price = (float) ($_GET['customer'] ?? 0); // selling price for customers
$exp = $_GET['exp'] ?? date('Y-m-d');
$note = $_GET['note'] ?? '';
$ProductNumber = 0;
$InventoryNumber = -1;

$result14 = AddProduct($barcode , $En, $Ar);

$result15 = ProductNumber($barcode);
if($result15)
{
    while($row = mysqli_fetch_assoc($result15))
    {
        $ProductNumber =  $row['Productnumber'];
    }
}

$result16 = AddProductInfo($price, $exp, $ProductNumber);

$result11 = increase_quantity($amount , $ProductNumber);
$result9 = NewInventoryProcess($note);
$result10 = knowInventory();
if($result10)
{
    while($row = mysqli_fetch_assoc($result10))
    {
        $InventoryNumber =  $row['inventoryNumber'];
    }
}
$result12 = EnterProducts($InventoryNumber , $ProductNumber, $amount,$paid);
$result13 = EndInventory($InventoryNumber, $paid);

// Back to the inventory page when done
header('Location: ../Inventory/NewInventory.php');
exit;
