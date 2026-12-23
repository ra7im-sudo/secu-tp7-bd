<?php
// ajout d'une personne
// verification de la methode avec $_SERVER (voir ch6, slide 77)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // recuperation des valeurs du formulaire avec $_POST (voir ch6, slide 91 et ch5, slide 91)
    $nom = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

    // configuration de la connexion (voir ch5, slide 80-81)
    $dsn = "mysql:host=localhost;dbname=db_persons;port=3306";
    // instance de la classe PDO avec user root et mot de passe vide (voir ch5, slide 82)
    $pdo = new PDO($dsn, "root", "");

    // requete parametree pour la insertion (voir ch5, slide 91)
    $stmt = $pdo->prepare("INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)");
    // execution de la requete (voir ch5, slide 91)
    $stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points]);
}
// redirection vers la liste (voir ch5, slide 93)
header("Location: index.php");
exit();
?>
