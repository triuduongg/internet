<?php
$user_id = $_SESSION['user_id'];
$sql = $con->query("SELECT * FROM wallet WHERE customer_id = $user_id");
if ($sql && $row1 = $sql->fetch_assoc()) {
    $wallet_id = $row1['id'];
    $sql2 = $con->query("SELECT * FROM wallet_details WHERE wallet_id = $wallet_id");
    if ($sql2 && $row2 = $sql2->fetch_assoc()) {
        $balance = $row2['balance'];
    } else {
        $balance = 0; // Default balance if no wallet details
    }
} else {
    $balance = 0; // Default balance if no wallet
}
?>
