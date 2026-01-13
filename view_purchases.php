<?php
include('config.php');

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM purchases WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green; text-align: center;'>Purchase deleted successfully.</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error deleting record: " . $conn->error . "</p>";
    }
}

// Fetch the last 10 transactions
$purchases_result = $conn->query("SELECT * FROM purchases ORDER BY id DESC LIMIT 10");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "head.php"; ?>
    <title>View Purchases</title>
</head>
<body>
    <?php include "header.php"; ?>

    <div class="container-fluid mt-5">
        <h2 class="mb-4 text-dark">Purchase List</h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($purchases_result->num_rows > 0) {
                    while ($row = $purchases_result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['date']}</td>
                                <td>{$row['amount']}</td>
                                <td>
                                    <a href='edit_purchase.php?id={$row['id']}' class='btn btn-sm btn-primary'>                                                <i class='fas fa-edit'></i>
</a>
                                    <a href='view_purchases.php?delete={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\"> <i class='fas fa-trash-alt'></i></a>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="income_statement_report.php" class="btn view-inventary text-light mt-4">Back to Form</a>

    </div>
</body>
</html>
