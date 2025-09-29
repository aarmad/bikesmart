<?php include 'header.php'; ?>

<section class="product-detail">
    <?php if($bike): ?>
        <h1><?= $bike['nom'] ?></h1>
        <div class="product-detail-content">
            <img src="view/images/<?= $bike['image'] ?>" alt="<?= $bike['nom'] ?>">
            <div class="product-info">
                <p class="price">Prix : <?= $bike['prix'] ?>€</p>
                <p class="description"><?= $bike['description'] ?></p>
                <a href="?page=commander&velo=<?= $bike['id'] ?>" class="btn-commander">Commander</a>
            </div>
        </div>
    <?php else: ?>
        <p>Vélo non trouvé.</p>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>