<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Ajouter une personne</h2>
    <!-- le formulaire envoie les donnees vers addPerson.php en POST (voir ch5, slide 90) -->
    <form action="addPerson.php" method="POST">
        <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" maxlength="20" required>
        <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
        <label for="form_points">Points:</label>
        <input type="number" name="valPoints" id="form_points" step="any" required>
        <div class="boutons">
            <a class="btn annuler" href="index.php">Annuler</a>
            <button class="btn ajouter" type="submit">Ajouter</button>
        </div>
    </form>
</div>
</body>
</html>
