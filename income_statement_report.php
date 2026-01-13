<?php
include('config.php');

// Handle form submission for adding purchase
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_purchase'])) {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("INSERT INTO purchases (name, date, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $name, $date, $amount);
    if ($stmt->execute()) {
        echo "<p style='color: green; text-align: center;'>Purchase added successfully.</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
    }
    $stmt->close();
}

// Fetch the last 10 transactions for viewing
$purchases_result = $conn->query("SELECT * FROM purchases ORDER BY id DESC LIMIT 10");

// Calculate income, cost of sales, and profit for the current month
$month = date('Y-m');
$month_start = $month . '-01';
$month_end = date("Y-m-t", strtotime($month_start));

// Calculate Revenue (Total Income)
$income_result = $conn->query("SELECT SUM(amount) AS total_income FROM incomes WHERE date BETWEEN '$month_start' AND '$month_end'");
$income_row = $income_result->fetch_assoc();
$revenue = $income_row['total_income'] ?? 0;

// Calculate Total Purchases
$purchase_result = $conn->query("SELECT SUM(amount) AS total_purchase FROM purchases WHERE date BETWEEN '$month_start' AND '$month_end'");
$purchase_row = $purchase_result->fetch_assoc();
$total_purchase = $purchase_row['total_purchase'] ?? 0;

// Dummy opening and closing stock values for demonstration (you should replace these with your actual values or inputs)
$opening_stock = 1000;
$closing_stock = 500;

// Calculate Cost of Sales
$cost_of_sales = ($opening_stock + $total_purchase) - $closing_stock;

// Calculate Profit
$profit = $revenue - $cost_of_sales;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "head.php"; ?>
    <title>Income Statement Report</title>

</head>
<body class="text-dark">
    <?php include "header.php"; ?>

    <div class="container">
    <h1 class="">Income Statement</h1>

        <div class="row mt-4">
        <div class="col-lg-1"></div>

            <div class="col-lg-5 d-flex justify-content-center align-items-center">
                <div class="card card-e mb-4">
                    <div class="card-body">
                        <h3 class="card-title title-c text-dark">
                            
                            Purchase</h3>
                <form method="post" action="income_statement_report.php">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="date">Date:</label>
                        <input type="date" id="date" name="date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount:</label>
                        <input type="number" step="0.01" id="amount" name="amount" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <button type="submit" name="add_purchase" class="btn btn-primary w-40">Add</button>
                        <button type="button" onclick="window.location.href='view_purchases.php'" class="btn btn-secondary view-inventary w-40">View</button>
                    </div>
                </form>
                    </div>
                    </div>
            </div>
                    
           
            <div class="col-lg-5 d-flex justify-content-center align-items-center">
                <div class="card card-e mb-4">
                    <div class="card-body">
                        <h3 class="card-title title-c text-dark">Genarate a Report</h3>
                <form method="post" action="generate_report.php">
                    <div class="form-group">
                        <label for="opening_stock">Opening Stock:</label>
                        <input type="number" step="0.01" id="opening_stock" name="opening_stock" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="month">Month:</label>
                        <input type="month" id="month" name="month" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="closing_stock">Closing Stock:</label>
                        <input type="number" step="0.01" id="closing_stock" name="closing_stock" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <button type="submit" name="generate_income_statement" class="btn btn-primary w-40">Generate</button>
                    </div>
                </form>
</div>
</div>
</div>
<div class="col-lg-1"></div>

            </div>
                
      




            </div>        
        
  
</body>
</html>