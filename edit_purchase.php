<?php
include('config.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM purchases WHERE id = $id");

    if ($result->num_rows == 1) {
        $purchase = $result->fetch_assoc();
    } else {
        echo "<p style='color: red; text-align: center;'>Purchase not found.</p>";
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("UPDATE purchases SET name = ?, date = ?, amount = ? WHERE id = ?");
    $stmt->bind_param("ssdi", $name, $date, $amount, $id);

    if ($stmt->execute()) {
        echo "<p style='color: green; text-align: center;'>Purchase updated successfully.</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "head.php"; ?>
    <title>Edit Purchase</title>
</head>
<body>
    <?php include "header.php"; ?>

    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-8 d-flex justify-content-center align-items-center">
                <div class="card card-c">
                    <div class="card-body">
                        <h2 class="card-title text-dark">Edit Purchase</h2>
        <form method="post" action="edit_purchase.php?id=<?= $id ?>">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="<?= $purchase['name'] ?>" required>
            </div>
            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" class="form-control" value="<?= $purchase['date'] ?>" required>
            </div>
            <div class="form-group">
                <label for="amount">Amount:</label>
                <input type="number" step="0.01" id="amount" name="amount" class="form-control" value="<?= $purchase['amount'] ?>" required>
            </div>
            <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="view_purchases.php" class="btn btn-secondary view-inventary">Back</a>
</div>
        </form>
                    </div>
                </div></div>
                <div class="col-lg-2"></div>

    </div>
    </div>
</body>
</html>
