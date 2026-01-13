<?php
// Path to the Python script
$pythonScriptPath = '/absolute/path/to/your/predict_business.py'; // Use absolute path

// Execute the Python script
$output = [];
$return_var = 0;
exec("python3 $pythonScriptPath", $output, $return_var); // Use python3 if that's your default Python version

// Check if the Python script ran successfully
if ($return_var === 0) {
    // Combine output into a single string
    $outputString = implode("\n", $output);
    // Convert the output to JSON
    header('Content-Type: application/json');
    echo $outputString;
} else {
    // Handle the error
    http_response_code(500);
    echo json_encode(['error' => 'Failed to execute Python script']);
}
?>
