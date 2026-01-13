<?php
$month = $_POST['month'];
$mysqli = new mysqli('localhost', 'root', '', 'financial_management');

// Fetch transactions for the selected month
$assets = $mysqli->query("SELECT * FROM assets WHERE month='$month'");
$capital = $mysqli->query("SELECT * FROM capital WHERE month='$month'");
$liabilities = $mysqli->query("SELECT * FROM liabilities WHERE month='$month'");

$total_assets = 0;
$total_capital = 0;
$total_liabilities = 0;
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

    <h3>Balance Sheet for <?php echo $month; ?></h3>

    <h4>Assets</h4>
    <table>
        <tr>
            <th>Amount</th>
            <th>Category</th>
            <th>Date</th>
            <th>Description</th>
        </tr>
        <?php while ($row = $assets->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['description']; ?></td>
            </tr>
            <?php $total_assets += $row['amount']; endwhile; ?>
        <tr class="total">
            <td colspan="3">Total Assets</td>
            <td><?php echo $total_assets; ?></td>
        </tr>
    </table>

    <h4>Capital</h4>
    <table>
        <tr>
            <th>Amount</th>
            <th>Category</th>
            <th>Date</th>
            <th>Description</th>
        </tr>
        <?php while ($row = $capital->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['description']; ?></td>
            </tr>
            <?php $total_capital += $row['amount']; endwhile; ?>
        <tr class="total">
            <td colspan="3">Total Capital</td>
            <td><?php echo $total_capital; ?></td>
        </tr>
    </table>

    <h4>Liabilities</h4>
    <table>
        <tr>
            <th>Amount</th>
            <th>Category</th>
            <th>Date</th>
            <th>Description</th>
        </tr>
        <?php while ($row = $liabilities->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['description']; ?></td>
            </tr>
            <?php $total_liabilities += $row['amount']; endwhile; ?>
        <tr class="total">
            <td colspan="3">Total Liabilities</td>
            <td><?php echo $total_liabilities; ?></td>
        </tr>
    </table>

    <div class="summary">
        <p><b>Net Assets: <?php echo $total_assets - $total_liabilities; ?></b></p>
        <p><b>Equity: <?php echo $total_capital; ?></b></p>
    </div>

    <button onclick="window.print()">Print Report</button>

</body>

</html>

<?php $mysqli->close(); ?>