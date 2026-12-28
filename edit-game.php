<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Game | GameStore</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@600;700&family=Inter:wght@400;600&display=swap">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin"><aside class="side menu"><span class="logo"><i class="fa-solid fa-gamepad"></i> GameStore</span><ul class="menu-list">
<li><a href="dashboard.php"><i class="fa-solid fa-gauge mr-2"></i>Dashboard</a></li><li><a href="add-game.php"><i class="fa-solid fa-plus mr-2"></i>Add Game</a></li>
</ul></aside>
<main class="section"><h1 class="title">Edit game</h1><form class="box"><div class="columns is-multiline"><div class="column is-6"><div class="field"><label class="label" for="gameName">Game name</label><input class="input" id="gameName" name="gameName" value="Grand Theft Auto V"></div></div><div class="column is-6"><div class="field"><label class="label" for="genre">Genre</label><div class="control"><div class="select is-fullwidth"><select id="genre" name="genre"><option selected>Action</option><option>Adventure</option><option>Horror</option><option>Sandbox</option></select></div></div></div></div><div class="column is-6"><div class="field"><label class="label" for="platform">Platform</label><div class="control"><div class="select is-fullwidth"><select id="platform" name="platform"><option selected>PC</option><option>PlayStation</option><option>Xbox</option><option>Mobile</option></select></div></div></div></div><div class="column is-6"><div class="field"><label class="label" for="price">Price (RM)</label><input class="input" id="price" name="price" type="number" step="0.01" min="0" value="59.90"></div></div><div class="column is-6"><div class="field"><label class="label" for="releaseDate">Release date</label><input class="input" id="releaseDate" name="releaseDate" type="date" value="2013-09-17"></div></div></div>

<div class="field"><label class="label" for="description">Game description</label><textarea class="textarea" id="description" name="description">Open world action adventure game</textarea></div>
<div class="buttons"><button type="button" class="button is-primary">Update Game</button><a class="button" href="dashboard.php">Cancel</a></div></form></main></div>
</body>
</html>
