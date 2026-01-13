<?php
include ('config.php');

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

// Initialize variables for form fields
$type = $value = $buy_date = "";
$edit_mode = false;

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM inventory WHERE id=$id") or die($conn->error());
    if ($result->num_rows > 0) {
        $row = $result->fetch_array();
        $type = $row['type'];
        $value = $row['value'];
        $buy_date = $row['buy_date'];
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $value = $_POST['value'];
    $buy_date = $_POST['buy_date'];

    if (isset($_POST['id'])) {
        // Update existing inventory
        $id = $_POST['id'];
        $sql = "UPDATE inventory SET type='$type', value='$value', buy_date='$buy_date' WHERE id=$id";
    } else {
        // Insert new inventory
        $sql = "INSERT INTO inventory (type, value, buy_date) VALUES ('$type', '$value', '$buy_date')";
    }

    if ($conn->query($sql) === TRUE) {
        $message = $edit_mode ? "Inventory updated successfully" : "New inventory added successfully";
        echo "<p style='color: green; text-align: center;'>$message</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
    }
    header("Location: display_inventory.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php include "head.php" ?>
    <title><?php echo $edit_mode ? 'Edit' : 'Add'; ?> Inventory</title>
</head>

<body>

    <?php include "header.php" ?>

    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 d-flex justify-content-center align-items-center">
                <div class="card card-c">
                    <div class="card-body">
                        <h2 class="card-title text-dark title-c"><?php echo $edit_mode ? 'Edit' : 'Add'; ?> Inventory</h2>
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <?php if ($edit_mode): ?>
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <?php endif; ?>
                            <label for="type">Type:</label>
                            <select class="form-control" id="type" name="type" required>
                                <option value="" disabled selected>Select type</option>
                                <option value="Raw materials" <?php if ($type == 'Raw materials') echo 'selected'; ?>>Raw materials</option>
                                <option value="Merchandise" <?php if ($type == 'Merchandise') echo 'selected'; ?>>Merchandise</option>
                                <option value="Transit" <?php if ($type == 'Transit') echo 'selected'; ?>>Transit</option>
                                <option value="WIP Goods" <?php if ($type == 'WIP Goods') echo 'selected'; ?>>WIP Goods</option>
                                <option value="MRO Goods" <?php if ($type == 'MRO Goods') echo 'selected'; ?>>MRO Goods</option>
                                <option value="Components" <?php if ($type == 'Components') echo 'selected'; ?>>Components</option>
                            </select>
                        
                            <label for="value">Value:</label>
                            <input class="form-control" type="number" id="value" name="value" step="0.01" value="<?php echo $value; ?>" required>
                        
                            <label for="buy_date">Date of purchase:</label>
                            <input class="form-control" type="date" id="buy_date" name="buy_date" value="<?php echo $buy_date; ?>" required>
                        
                            <div class="d-flex justify-content-between mt-3">
                                <input class="btn btn-primary" type="submit" value="<?php echo $edit_mode ? 'Update' : '+ Add'; ?> Inventory">
                                <a href="display_inventory.php" class="btn btn-secondary view-inventary">View Inventory</a>
                            </div>
                        </form>
                        

                    </div>
                </div>
            </div>
            <div class="col-lg-2"></div>

        </div>
    </div>

</body>

</html>
