<?php
$eventsFile = 'events.json';
$events = file_exists($eventsFile) ? json_decode(file_get_contents($eventsFile), true) : [];

// Handle form submissions for adding, editing, or deleting events
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $event = $_POST['event'];
    
    if (isset($_POST['delete'])) {
        unset($events[$date]);
    } else {
        $events[$date] = $event;
    }
    file_put_contents($eventsFile, json_encode($events));

    // Redirect to the same page to hide the form
    // header("Location: ?month={$_POST['month']}&year={$_POST['year']}");
    // exit();
}

// Get current month and year, handle navigation
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

// Calculate the previous and next month/year
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth == 0) {
    $prevMonth = 12;
    $prevYear--;
}
$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth == 13) {
    $nextMonth = 1;
    $nextYear++;
}

// Create a calendar
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

// Start the container
echo "<div class='container mt-4'>";

// Display navigation and form in the same row
echo "<div class='d-flex justify-content-between align-items-center mb-4' style='background: aliceblue;    padding: 10px;'> ";

// Navigation
echo "<div class='d-flex flex-row'>";
echo "<a class='btn text-light view-inventary mr-2' href='?month=$prevMonth&year=$prevYear'>&lt; </a>";
echo "<h2 class='mb-0'>" . date('F Y', strtotime("$year-$month-01")) . "</h2>";
echo "<a class='btn text-light view-inventary ml-2' href='?month=$nextMonth&year=$nextYear'> &gt;</a>";
echo "</div>";

// Event form
if (isset($_GET['date'])) {
    $editDate = $_GET['date'];
    $editEvent = isset($events[$editDate]) ? $events[$editDate] : '';
    echo "<div class=' align-items-center'>";
    echo "<h3 class='mr-4'>Event for $editDate</h3>";
    echo "<form method='post' id='eventForm' class='form-inline'>";
    echo "<input type='hidden' name='date' value='$editDate'>";
    echo "<input type='hidden' name='month' value='$month'>";
    echo "<input type='hidden' name='year' value='$year'>";
    echo "<input type='text' name='event' value='" . htmlspecialchars($editEvent) . "' class='form-control mr-2'>";
    echo "<button type='submit' class='btn btn-primary mr-2'>Save</button>";
    echo "<button type='submit' name='delete' class='btn btn-danger'>Delete</button>";
    echo "</form>";
    echo "</div>";
}

// End the row
echo "</div>";

// Calendar table
echo "<table class='table table-bordered calender'>";
echo "<thead><tr><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr></thead>";
echo "<tbody>";

$dayOfWeek = date('w', strtotime("$year-$month-01"));
if ($dayOfWeek > 0) {
    echo "<tr>" . str_repeat('<td></td>', $dayOfWeek);
}

for ($day = 1; $day <= $daysInMonth; $day++) {
    $date = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);
    $dayOfWeek = date('w', strtotime($date));
    
    $class = isset($events[$date]) ? 'event' : '';
    if ($date == date('Y-m-d')) {
        $class .= ' today';  // Highlight today
    }
    
    echo "<td class='$class'>";
    echo $day;
    if (isset($events[$date])) {
        echo "<br>" . htmlspecialchars($events[$date]);
    }
    echo "<br><a href='?date=$date&month=$month&year=$year'><i class='fas fa-edit'></i></a>";
    echo "</td>";
    
    if ($dayOfWeek == 6) {
        echo "</tr>";
        if ($day != $daysInMonth) {
            echo "<tr>";
        }
    }
}

if ($dayOfWeek != 6) {
    echo str_repeat('<td></td>', 6 - $dayOfWeek) . "</tr>";
}
echo "</tbody></table>";

// End the container
echo "</div>";
?>
