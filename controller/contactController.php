<?php
require_once 'model/contactModel.php';

function handleContactForm() {
    global $pdo;
    if(!empty($_POST['nom']) && !empty($_POST['email'])) {
        $success = addContactModel($pdo, $_POST);
        if($success) {
            header('Location: ?page=contact&success=1');
            exit;
        }
    }
}
?>