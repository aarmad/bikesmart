<?php include 'header.php'; ?>

<section class="commander">
    <h1>Commander un vélo</h1>
    
    <?php if(isset($_GET['success'])): ?>
        <div class="success">Commande envoyée avec succès !</div>
    <?php endif; ?>
    
    <form method="POST" class="commander-form">
        <div class="form-group">
            <label for="velo">Sélectionnez un vélo :</label>
            <select name="velo" id="velo" required>
                <option value="">Choisissez un vélo</option>
                <?php foreach($bikes as $bike): ?>
                    <option value="<?= $bike['id'] ?>" 
                        <?= (isset($_GET['velo']) && $_GET['velo'] == $bike['id']) ? 'selected' : '' ?>>
                        <?= $bike['nom'] ?> - <?= $bike['prix'] ?>€
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <input type="text" name="nom" placeholder="Nom" value="<?= $_POST['nom'] ?? '' ?>" required>
        </div>
        
        <div class="form-group">
            <input type="text" name="prenom" placeholder="Prénom" value="<?= $_POST['prenom'] ?? '' ?>" required>
        </div>
        
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" value="<?= $_POST['email'] ?? '' ?>" required>
        </div>
        
        <div class="form-group">
            <textarea name="message" placeholder="Message (optionnel)" rows="5"><?= $_POST['message'] ?? '' ?></textarea>
        </div>
        
        <button type="submit">Envoyer la commande</button>
    </form>
</section>

<?php include 'footer.php'; ?>