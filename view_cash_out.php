<!DOCTYPE html>
<html>

<head>
    <title>View Cash Out Transactions</title>
    <?php include "head.php" ?>

 
</head>

<body>
<?php include "header.php" ?>

    <!-- Include header.php here if needed -->
    
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4 text-dark">Cash Out Transactions</h2>

                <form method="get" action="view_cash_out.php" class="mb-4 float-right filter-">
                    <div class="form-row align-items-center">
                        <div class="col-auto">
                            <label for="filterType" class="sr-only">Type</label>
                            <select id="filterType" name="filterType" class="form-control">
                                <option value="">All</option>
                                <option value="Operations">Operations</option>
                                <option value="Investing">Investing</option>
                                <option value="Financial">Financial</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label for="filterDate" class="sr-only">Date</label>
                            <input type="date" id="filterDate" name="filterDate" class="form-control">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </div>
                </form>

                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Database connection
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "financial_management";

                        $conn = new mysqli($servername, $username, $password, $dbname);

                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        // Get filter values
                        $filterType = isset($_GET['filterType']) ? $_GET['filterType'] : '';
                        $filterDate = isset($_GET['filterDate']) ? $_GET['filterDate'] : '';

                        // Build SQL query with filters
                        $sql = "SELECT * FROM cash_out";
                        $conditions = [];
                        if ($filterType) {
                            $conditions[] = "type = '$filterType'";
                        }
                        if ($filterDate) {
                            $conditions[] = "date = '$filterDate'";
                        }
                        if (count($conditions) > 0) {
                            $sql .= " WHERE " . implode(' AND ', $conditions);
                        }
                        $sql .= " ORDER BY date DESC LIMIT 10";

                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$row['name']}</td>
                                        <td>{$row['amount']}</td>
                                        <td>{$row['date']}</td>
                                        <td>{$row['type']}</td>
                                        <td class='actions'>
                                            <a href='edit_cash_out.php?id={$row['id']}' class='btn btn-sm btn-primary'>
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <a href='delete_cash_out.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">
                                                <i class='fas fa-trash-alt'></i>
                                            </a>
                                        </td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No records found</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>

                <a href="cashflow_form.php" class="btn view-inventary text-light mt-4">Back to Form</a>

            </div>
        </div>
    </div>

</body>

</html>