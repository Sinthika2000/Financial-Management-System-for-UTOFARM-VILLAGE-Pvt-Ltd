<?php
$mysqli = new mysqli('localhost', 'root', '', 'financial_management');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize POST data
    $id = isset($_POST['id']) ? $_POST['id'] : null;
    $amount = isset($_POST['amount']) ? $_POST['amount'] : null;
    $category = isset($_POST['category']) ? $_POST['category'] : null;
    $date = isset($_POST['date']) ? $_POST['date'] : null;
    $description = isset($_POST['description']) ? $_POST['description'] : null;
    $type = isset($_POST['type']) ? $_POST['type'] : null;
    $month = date('Y-m', strtotime($date));

    if ($type && $id) {
        $stmt = null;
        if ($type == 'assets') {
            $stmt = $mysqli->prepare("UPDATE assets SET amount=?, category=?, date=?, description=?, month=? WHERE id=?");
        } elseif ($type == 'capital') {
            $stmt = $mysqli->prepare("UPDATE capital SET amount=?, category=?, date=?, description=?, month=? WHERE id=?");
        } elseif ($type == 'liabilities') {
            $stmt = $mysqli->prepare("UPDATE liabilities SET amount=?, category=?, date=?, description=?, month=? WHERE id=?");
        }

        if ($stmt) {
            $stmt->bind_param('dssssi', $amount, $category, $date, $description, $month, $id);
            $stmt->execute();
            $stmt->close();

            echo "<script>alert('Transaction updated successfully.'); window.location.href='view_transactions.php?type=$type';</script>";
        } else {
            echo "Error: Could not prepare the SQL statement.";
        }
    } else {
        echo "Invalid input.";
    }
} else {
    // Fetch transaction data to populate the form
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    $type = isset($_GET['type']) ? $_GET['type'] : null;

    if ($id && $type) {
        $stmt = null;
        if ($type == 'assets') {
            $stmt = $mysqli->prepare("SELECT * FROM assets WHERE id=?");
        } elseif ($type == 'capital') {
            $stmt = $mysqli->prepare("SELECT * FROM capital WHERE id=?");
        } elseif ($type == 'liabilities') {
            $stmt = $mysqli->prepare("SELECT * FROM liabilities WHERE id=?");
        }

        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $transaction = $result->fetch_assoc();
                // Continue with displaying the form populated with $transaction data
            } else {
                echo "Transaction not found.";
            }
            $stmt->close();
        } else {
            echo "Error: Could not prepare the SQL statement.";
        }
    } else {
        echo "No form data submitted.";
    }
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>
    <?php include "head.php"?>
    <!-- Include your CSS and JavaScript links here -->
</head>

<body>
<?php include "header.php"?>



<div class="container-fluid">
    <div class="row mt-5">
    <div class="col-lg-2"></div>
        <div class="col-lg-8 d-flex justify-content-center align-items-center">
            <div class="card card-c">
            <div class="card-body">
<h2 class="card-title text-dark title-c">Edit Transaction</h2>
    <form action="edit_transaction.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($transaction['id']); ?>">
        <input type="hidden" name="type"  value="<?php echo htmlspecialchars($type); ?>">

        <label for="amount">Amount:</label><br>
        <input type="text" class="form-control" name="amount"  value="<?php echo htmlspecialchars($transaction['amount']); ?>" required><br>

        <!-- <label for="category">Category:</label><br>
        <input type="text" class="form-control" name="category" value="<?php echo htmlspecialchars($transaction['category']); ?>"
            required> -->
            <label for="category">Category:</label>
<select class="form-control" name="category" required>
    <option value="current_assets" <?php if($transaction['category'] == 'current_assets') echo 'selected'; ?>>Current Assets</option>
    <option value="non_current_assets" <?php if($transaction['category'] == 'non_current_assets') echo 'selected'; ?>>Non-Current Assets</option>
    <!-- Add more categories as needed -->
</select>

            <br>

        <label for="date">Date:</label><br>
        <input type="date" class="form-control" name="date" value="<?php echo htmlspecialchars($transaction['date']); ?>" required><br>

        <label for="description">Description:</label><br>
        <textarea name="description" class="form-control"
            required><?php echo htmlspecialchars($transaction['description']); ?></textarea><br>
            
            <div class="d-flex justify-content-between mt-3">
        <input type="submit" class="btn btn-primary" value="Update Transaction">
        <a class="btn btn-secondary view-inventary" href="view_transactions.php?type=<?php echo htmlspecialchars($type); ?>">Back to Transactions</a>
</div>
    </form>

    </div>
    <div class="col-lg-2"></div>

            </div>
        </div>
</body>

</html>