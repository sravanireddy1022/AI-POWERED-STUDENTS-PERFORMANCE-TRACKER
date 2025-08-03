<?php
session_start();
if (!isset($_SESSION['roll_number'])) {
    echo "<script>alert('Unauthorized access!'); window.location.href = 'index.html';</script>";
    exit();
}

$conn = new mysqli("localhost", "root", "", "learning_tracker");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$today = date('Y-m-d');
$result = $conn->query("SELECT * FROM latest_updates ORDER BY event_date ASC");

$events = [];
$location_count = [];
$weekday_count = [];

while ($row = $result->fetch_assoc()) {
    $events[] = $row;

    $location = $row['location'];
    $location_count[$location] = ($location_count[$location] ?? 0) + 1;

    $weekday = date('l', strtotime($row['event_date']));
    $weekday_count[$weekday] = ($weekday_count[$weekday] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Latest Updates</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * {
      font-family: 'Poppins', sans-serif;
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 40px 20px;
      background: linear-gradient(to bottom right, #e0f7ff, #c9e4ff);
      color: #333;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .top-bar a {
      background: #2b6cb0;
      color: white;
      padding: 10px 20px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: 600;
    }

    .top-bar a:hover {
      background: #1f4e8c;
    }

    .page-title {
      text-align: center;
      font-size: 28px;
      font-weight: 600;
      color: #1f4e8c;
      margin-bottom: 20px;
    }

    .table-wrapper {
      max-width: 1000px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      overflow-x: auto;
      margin-bottom: 50px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 600px;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #2b6cb0;
      color: white;
    }

    tr.today {
      background-color: #cdeeff;
    }

    tr.upcoming {
      background-color: #d2f8d2;
    }

    tr:hover {
      background-color: #f1faff;
    }

    .badge {
      padding: 5px 10px;
      font-size: 12px;
      color: white;
      border-radius: 12px;
      display: inline-block;
      margin-left: 8px;
    }

    .today-badge {
      background-color: #0077cc;
    }

    .upcoming-badge {
      background-color: #4caf50;
    }

    canvas {
      display: block;
      max-width: 90%;
      margin: 40px auto;
    }

    @media (max-width: 768px) {
      th, td {
        font-size: 14px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="top-bar">
    <a href="main_dashboard.php">🏠 Home</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="page-title">📅 Latest Event Updates</div>

  <div class="table-wrapper">
    <?php if (count($events) > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Event Name</th>
          <th>Location</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($events as $event): 
          $date = $event['event_date'];
          $rowClass = "";
          $badge = "";
          if ($date === $today) {
              $rowClass = "today";
              $badge = '<span class="badge today-badge">Today</span>';
          } elseif ($date > $today) {
              $rowClass = "upcoming";
              $badge = '<span class="badge upcoming-badge">Upcoming</span>';
          }
        ?>
        <tr class="<?= $rowClass ?>">
          <td><?= date("d-M-Y", strtotime($date)) ?> <?= $badge ?></td>
          <td><?= htmlspecialchars($event['event_name']) ?></td>
          <td><?= htmlspecialchars($event['location']) ?></td>
          <td><?= htmlspecialchars($event['event_time']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div style="text-align:center; color:red; font-weight:600;">❌ No events found.</div>
    <?php endif; ?>
  </div>

  <!-- Pie Chart: Events by Location -->
  <canvas id="locationChart" height="150"></canvas>

  <!-- Pie Chart: Events by Weekday -->
  <canvas id="weekdayChart" height="150"></canvas>

  <script>
    const locationLabels = <?= json_encode(array_keys($location_count)) ?>;
    const locationValues = <?= json_encode(array_values($location_count)) ?>;

    const weekdayLabels = <?= json_encode(array_keys($weekday_count)) ?>;
    const weekdayValues = <?= json_encode(array_values($weekday_count)) ?>;

    new Chart(document.getElementById('locationChart'), {
      type: 'pie',
      data: {
        labels: locationLabels,
        datasets: [{
          label: 'Events by Location',
          data: locationValues,
          backgroundColor: ['#42a5f5', '#66bb6a', '#ffca28', '#ab47bc', '#ef5350']
        }]
      },
      options: {
        plugins: {
          title: {
            display: true,
            text: '📍 Events by Location',
            font: { size: 18 }
          }
        }
      }
    });

    new Chart(document.getElementById('weekdayChart'), {
      type: 'pie',
      data: {
        labels: weekdayLabels,
        datasets: [{
          label: 'Events by Day',
          data: weekdayValues,
          backgroundColor: ['#ffa726', '#29b6f6', '#66bb6a', '#ab47bc', '#ff7043', '#8d6e63', '#5c6bc0']
        }]
      },
      options: {
        plugins: {
          title: {
            display: true,
            text: '🗓️ Events by Weekday',
            font: { size: 18 }
          }
        }
      }
    });
  </script>

</body>
</html>
