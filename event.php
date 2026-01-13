<?php
// config.php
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

// Load events
if (isset($_GET['load_events'])) {
    $sql = "SELECT id, title, start, end FROM events";
    $result = $conn->query($sql);

    $events = [];
    while ($row = $result->fetch_assoc()) {
        $events[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'start' => $row['start'],
            'end' => $row['end']
        ];
    }

    echo json_encode($events);
    exit();
}

// Add event
if (isset($_POST['add_event'])) {
    $data = json_decode(file_get_contents('php://input'), true);

    $title = $data['title'];
    $start = $data['start'];
    $end = $data['end'];

    $sql = "INSERT INTO events (title, start, end) VALUES ('$title', '$start', '$end')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}

// Delete event
if (isset($_POST['delete_event'])) {
    $data = json_decode(file_get_contents('php://input'), true);

    $id = $data['id'];

    $sql = "DELETE FROM events WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar</title>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.11.0/main.min.js'></script>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        #calendar {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div id="calendar"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            editable: true,
            selectable: true,
            events: '<?= $_SERVER['PHP_SELF']; ?>?load_events=1',
            select: function(info) {
                var title = prompt('Enter Event Title:');
                if (title) {
                    var start = info.startStr;
                    var end = info.endStr;
                    fetch('<?= $_SERVER['PHP_SELF']; ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            add_event: 1,
                            title: title,
                            start: start,
                            end: end
                        })
                    }).then(function(response) {
                        return response.json();
                    }).then(function(data) {
                        if (data.success) {
                            calendar.refetchEvents();
                            alert('Event added successfully');
                        } else {
                            alert('Failed to add event');
                        }
                    });
                }
                calendar.unselect();
            },
            eventClick: function(info) {
                if (confirm('Do you really want to delete this event?')) {
                    fetch('<?= $_SERVER['PHP_SELF']; ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            delete_event: 1,
                            id: info.event.id
                        })
                    }).then(function(response) {
                        return response.json();
                    }).then(function(data) {
                        if (data.success) {
                            calendar.refetchEvents();
                            alert('Event deleted successfully');
                        } else {
                            alert('Failed to delete event');
                        }
                    });
                }
            }
        });

        calendar.render();
    });
</script>

</body>
</html>
