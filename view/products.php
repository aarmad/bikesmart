<?php include 'header.php'; ?>

<section class="products">
    <h1>Nos Vélos</h1>
    
    <div class="products-grid">
        <?php foreach($bikes as $bike): ?>
        <div class="product-card">
            <img src="view/images/<?= $bike['image'] ?>" alt="<?= $bike['nom'] ?>">
            <h3><?= $bike['nom'] ?></h3>
            <p class="price"><?= $bike['prix'] ?>€</p>
            <p class="description"><?= substr($bike['description'], 0, 100) ?>...</p>
            <div class="product-actions">
                <a href="?page=commander&velo=<?= $bike['id'] ?>" class="btn-commander">Commander</a>
                <a href="?page=produit&id=<?= $bike['id'] ?>" class="btn-info">Plus d'infos</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'footer.php'; ?>