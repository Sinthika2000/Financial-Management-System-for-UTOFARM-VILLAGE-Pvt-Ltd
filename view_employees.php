<?php
include('config.php');

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM employees WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green; text-align: center;'>Employee deleted successfully.</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error deleting record: " . $conn->error . "</p>";
    }
    header("Location: view_employees.php");
    exit();
}

// Fetch the last 10 employees ordered by ID in descending order
$sql = "SELECT * FROM employees ORDER BY id DESC LIMIT 10";
$result = $conn->query($sql);

if ($result === FALSE) {
    echo "<p>Error fetching data: " . $conn->error . "</p>";
    error_log("SQL Error: " . $conn->error);
    exit;
}

$no_data = ($result->num_rows == 0);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include "head.php"; ?>
    <title>View Employees</title>
</head>
<body>
    <?php include "header.php"; ?>

    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-lg-12">
                <h2 class="mb-4 title-inven">Employee List</h2>
                <a href="add_employee.php" class="btn btn-primary mb-4">+ Add New Employee</a>

                <?php if ($no_data): ?>
                    <p>No employees found.</p>
                <?php else: ?>
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Contact No</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['age']); ?></td>
                                    <td><?php echo htmlspecialchars($row['contact_no']); ?></td>
                                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                                    <td class="actions">
                                        <a href="add_employee.php?edit=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="view_employees.php?delete=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

            </div>
        </div>
    </div>
</body>
</html>
