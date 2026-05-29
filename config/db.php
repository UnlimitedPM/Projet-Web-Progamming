<?php
// config/db.php

// 1. Informations de connexion à la base de données
$host     = '127.0.0.1';      // Ou 'localhost'
$db_name  = 'webshop_db';     // Le nom de la BDD créée dans le script SQL
$username = 'root';           // Ton utilisateur MySQL (par défaut 'root' sur XAMPP/WAMP)
$password = '';               // Ton mot de passe MySQL (par défaut vide sur XAMPP/WAMP)
$charset  = 'utf8mb4';        // Indispensable pour supporter les caractères spéciaux (ä, ö, ü)

// 2. Options de configuration de PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Active les alertes en cas d'erreur SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retourne les données sous forme de tableau associatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Utilise les vraies requêtes préparées pour la sécurité
];

// 3. Tentative de connexion via PDO
$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    // Optionnel pour le développement : décommenter la ligne suivante pour tester
    // echo "Connexion réussie à la base de données !"; 
} catch (PDOException $e) {
    // En production, on ne montre pas $e->getMessage() pour éviter de divulguer des infos sensibles.
    // Mais pour ton projet étudiant, c'est très utile pour débugger les erreurs.
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}