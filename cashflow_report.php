<?php
    // Database connection
    $conn = new mysqli("localhost", "root", "", "financial_management");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['addCashIn'])) {
            $name = $_POST['cashInName'];
            $amount = $_POST['cashInAmount'];
            $date = $_POST['cashInDate'];
            $type = $_POST['cashInType'];
            $sql = "INSERT INTO cash_in (name, amount, date, type) VALUES ('$name', '$amount', '$date', '$type')";
            if ($conn->query($sql) === TRUE) {
                // Clear fields
                echo "<script>document.getElementById('cashInForm').reset();</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }

        if (isset($_POST['addCashOut'])) {
            $name = $_POST['cashOutName'];
            $amount = $_POST['cashOutAmount'];
            $date = $_POST['cashOutDate'];
            $type = $_POST['cashOutType'];
            $sql = "INSERT INTO cash_out (name, amount, date, type) VALUES ('$name', '$amount', '$date', '$type')";
            if ($conn->query($sql) === TRUE) {
                // Clear fields
                echo "<script>document.getElementById('cashOutForm').reset();</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }

        if (isset($_POST['generateReport'])) {
            $reportMonth = $_POST['reportMonth'];
            $cashOpening = $_POST['cashOpening'];

            $startDate = date("Y-m-01", strtotime($reportMonth));
            $endDate = date("Y-m-t", strtotime($reportMonth));

            $cashInQuery = "SELECT * FROM cash_in WHERE date BETWEEN '$startDate' AND '$endDate'";
            $cashOutQuery = "SELECT * FROM cash_out WHERE date BETWEEN '$startDate' AND '$endDate'";

            $cashInResult = $conn->query($cashInQuery);
            $cashOutResult = $conn->query($cashOutQuery);

            $cashInTotal = 0;
            $cashOutTotal = 0;

            $cashInTransactions = [];
            $cashOutTransactions = [];

            if ($cashInResult->num_rows > 0) {
                while ($row = $cashInResult->fetch_assoc()) {
                    $cashInTransactions[] = $row;
                    $cashInTotal += $row['amount'];
                }
            }

            if ($cashOutResult->num_rows > 0) {
                while ($row = $cashOutResult->fetch_assoc()) {
                    $cashOutTransactions[] = $row;
                    $cashOutTotal += $row['amount'];
                }
            }

            $netCashFlow = $cashInTotal - $cashOutTotal;
            $closingCash = $cashOpening + $netCashFlow;

            echo "<div class='report-container' id='reportContainer'>";
            echo "<div class='report-header'>";
            echo "<h3>Cash Flow Statement</h3>";
            echo "<p>Month: " . date("F Y", strtotime($reportMonth)) . "</p>";
            echo "</div>";

            echo "<div class='report-section'>";
            echo "<h4>Cash In</h4>";
            echo "<table class='report-table'>";
            echo "<tr><th>Name</th><th>Amount</th><th>Date</th><th>Type</th></tr>";
            foreach ($cashInTransactions as $transaction) {
                echo "<tr>";
                echo "<td>" . $transaction['name'] . "</td>";
                echo "<td>" . $transaction['amount'] . "</td>";
                echo "<td>" . $transaction['date'] . "</td>";
                echo "<td>" . $transaction['type'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "</div>";

            echo "<div class='report-section'>";
            echo "<h4>Cash Out</h4>";
            echo "<table class='report-table'>";
            echo "<tr><th>Name</th><th>Amount</th><th>Date</th><th>Type</th></tr>";
            foreach ($cashOutTransactions as $transaction) {
                echo "<tr>";
                echo "<td>" . $transaction['name'] . "</td>";
                echo "<td>" . $transaction['amount'] . "</td>";
                echo "<td>" . $transaction['date'] . "</td>";
                echo "<td>" . $transaction['type'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "</div>";

            echo "<div class='report-summary'>";
            echo "<p>Total Cash In: " . number_format($cashInTotal, 2) . "</p>";
            echo "<p>Total Cash Out: " . number_format($cashOutTotal, 2) . "</p>";
            echo "<p>Net Cash Flow: " . number_format($netCashFlow, 2) . "</p>";
            echo "<p>Opening Cash: " . number_format($cashOpening, 2) . "</p>";
            echo "<p>Closing Cash: " . number_format($closingCash, 2) . "</p>";
            echo "</div>";

            echo "</div>";
            echo "<button class='print-button' onclick='window.print()'>Print</button>";
"
        }
    }

    $conn->close();
    ?>
    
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