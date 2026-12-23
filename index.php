<?php
// configuration de la connexion (voir ch5, slide 80-81)
$dsn = "mysql:host=localhost;dbname=db_persons;port=3306";
// instance de la classe PDO avec user root et mot de passe vide (voir ch5, slide 82)
$pdo = new PDO($dsn, "root", "");
// construction de la requete (voir ch5, slide 83)
$stmt = $pdo->query("SELECT * FROM person ORDER BY id");
$total = 0; // somme des points
$nb = 0;    // nombre de lignes
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Liste des personnes</h2>
    <table>
        <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th></tr>
        <?php
        // affichage des resultats dans un tableau HTML (voir ch5, slide 84-85)
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $total += $row["points"];
            $nb++;
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . htmlspecialchars($row["nom"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["prenom"]) . "</td>";
            echo "<td>" . $row["points"] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <div class="total">
        <span><?php echo $nb; ?> ligne(s)</span>
        <span>Total point(s)= <?php echo $total; ?></span>
    </div>
    <!-- les boutons -->
    <div class="boutons">
        <a class="btn console" href="dataJson.php">Console Tableau</a>
        <a class="btn supprimer" href="formDelete.php">Supprimer</a>
        <a class="btn modifier" href="formUpdate.php">Modifier</a>
        <a class="btn ajouter" href="formAdd.php">Ajouter</a>
    </div>
</div>
</body>
</html>
