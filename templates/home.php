<?php
//template : home.php
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Project Manager</title>
  </head>
  <body>
    <h1>Bonjour ! Bienvenue sur le gestionnaire de projets</h1>
    <br>
    <h2>Sur quels projets travaille-t-on aujourd'hui ?</h2>
    <ul>
        <?php
        foreach ($projects as $project)
        {
            echo '<li><a href="index.php?action=project&id='.$project->id.'">'.$project->name.'</a></li>';
        }
        ?>
    </ul>
    <p><a href="index.php?action=tasks">Voir toutes les tâches</a></p>
    <button><a href="index.php?action=new_project">Nouveau projet</a></button>
  </body>
</html>