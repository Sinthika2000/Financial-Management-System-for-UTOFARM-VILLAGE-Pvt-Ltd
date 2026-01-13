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

// Fetch total income
$income_result = $conn->query("SELECT SUM(amount) AS total_income FROM incomes");
$total_income = $income_result->fetch_assoc()['total_income'];

// Fetch total expenses
$expenses_result = $conn->query("SELECT SUM(amount) AS total_expenses FROM expenses");
$total_expenses = $expenses_result->fetch_assoc()['total_expenses'];

// Fetch total capital
$capital_result = $conn->query("SELECT SUM(amount) AS total_capital FROM capital");
$total_capital = $capital_result->fetch_assoc()['total_capital'];

// Fetch total liabilities
$liabilities_result = $conn->query("SELECT SUM(amount) AS total_liabilities FROM liabilities");
$total_liabilities = $liabilities_result->fetch_assoc()['total_liabilities'];

// Fetch monthly income and expenses
$monthly_data = $conn->query("
    SELECT 
        MONTH(date) as month, 
        YEAR(date) as year,
        SUM(CASE WHEN category = 'income' THEN amount ELSE 0 END) as income, 
        SUM(CASE WHEN category = 'expense' THEN amount ELSE 0 END) as expense
    FROM (
        SELECT date, amount, 'income' as category FROM incomes
        UNION ALL
        SELECT date, amount, 'expense' as category FROM expenses
    ) as financials
    GROUP BY YEAR(date), MONTH(date)
    ORDER BY YEAR(date), MONTH(date)
");

$months = [];
$incomes = [];
$expenses = [];

while ($row = $monthly_data->fetch_assoc()) {
    $months[] = $row['month'] . '-' . $row['year'];
    $incomes[] = $row['income'];
    $expenses[] = $row['expense'];
}

// Fetch cash in data
$cash_in_result = $conn->query("
    SELECT 
        type,
        SUM(amount) AS amount
    FROM cash_in
    GROUP BY type
");

$cash_in_data = [];
while ($row = $cash_in_result->fetch_assoc()) {
    $cash_in_data[$row['type']] = $row['amount'];
}

// Fetch cash out data
$cash_out_result = $conn->query("
    SELECT 
        type,
        SUM(amount) AS amount
    FROM cash_out
    GROUP BY type
");

$cash_out_data = [];
while ($row = $cash_out_result->fetch_assoc()) {
    $cash_out_data[$row['type']] = $row['amount'];
}

// Fetch expenses by type for the current month
$current_month = date('Y-m');
$expense_type_result = $conn->query("
    SELECT 
        category,
        SUM(amount) AS amount
    FROM expenses
    WHERE DATE_FORMAT(date, '%Y-%m') = '$current_month'
    GROUP BY category
");

$expense_types = ['Distribution', 'Administration', 'Finance', 'Others'];
$expense_amounts = array_fill_keys($expense_types, 0);

while ($row = $expense_type_result->fetch_assoc()) {
    $expense_amounts[$row['category']] = $row['amount'];
}

$conn->close();

// Prepare data for Chart.js
$pie_data1 = [
    'labels' => ['Total Income', 'Total Expenses'],
    'datasets' => [
        [
            'data' => [$total_income, $total_expenses],
            'backgroundColor' => ['#36a2eb', '#ff6384'],
        ],
    ],
];

$pie_data2 = [
    'labels' => ['Total Capital', 'Total Liabilities'],
    'datasets' => [
        [
            'data' => [$total_capital, $total_liabilities],
            'backgroundColor' => ['#4bc0c0', '#ffcd56'],
        ],
    ],
];

$bar_data = [
    'labels' => $months,
    'datasets' => [
        [
            'label' => 'Income',
            'backgroundColor' => '#36a2eb',
            'data' => $incomes,
        ],
        [
            'label' => 'Expenses',
            'backgroundColor' => '#ff6384',
            'data' => $expenses,
        ],
    ],
];

$cash_in_types = ['Operations', 'Investing', 'Financial'];
$cash_in_amounts = array_map(function ($type) use ($cash_in_data) {
    return $cash_in_data[$type] ?? 0;
}, $cash_in_types);

$cash_out_amounts = array_map(function ($type) use ($cash_out_data) {
    return $cash_out_data[$type] ?? 0;
}, $cash_in_types);

$cash_flow_data = [
    'labels' => $cash_in_types,
    'datasets' => [
        [
            'label' => 'Cash In',
            'data' => $cash_in_amounts,
            'backgroundColor' => '#36a2eb',
        ],
        [
            'label' => 'Cash Out',
            'data' => $cash_out_amounts,
            'backgroundColor' => '#ff6384',
        ],
    ],
];

$expense_type_data = [
    'labels' => array_keys($expense_amounts),
    'datasets' => [
        [
            'data' => array_values($expense_amounts),
            'backgroundColor' => ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0'],
        ],
    ],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "head.php" ?>
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-gray">

    <?php include "header.php" ?>

    <div class="container-fluid">
        <div class="row">
            <!-- Total Income Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card card-a text-white mb-3">
                    <div class="card-header title-a">Total Income</div>
                    <div class="card-body">
                        <h5 class="card-title text-dark">LKR <?php echo number_format($total_income, 2); ?></h5>
                    </div>
                </div>
            </div>
            <!-- Total Expenses Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card card-a text-white mb-3">
                    <div class="card-header title-a">Total Expenses</div>
                    <div class="card-body">
                        <h5 class="card-title text-dark">LKR <?php echo number_format($total_expenses, 2); ?></h5>
                    </div>
                </div>
            </div>
            <!-- Total Capital Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card card-a text-white mb-3">
                    <div class="card-header title-a">Total Capital</div>
                    <div class="card-body">
                        <h5 class="card-title text-dark">LKR <?php echo number_format($total_capital, 2); ?></h5>
                    </div>
                </div>
            </div>
            <!-- Total Liabilities Card -->
            <div class="col-lg-3 col-md-6">
                <div class="card card-a text-white mb-3">
                    <div class="card-header title-a">Total Liabilities</div>
                    <div class="card-body">
                        <h5 class="card-title text-dark">LKR <?php echo number_format($total_liabilities, 2); ?></h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <!-- Pie Chart 1 -->
            <div class="col-lg-4">
                <div class="card card-b">
                    <div class="card-body">
                        <h5 class="card-title">Income vs Expenses</h5>
                        <canvas id="pieChart1"></canvas>
                    </div>
                </div>
            </div>

            <!-- Pie Chart 2 -->
            <div class="col-lg-4">
                <div class="card card-b">
                    <div class="card-body">
                        <h5 class="card-title">Capital vs Liabilities</h5>
                        <canvas id="pieChart2"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-b">
                    <div class="card-body">
                        <h5 class="card-title">Expenses by Type</h5>
                        <canvas id="expenseTypeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Bar Chart -->
            <div class="col-lg-6">
                <div class="card card-b">
                    <div class="card-body">
                        <h5 class="card-title">Monthly Income and Expenses</h5>
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
    
            <!-- Cash In vs Cash Out Stacked Bar Chart -->
            <div class="col-lg-6">
                <div class="card card-b">
                    <div class="card-body">
                        <h5 class="card-title">Cash Flow</h5>
                        <canvas id="stackedBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

      
    </div>

    <script>
        var pieCtx1 = document.getElementById('pieChart1').getContext('2d');
        var pieChart1 = new Chart(pieCtx1, {
            type: 'pie',
            data: <?php echo json_encode($pie_data1); ?>,
            options: {
                responsive: true
            }
        });

        var pieCtx2 = document.getElementById('pieChart2').getContext('2d');
        var pieChart2 = new Chart(pieCtx2, {
            type: 'pie',
            data: <?php echo json_encode($pie_data2); ?>,
            options: {
                responsive: true
            }
        });

        var barCtx = document.getElementById('barChart').getContext('2d');
        var barChart = new Chart(barCtx, {
            type: 'bar',
            data: <?php echo json_encode($bar_data); ?>,
            options: {
                responsive: true,
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true
                    }
                }
            }
        });

        var stackedBarCtx = document.getElementById('stackedBarChart').getContext('2d');
        var stackedBarChart = new Chart(stackedBarCtx, {
            type: 'bar',
            data: <?php echo json_encode($cash_flow_data); ?>,
            options: {
                responsive: true,
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true
                    }
                }
            }
        });

        var expenseTypeCtx = document.getElementById('expenseTypeChart').getContext('2d');
        var expenseTypeChart = new Chart(expenseTypeCtx, {
            type: 'doughnut',
            data: <?php echo json_encode($expense_type_data); ?>,
            options: {
                responsive: true
            }
        });
    </script>
</body>

</html>