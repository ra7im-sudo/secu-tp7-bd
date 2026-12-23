-- creation de la base et de la table (voir ch5, slide 48)
CREATE DATABASE IF NOT EXISTS db_persons;
USE db_persons;
CREATE TABLE IF NOT EXISTS person (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);
-- quelques lignes pour tester (voir ch5, slide 49)
INSERT INTO person (nom, prenom, points) VALUES
('nom1','prenom1',5), ('nom2','prenom2',10), ('nom3','prenom3',15);
