<?php
session_start();

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit;
}

include "config.php";

$gamesResult = mysqli_query(
    $conn,
    "SELECT gameID, gameName, genre, releaseDate
     FROM games
     ORDER BY gameID DESC"
);

if (!$gamesResult) {
    http_response_code(500);
    exit("Unable to load games.");
}

$gameCount = mysqli_num_rows($gamesResult);
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Game Center</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
  </head>

  <body>
    <section class="section">
      <div class="container">
        <div class="level">
          <div class="level-left">
            <div>
              <h1 class="title">Admin Dashboard</h1>
              <p class="subtitle">Welcome, <?php echo htmlspecialchars($_SESSION["username"] ?? "Admin"); ?></p>
            </div>
          </div>
          <div class="level-right">
            <div class="buttons">
              <a class="button is-light" href="index.php">View Game Center</a>
              <a class="button is-danger is-light" href="logout.php">Log Out</a>
            </div>
          </div>
        </div>

        <div class="columns">
          <div class="column is-one-quarter">
            <div class="box">
              <p class="heading">Games</p>
              <p class="title"><?php echo $gameCount; ?></p>
            </div>
          </div>
          <div class="column is-one-quarter">
            <a class="button is-primary is-fullwidth" href="add_games.php">Add Game</a>
          </div>
        </div>

        <div class="box">
          <h2 class="title is-4">Games</h2>
          <div class="table-container">
            <table class="table is-striped is-fullwidth">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Genre</th>
                  <th>Release Date</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($gameCount === 0) { ?>
                  <tr>
                    <td colspan="3">No games have been added yet.</td>
                  </tr>
                <?php } else { ?>
                  <?php while ($game = mysqli_fetch_assoc($gamesResult)) { ?>
                    <tr>
                      <td><?php echo htmlspecialchars($game["gameName"]); ?></td>
                      <td><?php echo htmlspecialchars($game["genre"]); ?></td>
                      <td><?php echo htmlspecialchars($game["releaseDate"] ?? ""); ?></td>
                    </tr>
                  <?php } ?>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </body>
</html>