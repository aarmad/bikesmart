<?php
require_once 'model/productsModel.php';

function getLastBike() {
    global $pdo;
    return getLastBikeModel($pdo);
}

function getAllBikes() {
    global $pdo;
    return getAllBikesModel($pdo);
}

function getBikeById($id) {
    global $pdo;
    return getBikeByIdModel($pdo, $id);
}

function handleOrder() {
    global $pdo;
    if(!empty($_POST['velo']) && !empty($_POST['nom']) && !empty($_POST['email'])) {
        return addOrderModel($pdo, $_POST);
    }
    return false;
}
?>