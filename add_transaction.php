<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize POST data
    $amount = isset($_POST['amount']) ? $_POST['amount'] : null;
    $category = isset($_POST['category']) ? $_POST['category'] : null;
    $date = isset($_POST['date']) ? $_POST['date'] : null;
    $description = isset($_POST['description']) ? $_POST['description'] : null;
    $type = isset($_POST['type']) ? $_POST['type'] : null;

    // Validate required fields
    if (empty($amount) || empty($category) || empty($date) || empty($description) || empty($type)) {
        echo "<script>alert('Error: All fields are required.'); window.history.back();</script>";
        exit();
    }

    // Validate amount to ensure it's numeric
    if (!is_numeric($amount)) {
        echo "<script>alert('Error: Amount must be a numeric value.'); window.history.back();</script>";
        exit();
    }

    $month = date('Y-m', strtotime($date));

    $mysqli = new mysqli('localhost', 'root', '', 'financial_management');

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $stmt = null;
    if ($type == 'assets') {
        $stmt = $mysqli->prepare("INSERT INTO assets (amount, category, date, description, month) VALUES (?, ?, ?, ?, ?)");
    } elseif ($type == 'capital') {
        $stmt = $mysqli->prepare("INSERT INTO capital (amount, category, date, description, month) VALUES (?, ?, ?, ?, ?)");
    } elseif ($type == 'liabilities') {
        $stmt = $mysqli->prepare("INSERT INTO liabilities (amount, category, date, description, month) VALUES (?, ?, ?, ?, ?)");
    }

    if ($stmt) {
        $stmt->bind_param('dssss', $amount, $category, $date, $description, $month);
        $stmt->execute();
        $stmt->close();

        // JavaScript alert for successful submission
        echo "<script>alert('Data submitted successfully.'); window.location.href='balance_sheet.php';</script>";
    } else {
        echo "Error: Could not prepare the SQL statement.";
    }

    $mysqli->close();
} else {
    echo "No form data submitted.";
}
?>