<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Modifier une personne</h2>
    <!-- le formulaire envoie les donnees vers updatePerson.php en POST (voir ch5, slide 98) -->
    <form action="updatePerson.php" method="POST">
        <label for="form_id">id:</label>
        <input type="number" name="valId" id="form_id"  required>
        <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" maxlength="20" required>
        <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
        <label for="form_points">Points:</label>
        <input type="number" name="valPoints" id="form_points" step="any" required>
        <div class="boutons">
            <a class="btn annuler" href="index.php">Annuler</a>
            <button class="btn modifier" type="submit">Modifier</button>
        </div>
    </form>
</div>
</body>
</html>
