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

$category = "";
$date = "";
$description = "";
$amount = "";
$expenseId = 0;

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['edit'])) {
    $expenseId = $_GET['edit'];
    $sql = "SELECT * FROM expenses WHERE id='$expenseId'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $category = $row['category'];
        $date = $row['date'];
        $description = $row['description'];
        $amount = $row['amount'];
    }
}

// Handle form submission for adding or updating expenses
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST['category'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $expenseId = $_POST['expense_id'];

    if ($expenseId == 0) {
        $sql = "INSERT INTO expenses (category, date, description, amount) VALUES ('$category', '$date', '$description', '$amount')";
    } else {
        $sql = "UPDATE expenses SET category='$category', date='$date', description='$description', amount='$amount' WHERE id='$expenseId'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Expense " . ($expenseId == 0 ? "added" : "updated") . " successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $category = "";
    $date = "";
    $description = "";
    $amount = "";
    $expenseId = 0;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "head.php" ?>
    <title><?php echo $expenseId == 0 ? "Add" : "Update"; ?> Expense</title>
</head>
<body>
    <?php include "header.php" ?>
    <div class="container-fluid">
        <div class="row mt-5">
        <div class="col-lg-2"></div>
            <div class="col-lg-8 d-flex justify-content-center align-items-center">
                <div class="card card-c">
                <div class="card-body">
    <h2 class="card-title text-dark title-c"><?php echo $expenseId == 0 ? "Add" : "Update"; ?> Expense</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="expense_id" value="<?php echo $expenseId; ?>">
        
        <label for="category">Category:</label><br>
        <select class="form-control" id="category" name="category" required>
            <option value="Distribution" <?php if($category == 'Distribution') echo 'selected'; ?>>Distribution</option>
            <option value="Administration" <?php if($category == 'Administration') echo 'selected'; ?>>Administration</option>
            <option value="Finance" <?php if($category == 'Finance') echo 'selected'; ?>>Finance</option>
            <option value="Others" <?php if($category == 'Others') echo 'selected'; ?>>Others</option>
        </select>

        <label for="date">Date:</label><br>
        <input class="form-control" type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>" required>

        <label for="description">Description:</label><br>
        <textarea class="form-control" id="description" name="description"><?php echo htmlspecialchars($description); ?></textarea>

        <label for="amount">Amount:</label><br>
        <input class="form-control" type="number" id="amount" name="amount" step="0.01" value="<?php echo htmlspecialchars($amount); ?>" required>
        
        <div class="d-flex justify-content-between mt-3">
            <input class="btn btn-primary" type="submit" value="<?php echo $expenseId == 0 ? "+ Add Expense" : "Update Expense"; ?>">
            <a href="display_expenses.php" class="btn btn-secondary view-inventary">View Expenses</a>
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
