<?php
require_once __DIR__ . '/../ConnectDB_ZC_Cafe.php';
require_once __DIR__ . '/auth.php';
require_login();
$Type = 5;

$pass = $_GET['pass'] ?? '';
$result = CheckConfCode($pass);
if ($result)
{
    while($row = mysqli_fetch_assoc($result)){
        $Type = $row['Type'];
    }
   
}
else{
    echo "Error";
}



// Only a manager (types 1-3) can confirm handing over the money
if ($Type == 1 || $Type == 2 || $Type == 3) {
    header('Location: ../Seller/DeliveringMoney.php');
} else {
    header('Location: ../Seller/Finish.php?error=NoUser');
}
exit;