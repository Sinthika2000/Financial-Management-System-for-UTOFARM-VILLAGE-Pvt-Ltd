<?php
include('config.php');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "financial_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete inventory
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM inventory WHERE id=$id") or die($conn->error());
    header("Location: display_inventory.php");
    exit;
}

// Initialize search query
$search_type = "";
if (isset($_GET['search_type']) && $_GET['search_type'] !== "") {
    $search_type = $_GET['search_type'];
    $sql = "SELECT * FROM inventory WHERE type = '$search_type'";
} else {
    $sql = "SELECT * FROM inventory ORDER BY id DESC LIMIT 10";
}

$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php include "head.php" ?>
    <title>List Inventory</title>
</head>

<body>

    <?php include "header.php" ?>

    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-lg-12">
                <h2 class="mb-4 title-inven">List of Inventory</h2>
                <a href="inventory.php" class="btn btn-primary mb-4">+ Add Inventory</a>

                <form method="GET" action="display_inventory.php" class="mb-4">
                    <div class="input-group w-50">
                        <select class="form-control search-ty" name="search_type">
                            <option value="" disabled selected>Select type to search</option>
                            <option value="Raw materials" <?php if ($search_type == 'Raw materials') echo 'selected'; ?>>Raw materials</option>
                            <option value="Merchandise" <?php if ($search_type == 'Merchandise') echo 'selected'; ?>>Merchandise</option>
                            <option value="Transit" <?php if ($search_type == 'Transit') echo 'selected'; ?>>Transit</option>
                            <option value="WIP Goods" <?php if ($search_type == 'WIP Goods') echo 'selected'; ?>>WIP Goods</option>
                            <option value="MRO Goods" <?php if ($search_type == 'MRO Goods') echo 'selected'; ?>>MRO Goods</option>
                            <option value="Components" <?php if ($search_type == 'Components') echo 'selected'; ?>>Components</option>
                        </select>
                        <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </div>
                    </div>
                </form>

                <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Buy Date</th>
                        <th>Actions</th>
                    </tr>
                    </thead>

                    <?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["type"] . "</td>
            <td>" . $row["value"] . "</td>
            <td>" . $row["buy_date"] . "</td>
            <td class='actions'>
                <a href='inventory.php?edit=" . $row["id"] . "' class='btn btn-sm btn-primary'>
                    <i class='fas fa-edit'></i>
                </a>
                <a href='display_inventory.php?delete=" . $row["id"] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure you want to delete this record?\");'>
                    <i class='fas fa-trash-alt'></i>
                </a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No inventory found</td></tr>";
}
?>

                </table>

            </div>
        </div>
    </div>

</body>

</html>
