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

// Handle form submission for deleting expenses
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_expense'])) {
    $id = $_POST['expense_id'];

    $sql = "DELETE FROM expenses WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "Expense deleted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle search by ID
$searchId = isset($_GET['search_id']) ? $_GET['search_id'] : '';

// Handle search and filter
$filterCategory = isset($_GET['category']) ? $_GET['category'] : '';
$filterStartDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$filterEndDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Base SQL query
$sql = "SELECT * FROM expenses WHERE 1=1";
if ($searchId) {
    $sql .= " AND id='$searchId'";
}
if ($filterCategory) {
    $sql .= " AND category='$filterCategory'";
}
if ($filterStartDate && $filterEndDate) {
    $sql .= " AND date BETWEEN '$filterStartDate' AND '$filterEndDate'";
}

// Add ordering and limit for the last 10 records
$sql .= " ORDER BY id DESC LIMIT 10";

$result = $conn->query($sql);

// Calculate total expense
$totalExpenseSql = "SELECT SUM(amount) AS total_expense FROM expenses WHERE 1=1";
if ($filterCategory) {
    $totalExpenseSql .= " AND category='$filterCategory'";
}
if ($filterStartDate && $filterEndDate) {
    $totalExpenseSql .= " AND date BETWEEN '$filterStartDate' AND '$filterEndDate'";
}
if ($searchId) {
    $totalExpenseSql .= " AND id='$searchId'";
}

$totalExpenseResult = $conn->query($totalExpenseSql);
$totalExpense = 0;
if ($totalExpenseResult->num_rows > 0) {
    $row = $totalExpenseResult->fetch_assoc();
    $totalExpense = $row['total_expense'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "head.php" ?>
    <title>Expense Manager</title>
</head>
<body>
    <?php include "header.php" ?>
    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-lg-12">
              
                <div class="row">
                    <div class="col-lg-8 mb-4">
                    <h2 class="mb-2 title-inven">List of Expenses</h2>
                    <a href="expense.php" class="btn btn-primary mt-3 mb-3">+ Add Expense</a>

                    <div class="alert alert-success text-center mb-4 ">
                    Total Expense: <span>LKR <?php echo number_format($totalExpense, 2); ?></span>
                </div>
                    <table class="table table-striped table-bordered">
                    <thead>  <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["id"] . "</td><td>" . $row["category"] . "</td><td>" . $row["date"] . "</td><td>" . $row["description"] . "</td><td>" . $row["amount"] . "</td><td class='action-buttons'>";
        echo '<form method="get" action="expense.php" style="display:inline-block; margin-right:5px;">';
        echo '<input type="hidden" name="edit" value="' . $row["id"] . '">';
        echo '<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></button>';
        echo '</form>';
        echo '<form method="post" action="' . htmlspecialchars($_SERVER["PHP_SELF"]) . '" style="display:inline-block;">';
        echo '<input type="hidden" name="expense_id" value="' . $row["id"] . '">';
        echo '<button type="submit" name="delete_expense" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>';
        echo '</form>';
        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='6'>No expenses found</td></tr>";
}
?>
                        </table>
                    </div>
                    
                    <div class="col-lg-4 filter-area">
    <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="form">
        <div class="form-group mb-3 filter-bar">
            <label for="search_id">Search by ID</label>
            <input type="text" name="search_id" id="search_id" class="form-control" value="<?php echo htmlspecialchars($searchId); ?>">
        </div>
        <div class="form-group mb-3 filter-bar">
            <label for="category">Category</label>
            <select name="category" id="category" class="form-control">
                <option value="">All</option>
                <option value="Distribution" <?php if($filterCategory == 'Distribution') echo 'selected'; ?>>Distribution</option>
                <option value="Administration" <?php if($filterCategory == 'Administration') echo 'selected'; ?>>Administration</option>
                <option value="Finance" <?php if($filterCategory == 'Finance') echo 'selected'; ?>>Finance</option>
                <option value="Others" <?php if($filterCategory == 'Others') echo 'selected'; ?>>Others</option>
            </select>
        </div>
        <div class="form-group mb-3 filter-bar">
            <label for="start_date">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control" value="<?php echo htmlspecialchars($filterStartDate); ?>">
        </div>
        <div class="form-group mb-3 filter-bar">
            <label for="end_date">End Date</label>
            <input type="date" name="end_date" id="end_date" class="form-control" value="<?php echo htmlspecialchars($filterEndDate); ?>">
        </div>
        <button type="submit" class="btn btn-primary w-100 view-inventary">Filter</button>
    </form>
</div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
