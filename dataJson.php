<?php
// configuration de la connexion (voir ch5, slide 80-81)
$dsn = "mysql:host=localhost;dbname=db_persons;port=3306";
// instance de la classe PDO avec user root et mot de passe vide (voir ch5, slide 82)
$pdo = new PDO($dsn, "root", "");
// construction de la requete (voir ch5, slide 83)
$stmt = $pdo->query("SELECT * FROM person ORDER BY id");

// on met toutes les lignes dans un tableau PHP (voir ch5, slide 84)
$data = array();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data[] = $row;
}

// conversion en JSON avec json_encode (voir ch6, slide 131-132)
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_HEX_TAG);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Données JSON</h2>
    <pre><?php echo htmlspecialchars($json); ?></pre>
    <div class="boutons">
        <a class="btn annuler" href="index.php">Retour</a>
    </div>
</div>
<script>
    // affichage aussi dans la console du navigateur (F12)
    console.table(<?php echo $json; ?>);
</script>
</body>
</html>
