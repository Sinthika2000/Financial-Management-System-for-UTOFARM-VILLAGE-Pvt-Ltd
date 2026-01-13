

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

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM cash_out WHERE id = $id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            ?>


<!DOCTYPE html>
<html>

<head>
    <title>Edit Cash Out Transaction</title>
    <?php include "head.php"; ?>

</head>

<body>
<?php include "header.php"; ?>
<div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 d-flex justify-content-center align-items-center">
                <div class="card card-c">
                    <div class="card-body">
                        <h2 class="card-title text-dark">Edit Cash Out Transaction</h2>

            <form method="post" action="edit_cash_out.php">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                
                <div class="form-group">
                    <label for="name">Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
        </div><div class="form-group">
                <label for="amount">Amount:</label>
                <input type="number" id="amount" name="amount" class="form-control" value="<?php echo $row['amount']; ?>" required>
                </div><div class="form-group">

                <label for="date">Date:</label>
                <input type="date" id="date" name="date" class="form-control" value="<?php echo $row['date']; ?>" required>
                </div><div class="form-group">

                <label for="type">Type:</label>
                <select id="type" class="form-control" name="type" required>
                    <option value="Operations" <?php if ($row['type'] == 'Operations')
                        echo 'selected'; ?>>Operations</option>
                    <option value="Investing" <?php if ($row['type'] == 'Investing')
                        echo 'selected'; ?>>Investing</option>
                    <option value="Financial" <?php if ($row['type'] == 'Financial')
                        echo 'selected'; ?>>Financial</option>
                </select>
        </div>
       

                <div class="d-flex justify-content-between">
            <button type="submit" name="updateCashIn" class="btn btn-primary">Update</button>
            <a href="view_cash_out.php" class="btn btn-secondary view-inventary">Back</a>
</div>
            </form>
            </div>
        </div>
        </div>
        </div>
        </div>
        </div>

            <?php
        } else {
            echo "No record found.";
        }
    }

    if (isset($_POST['updateCashOut'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $amount = $_POST['amount'];
        $date = $_POST['date'];
        $type = $_POST['type'];

        $sql = "UPDATE cash_out SET name='$name', amount='$amount', date='$date', type='$type' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully";
            header("Location: view_cash_out.php");
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }

    ?>

</body>

</html>