<?php
include('config.php');

// Initialize variables for form fields
$name = $age = $contact_no = $address = "";
$edit_mode = false;

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM employees WHERE id=$id") or die($conn->error);
    if ($result->num_rows > 0) {
        $row = $result->fetch_array();
        $name = $row['name'];
        $age = $row['age'];
        $contact_no = $row['contact_no'];
        $address = $row['address'];
    } else {
        echo "<p style='color: red; text-align: center;'>Employee not found.</p>";
        $edit_mode = false;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $age = $conn->real_escape_string($_POST['age']);
    $contact_no = $conn->real_escape_string($_POST['contact_no']);
    $address = $conn->real_escape_string($_POST['address']);

    if (isset($_POST['id'])) {
        // Update existing employee
        $id = $conn->real_escape_string($_POST['id']);
        $sql = "UPDATE employees SET name='$name', age='$age', contact_no='$contact_no', address='$address' WHERE id=$id";
    } else {
        $sql = "INSERT INTO employees (name, age, contact_no, address) VALUES ('$name', '$age', '$contact_no', '$address')";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: view_employees.php");
    } else {
        echo "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
    }
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "head.php"; ?>
    <title><?php echo $edit_mode ? 'Edit Employee' : 'Add Employee'; ?></title>
</head>
<body>
    <?php include "header.php"; ?>
    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 d-flex justify-content-center align-items-center">
                <div class="card card-c">
                    <div class="card-body">
                        <h2 class="card-title text-dark title-c"><?php echo $edit_mode ? 'Edit Employee' : 'Add Employee'; ?></h2>
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <?php if ($edit_mode): ?>
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                            <?php endif; ?>
                            <div class="form-group">
                                <label for="name">Name:</label>
                                <input class="form-control" type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="age">Age:</label>
                                <input class="form-control" type="number" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="contact_no">Contact No:</label>
                                <input class="form-control" type="text" id="contact_no" name="contact_no" value="<?php echo htmlspecialchars($contact_no); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="address">Address:</label>
                                <textarea class="form-control" id="address" name="address" required><?php echo htmlspecialchars($address); ?></textarea>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <input class="btn btn-primary" type="submit" value="<?php echo $edit_mode ? 'Update' : '+ Add Employee'; ?>">
                                <a href="view_employees.php" class="btn btn-secondary view-inventary">View Employees</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-2"></div>
        </div>
    </div>
</body>
</html>
