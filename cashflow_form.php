<!DOCTYPE html>
<html>

<head>
    <title>Cash Flow Form</title>
    <style>
        .form-container {
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
        }

        .report-container {
            border: 2px solid #000;
            padding: 20px;
            margin-top: 20px;
        }

        .report-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .report-section {
            margin-bottom: 20px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        .report-summary {
            text-align: right;
            font-weight: bold;
        }

        @media print {

          
            .print-button {
                display: none;
            }
            .container{
                display:none;
            }
            #sidebar-wrapper {
                display: none;
            }
        }
    </style>
        <?php include "head.php" ?>

</head>
<body class="text-dark">
    <?php include "header.php" ?>
  

    <div class="container">
    <h1 class="my-4">Cash Flow Form</h1>
        <div class="row">
            <!-- Cash In Form -->
            <div class="col-md-4">
                <div class="card card-d p-3">
                    <div class="card-body">
                        <h2 class="mb-3">Cash In</h2>
                        <form id="cashInForm" action="cashflow_form.php" method="post">
                            <div class="mb-3">
                                <label for="cashInName" class="form-label">Name:</label>
                                <input type="text" class="form-control" id="cashInName" name="cashInName" required>
                            </div>
                            <div class="mb-3">
                                <label for="cashInAmount" class="form-label">Amount:</label>
                                <input type="number" step="0.01" class="form-control" id="cashInAmount" name="cashInAmount" required>
                            </div>
                            <div class="mb-3">
                                <label for="cashInDate" class="form-label">Date:</label>
                                <input type="date" class="form-control" id="cashInDate" name="cashInDate" required>
                            </div>
                            <div class="mb-3">
                                <label for="cashInType" class="form-label">Type:</label>
                                <select id="cashInType" class="form-select form-control" name="cashInType" required>
                                    <option value="Operations">Operations</option>
                                    <option value="Investing">Investing</option>
                                    <option value="Financial">Financial</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button type="submit" name="addCashIn" class="btn btn-primary w-40">+ Add</button>
                                <button type="button" class="btn btn-secondary view-inventary w-40" onclick="window.location.href='view_cash_in.php'">View</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cash Out Form -->
            <div class="col-md-4">
                <div class="card card-d p-3">
                    <div class="card-body">
                        <h2 class="mb-3">Cash Out</h2>
                        <form id="cashOutForm" action="cashflow_form.php" method="post">
                            <div class="mb-3">
                                <label for="cashOutName" class="form-label">Name:</label>
                                <input type="text" class="form-control" id="cashOutName" name="cashOutName" required>
                            </div>
                            <div class="mb-3">
                                <label for="cashOutAmount" class="form-label">Amount:</label>
                                <input type="number" step="0.01" class="form-control" id="cashOutAmount" name="cashOutAmount" required>
                            </div>
                            <div class="mb-3">
                                <label for="cashOutDate" class="form-label">Date:</label>
                                <input type="date" class="form-control" id="cashOutDate" name="cashOutDate" required>
                            </div>
                            <div class="mb-3">
                                <label for="cashOutType" class="form-label">Type:</label>
                                <select id="cashOutType" class="form-select form-control" name="cashOutType" required>
                                    <option value="Operations">Operations</option>
                                    <option value="Investing">Investing</option>
                                    <option value="Financial">Financial</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button type="submit" name="addCashOut" class="btn btn-primary w-40">+ Add</button>
                                <button type="button" class="btn btn-secondary view-inventary w-40" onclick="window.location.href='view_cash_out.php'">View</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Report Generation Form -->
            <div class="col-md-4">
                <div class="card card-d p-3">
                    <div class="card-body">
                        <h2 class="mb-3">Report Generation</h2>
                        <form id="reportForm" action="cashflow_form.php" method="post">
                            <div class="mb-3">
                                <label for="reportMonth" class="form-label">Month:</label>
                                <input type="month" class="form-control" id="reportMonth" name="reportMonth" required>
                            </div>
                            <div class="mb-3">
                                <label for="cashOpening" class="form-label">Cash Opening:</label>
                                <input type="number" step="0.01" class="form-control" id="cashOpening" name="cashOpening" required>
                            </div>
                            <button type="submit" name="generateReport" class="btn btn-primary w-40" >Generate</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



</body>

</html>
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
        }
    }

    $conn->close();
    ?>