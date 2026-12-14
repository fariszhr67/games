<?php
include "config.php";

$success = "";

if (isset($_GET["added"])) {
    $success = "Game added successfully.";
}

$result = mysqli_query($conn, "SELECT * FROM games ORDER BY gameID DESC");
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Game Center</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
  </head>

  <body>
    <div class="block">
      <div class="has-text-centered">
        <h1 class="is-size-1 has-background-primary has-text-black is-inline-block">Game Center</h1>
      </div>
    </div>

    <div class="block">
      <nav class="navbar has-shadow is-primary">
        <div class="navbar-brand">
          <div class="navbar-item">
            <a href="index.php" class="button is-primary">Home</a>
          </div>
        </div>
        
            <div class="navbar-item">
              <a class="button is-primary" href="login.php">Login</a>
            </div>
          </div>
        </div>
      </nav>
    </div>

    <div class="container">
      <?php if ($success !== "") { ?>
        <div class="notification is-success"><?php echo htmlspecialchars($success); ?></div>
      <?php } ?>

      <div class="table-container">
        <table class="table is-bordered is-striped is-fullwidth">
          <thead class="has-background-primary">
            <tr>
              <th>NAME</th>
              <th>DESCRIPTION</th>
              <th>GENRE</th>
              <th>RELEASE DATE</th>
            </tr>
          </thead>

          <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?php echo htmlspecialchars($row["gameName"]); ?></td>
                <td><?php echo htmlspecialchars($row["description"] ?? ""); ?></td>
                <td><?php echo htmlspecialchars($row["genre"]); ?></td>
                <td><?php echo htmlspecialchars($row["releaseDate"] ?? ""); ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </body>
</html>
