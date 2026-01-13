<?php
// Connect to the database
$mysqli = new mysqli('localhost', 'root', '', 'financial_management');

$id = $_GET['id']; // Get the transaction ID from the URL
$type = $_GET['type']; // Get the transaction type from the URL

// Delete the transaction based on type
if ($type == 'assets') {
    $stmt = $mysqli->prepare("DELETE FROM assets WHERE id=?");
} elseif ($type == 'capital') {
    $stmt = $mysqli->prepare("DELETE FROM capital WHERE id=?");
} elseif ($type == 'liabilities') {
    $stmt = $mysqli->prepare("DELETE FROM liabilities WHERE id=?");
}

$stmt->bind_param('i', $id);
$stmt->execute();

// Redirect back to the view page
header("Location: view_transactions.php?type=$type");
exit;
?>