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

        <div class="navbar-menu is-active">
          <div class="navbar-end">
            <div class="navbar-item">
              <a class="button is-primary" href="login.php">Login</a>
            </div>
          </div>
        </div>
      </nav>
    </div>

    <div class="container">
      <div class="columns is-centered">
        <div class="column is-half">
          <div class="box">
            <h2 class="title is-4">Login</h2>

            <?php if (isset($_GET["error"])) { ?>
              <div class="notification is-danger">
                <?php echo htmlspecialchars($_GET["error"]); ?>
              </div>
            <?php } ?>

            <form action="login_act.php" method="post">
              <div class="field">
                <label class="label" for="username">Username</label>
                <div class="control">
                  <input class="input" id="username" name="username" type="text" required autocomplete="username">
                </div>
              </div>

              <div class="field">
                <label class="label" for="password">Password</label>
                <div class="control">
                  <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
                </div>
              </div>

              <button class="button is-primary" type="submit">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
