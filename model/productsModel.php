<?php
function getLastBikeModel($pdo) {
    $sql = "SELECT * FROM velos ORDER BY id";
    return $pdo->query($sql)->fetch();
}

function getAllBikesModel($pdo) {
    $sql = "SELECT * FROM velos";
    return $pdo->query($sql)->fetchAll();
}

function getBikeByIdModel($pdo, $id) {
    $sql = "SELECT * FROM velos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addOrderModel($pdo, $data) {
    $sql = "INSERT INTO commandes (velo_id, nom, prenom, email, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['velo'],
        $data['nom'],
        $data['prenom'], 
        $data['email'],
        $data['message'] ?? ''
    ]);
}
?>