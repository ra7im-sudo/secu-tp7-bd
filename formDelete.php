<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Supprimer une personne</h2>
    <!-- le formulaire envoie les donnees vers deletePerson.php en POST (voir ch5, slide 101-103) -->
    <form action="deletePerson.php" method="POST">
        <label for="form_id">id:</label>
        <input type="number" name="valId" id="form_id"  required>
        <div class="boutons">
            <a class="btn annuler" href="index.php">Annuler</a>
            <button class="btn supprimer" type="submit">Supprimer</button>
        </div>
    </form>
</div>
</body>
</html>
