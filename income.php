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

$category = "";
$date = "";
$description = "";
$amount = "";
$incomeId = 0;
$successMessage = "";  // Variable to hold the success message

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['edit'])) {
    $incomeId = $_GET['edit'];
    $sql = "SELECT * FROM incomes WHERE id='$incomeId'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $category = $row['category'];
        $date = $row['date'];
        $description = $row['description'];
        $amount = $row['amount'];
    }
}

// Handle form submission for adding or updating incomes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST['category'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $incomeId = $_POST['income_id'];

    if ($incomeId == 0) {
        $sql = "INSERT INTO incomes (category, date, description, amount) VALUES ('$category', '$date', '$description', '$amount')";
        $successMessage = "Income added successfully!";
    } else {
        $sql = "UPDATE incomes SET category='$category', date='$date', description='$description', amount='$amount' WHERE id='$incomeId'";
        $successMessage = "Income updated successfully!";
    }

    if ($conn->query($sql) !== TRUE) {
        $successMessage = "Error: " . $sql . "<br>" . $conn->error;
    }

    $category = "";
    $date = "";
    $description = "";
    $amount = "";
    $incomeId = 0;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "head.php" ?>
    <title><?php echo $incomeId == 0 ? "Add" : "Update"; ?> Income</title>
    <script>
        // JavaScript to show an alert when data is successfully entered
        function showAlert(message) {
            if (message) {
                alert(message);
            }
        }
    </script>
</head>

<body onload="showAlert('<?php echo $successMessage; ?>')">
    <?php include "header.php" ?>
    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 d-flex justify-content-center align-items-center">
                <div class="card card-c">
                    <div class="card-body">
                        <h2 class="card-title text-dark title-c"><?php echo $incomeId == 0 ? "Add" : "Update"; ?> Income
                        </h2>
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <input type="hidden" name="income_id" value="<?php echo $incomeId; ?>">

                            <label for="category">Category:</label><br>
                            <input class="form-control" type="text" id="category" name="category"
                                value="<?php echo htmlspecialchars($category); ?>" required>

                            <label for="date">Date:</label><br>
                            <input class="form-control" type="date" id="date" name="date"
                                value="<?php echo htmlspecialchars($date); ?>" required>

                            <label for="description">Description:</label><br>
                            <textarea class="form-control" id="description"
                                name="description"><?php echo htmlspecialchars($description); ?></textarea>

                            <label for="amount">Amount:</label><br>
                            <input class="form-control" type="number" id="amount" name="amount" step="0.01"
                                value="<?php echo htmlspecialchars($amount); ?>" required>

                            <div class="d-flex justify-content-between mt-3">
                                <input class="btn btn-primary" type="submit"
                                    value="<?php echo $incomeId == 0 ? "+ Add Income" : "Update Income"; ?>">
                                <a href="view_income.php" class="btn btn-secondary view-inventary">View Details</a>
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