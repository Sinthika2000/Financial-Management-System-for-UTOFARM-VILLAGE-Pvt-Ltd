<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar</title>
    <?php include "head.php"?>

    <style>
        /* Basic styling */
        /* table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            text-align: center;
            padding: 10px;
        }
        th {
            background-color: #f4f4f4;
        }
        .event {
            background-color: #cfc;
        }
        .today {
            background-color: #ffeb3b;
        }
        
        .header a {
            text-decoration: none;
            color: #333;
            padding: 10px;
        } */
    
        .today {
    background-color: yellow; /* Highlight color for today */
    font-weight: bold;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);

}
.calender.table th, .table td {
    padding: 12px;
    text-align: center;
    border: 1px solid #dee2e6 !important;}
    .calender.table td:hover {
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    background:#1e1ba71a;

}
.calender.table tr:hover {
    box-shadow: none;
}

    </style>
</head>
<body class="text-dark">
<?php include "header.php"?>

<div class="container">
    <h1>Calendar</h1></div>
    <div class="header">
        <?php include 'calendar_event.php'; ?>
    </div>
</body>
</html>
