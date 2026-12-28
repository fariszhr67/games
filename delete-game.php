<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Delete Game | GameStore</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@600;700&family=Inter:wght@400;600&display=swap">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin"><aside class="side menu"><span class="logo"><i class="fa-solid fa-gamepad"></i> GameStore</span><ul class="menu-list">
<li><a href="dashboard.php"><i class="fa-solid fa-gauge mr-2"></i>Dashboard</a></li><li><a href="add-game.php"><i class="fa-solid fa-plus mr-2"></i>Add Game</a></li>
</ul></aside>
<main class="section"><h1 class="title">Dashboard</h1><div class="box stat"><p>Total games</p><p class="title is-1">4</p></div>
<h2 class="title is-4">Recent games</h2><div class="columns is-multiline"><div class="column is-3-desktop is-6-tablet"><div class="box"><p>Resident Evil 4</p></div></div><div class="column is-3-desktop is-6-tablet"><div class="box"><p>Red Dead Redemption 2</p></div></div><div class="column is-3-desktop is-6-tablet"><div class="box"><p>Grand Theft Auto V</p></div></div><div class="column is-3-desktop is-6-tablet"><div class="box"><p>Minecraft</p></div></div></div>
<div class="level is-mobile"><h2 class="title is-4 mb-0">Game catalogue</h2><a class="button is-primary" href="add-game.php">Add New Game</a></div>
<div class="table-container box"><table class="table is-fullwidth is-hoverable"><thead><tr><th>ID</th><th>Game</th><th>Genre</th><th>Platform</th><th>Price</th><th>Released</th><th>Actions</th></tr></thead><tbody><tr><td>1</td><td>Grand Theft Auto V</td><td>Action</td><td>PC</td><td>RM 59.90</td><td>17 Sep 2013</td><td class="actions"><a class="button is-small is-info" href="edit-game.php">Edit</a> <a class="button is-small is-danger" href="delete-game.php">Delete</a></td></tr><tr><td>2</td><td>Red Dead Redemption 2</td><td>Adventure</td><td>PC</td><td>RM 99.90</td><td>26 Oct 2018</td><td class="actions"><a class="button is-small is-info" href="edit-game.php">Edit</a> <a class="button is-small is-danger" href="delete-game.php">Delete</a></td></tr><tr><td>3</td><td>Minecraft</td><td>Sandbox</td><td>PC</td><td>RM 89.00</td><td>18 Nov 2011</td><td class="actions"><a class="button is-small is-info" href="edit-game.php">Edit</a> <a class="button is-small is-danger" href="delete-game.php">Delete</a></td></tr><tr><td>4</td><td>Resident Evil 4</td><td>Horror</td><td>PC</td><td>RM 129.00</td><td>24 Mar 2023</td><td class="actions"><a class="button is-small is-info" href="edit-game.php">Edit</a> <a class="button is-small is-danger" href="delete-game.php">Delete</a></td></tr></tbody></table></div><div class="modal is-active" role="dialog" aria-modal="true" aria-labelledby="del"><a class="modal-background" href="dashboard.php" aria-label="Close"></a>
<div class="modal-card"><header class="modal-card-head"><p class="modal-card-title" id="del">Delete Grand Theft Auto V?</p></header><section class="modal-card-body">This removes the game from the catalogue. It can’t be undone.</section>
<footer class="modal-card-foot buttons"><button type="button" class="button is-danger">Delete Game</button><a class="button" href="dashboard.php">Cancel</a></footer></div></div></main></div>
</body>
</html>
