<?php
// template:  project_form.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Manager - Nouveau projet</title>
</head>
<body>
<section class="container">
    <h2>Créer un nouveau projet</h2>

    <form action="index.php?action=new_project" method="POST">
        
        <div class="form-group">
            <label for="name">Nom du projet :</label>
            <input type="text" id="name" name="name" required placeholder="Nom">
        </div>

        <div class="form-group">
            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="5" placeholder="Description"></textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Enregistrer le projet</button>
            <a href="index.php?action=projects" class="btn btn-secondary">Annuler</a>
        </div>
        
    </form>
</section>
</body>
</html>