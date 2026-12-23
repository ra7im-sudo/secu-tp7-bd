<?php
// modification d'une personne selon son id
// verification de la methode avec $_SERVER (voir ch6, slide 77)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // recuperation des valeurs du formulaire avec $_POST (voir ch6, slide 91 et ch5, slide 99)
    $id = $_POST["valId"];
    $nom = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

    // configuration de la connexion (voir ch5, slide 80-81)
    $dsn = "mysql:host=localhost;dbname=db_persons;port=3306";
    // instance de la classe PDO avec user root et mot de passe vide (voir ch5, slide 82)
    $pdo = new PDO($dsn, "root", "");

    // requete parametree pour la mise a jour (voir ch5, slide 99)
    $stmt = $pdo->prepare("UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id");
    // execution de la requete (voir ch5, slide 99)
    $stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points, "id" => $id]);
}
// redirection vers la liste (voir ch5, slide 93)
header("Location: index.php");
exit();
?>
