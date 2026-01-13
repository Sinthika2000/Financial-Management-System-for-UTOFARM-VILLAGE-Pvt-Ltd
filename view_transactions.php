<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Financial Transactions</title>
    <?php include "head.php"; ?> <!-- Include your CSS and JavaScript links here -->
</head>

<body>
    <?php include "header.php"; ?> <!-- Include your header here -->

    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-lg-12">
                <?php
                // Initialize $type with a default value
                $type = isset($_GET['type']) ? $_GET['type'] : '';

                // Validate $type to prevent SQL injection and other issues
                $validTypes = ['assets', 'capital', 'liabilities'];
                if (!in_array($type, $validTypes)) {
                    echo '<p>Invalid transaction type.</p>';
                    exit;
                }

                // Establish database connection
                $mysqli = new mysqli('localhost', 'root', '', 'financial_management');
                if ($mysqli->connect_error) {
                    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
                }

                // Fetch transactions based on the type
                $query = "";
                if ($type == 'assets') {
                    $query = "SELECT * FROM assets ORDER BY id DESC LIMIT 10";
                } elseif ($type == 'capital') {
                    $query = "SELECT * FROM capital ORDER BY id DESC LIMIT 10";
                } elseif ($type == 'liabilities') {
                    $query = "SELECT * FROM liabilities ORDER BY id DESC LIMIT 10";
                }

                $result = $mysqli->query($query);
                ?>

                <h2 class="mb-4 title-inven">Financial Transactions</h2>

                <?php
                if ($result->num_rows == 0): ?>
                    <p>No transactions found.</p>
                <?php else: ?>
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['amount']); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td class="actions">
                                        <a href="edit_transaction.php?id=<?php echo htmlspecialchars($row['id']); ?>&type=<?php echo htmlspecialchars($type); ?>"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete_transaction.php?id=<?php echo htmlspecialchars($row['id']); ?>&type=<?php echo htmlspecialchars($type); ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this record?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <?php $mysqli->close(); ?>
            </div>
        </div>
    </div>

    <a href="balance_sheet.php" class="btn btn-secondary view-inventary mt-4">Back to Form</a>
</body>

</html>