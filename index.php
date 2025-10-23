<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Game Library Manager</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background-color: #1a1a2e;
      color: #eee;
    }

    h1 {
      color: #16c784;
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #16213e;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
      margin-top: 20px;
    }

    th {
      background-color: #0f3460;
      color: #16c784;
      padding: 12px;
      text-align: left;
      border-bottom: 2px solid #16c784;
    }

    td {
      padding: 10px;
      border-bottom: 1px solid #0f3460;
    }

    tr:hover {
      background-color: #0f3460;
    }

    .rating {
      font-weight: bold;
      color: #ffd700;
    }

    .error {
      color: #ff6b6b;
      padding: 10px;
      background-color: #2d1f1f;
      border: 1px solid #ff6b6b;
      margin: 10px 0;
    }

    .stats {
      text-align: center;
      margin-top: 20px;
      font-size: 18px;
      color: #16c784;
    }
  </style>
</head>

<body>

  <h1>🎮 Game Library Manager</h1>

  <?php
  // Database connection parameters
  $servername = "localhost";
  $username = "2528160";
  $password = "tm1ip3";
  $database = "db2528160";

  // Create connection
  $conn = mysqli_connect($servername, $username, $password, $database);

  // Check connection
  if (!$conn) {
    die("<div class='error'>Connection failed: " . mysqli_connect_error() . "</div>");
  }

  // SQL query to retrieve all games
  $sql = "SELECT id, game_title, genre, release_year, platform, rating FROM games ORDER BY rating DESC";
  $result = mysqli_query($conn, $sql);

  // Check if query was successful
  if ($result) {
    // Check if there are any records
    if (mysqli_num_rows($result) > 0) {
      // Display data in a table
      echo "<table>";
      echo "<tr>";
      echo "<th>ID</th>";
      echo "<th>Game Title</th>";
      echo "<th>Genre</th>";
      echo "<th>Release Year</th>";
      echo "<th>Platform</th>";
      echo "<th>Rating</th>";
      echo "</tr>";

      // Loop through each row and display the data
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['game_title'] . "</td>";
        echo "<td>" . $row['genre'] . "</td>";
        echo "<td>" . $row['release_year'] . "</td>";
        echo "<td>" . $row['platform'] . "</td>";
        echo "<td class='rating'>" . $row['rating'] . " / 10</td>";
        echo "</tr>";
      }

      echo "</table>";

      // Display total number of games
      echo "<div class='stats'>";
      echo "<p><strong>📊 Total games in library: " . mysqli_num_rows($result) . "</strong></p>";
      echo "</div>";
    } else {
      echo "<p>No games found in the database.</p>";
    }
  } else {
    echo "<div class='error'>Error executing query: " . mysqli_error($conn) . "</div>";
  }

  // Close the database connection
  mysqli_close($conn);
  ?>

</body>

</html>