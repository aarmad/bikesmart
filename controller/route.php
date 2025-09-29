<?php
require_once 'model/bdd.php';

$page = $_GET['page'] ?? 'accueil';

switch($page) {
    case 'accueil':
        require_once 'controller/productsController.php';
        $lastBike = getLastBike();
        require_once 'view/accueil.php';
        break;
        
    case 'produits':
        require_once 'controller/productsController.php';
        $bikes = getAllBikes();
        require_once 'view/products.php';
        break;
        
    case 'produit':
        require_once 'controller/productsController.php';
        if(isset($_GET['id'])) {
            $bike = getBikeById($_GET['id']);
            require_once 'view/product-detail.php';
        } else {
            header('Location: ?page=produits');
        }
        break;
        
    case 'contact':
        if($_POST) {
            require_once 'controller/contactController.php';
            handleContactForm();
        }
        require_once 'view/contact.php';
        break;
        
    case 'commander':
        require_once 'controller/productsController.php';
        if($_POST) {
            $success = handleOrder();
            if($success) {
                header('Location: ?page=commander&success=1');
                exit;
            }
        }
        $bikes = getAllBikes();
        require_once 'view/commander.php';
        break;
        
    default:
        require_once 'view/accueil.php';
}
?>