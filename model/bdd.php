<?php
$host = 'localhost';
$dbname = 'smartbike';
$user = 'root';
$password = '1234';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
} catch(PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}
?>