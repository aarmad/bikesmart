<?php
function addContactModel($pdo, $data) {
    $sql = "INSERT INTO contacts (nom, prenom, email, message) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['nom'], 
        $data['prenom'], 
        $data['email'], 
        $data['message']
    ]);
}
?>