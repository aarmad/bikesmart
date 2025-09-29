<?php include 'view/header.php'; ?>

<section class="hero">
    <h1>Découvrez notre nouveau vélo <?= $lastBike['nom'] ?> !</h1>
    <img src="view/images/<?= $lastBike['image'] ?>" alt="<?= $lastBike['nom'] ?>">
    <p><?= $lastBike['description'] ?></p>
    <a href="?page=produits" class="btn-cta">Voir tous nos vélos</a>
</section>

<?php include 'view/footer.php'; ?>