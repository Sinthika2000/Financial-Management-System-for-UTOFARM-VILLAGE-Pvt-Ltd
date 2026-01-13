<?php
include('config.php');

// Handle Income Statement form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generate_income_statement'])) {
    $opening_stock = $_POST['opening_stock'];
    $month = $_POST['month'];
    $closing_stock = $_POST['closing_stock'];

    // Fetch purchase transactions for the selected month
    $month_start = $month . '-01';
    $month_end = date("Y-m-t", strtotime($month_start));

    $statement_result = $conn->query("SELECT * FROM purchases WHERE date BETWEEN '$month_start' AND '$month_end'");

    // Calculate total purchases
    $total_purchase = 0;
    while ($row = $statement_result->fetch_assoc()) {
        $total_purchase += $row['amount'];
    }

    // Fetch total income (Revenue) for the selected month (assumed from another table, here using purchases as a placeholder)
    // Replace this query with actual revenue calculation logic
    $revenue_result = $conn->query("SELECT SUM(amount) AS total_income FROM incomes WHERE date BETWEEN '$month_start' AND '$month_end'");
    $revenue_row = $revenue_result->fetch_assoc();
    $revenue = $revenue_row['total_income'] ?? 0;

    // Calculate Cost of Sales and Profit
    $cost_of_sales = ($opening_stock + $total_purchase) - $closing_stock;
    $profit = $revenue - $cost_of_sales;

    // Display the report
    echo "<div id='income_statement' style='color: black;'>";
    echo "<h3 style='text-align: center; color: black;'>Income Statement for " . date("F Y", strtotime($month_start)) . "</h3>";
    echo "<p style='text-align: center; color: black;'>Opening Stock: LKR " . number_format($opening_stock, 2) . "</p>";
    echo "<p style='text-align: center; color: black;'>Closing Stock: LKR " . number_format($closing_stock, 2) . "</p>";
    echo "<p style='text-align: center; color: black;'>Total Purchase: LKR " . number_format($total_purchase, 2) . "</p>";
    echo "<p style='text-align: center; color: black;'>Revenue: LKR " . number_format($revenue, 2) . "</p>";
    echo "<p style='text-align: center; color: black;'>Cost of Sales: LKR " . number_format($cost_of_sales, 2) . "</p>";
    echo "<p style='text-align: center; color: black;'>Profit: LKR " . number_format($profit, 2) . "</p>";
    echo "<table border='1' style='width: 80%; margin: 20px auto; color: black;'>
            <tr>
                <th>Name</th>
                <th>Date</th>
                <th>Amount</th>
            </tr>";

    $statement_result->data_seek(0); // Reset result pointer for the list
    while ($row = $statement_result->fetch_assoc()) {
        echo "<tr><td>{$row['name']}</td><td>{$row['date']}</td><td>{$row['amount']}</td></tr>";
    }
    echo "</table>";
    echo "</div>";

    // Print button
    echo '<div style="text-align: center; margin-top: 20px;"><button onclick="printIncomeStatement()" class="btn btn-primary">Print</button></div>';
}
$conn->close();
?>


  

    <script>
        function printIncomeStatement() {
            var printContents = document.getElementById('income_statement').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balance Sheet Report</title>
    <link rel="stylesheet" href="css/report_style.css" />


</head>

<body>
    </body>
    </html>
