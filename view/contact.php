<?php include 'header.php'; ?>

<section class="contact">
    <h1>Contactez-nous</h1>
    
    <?php if(isset($_GET['success'])): ?>
        <div class="success">Message envoyé avec succès !</div>
    <?php endif; ?>
    
    <div class="contact-container">
        <form method="POST" class="contact-form">
            <input type="text" name="nom" placeholder="Nom" required>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="email" name="email" placeholder="Email" required>
            <textarea name="message" placeholder="Votre message" rows="5" required></textarea>
            <button type="submit">Envoyer</button>
        </form>
        
        <div class="company-info">
            <h2>Smartbike</h2>
            <p><strong>Adresse :</strong><br>EFREI Paris<br>30-32 Avenue de la République<br>94800 Villejuif</p>
            <p><strong>Téléphone :</strong> 01 46 78 12 34</p>
            <p><strong>Email :</strong> contact@smartbike.fr</p>
            <p><strong>Horaires :</strong><br>Lun-Ven: 9h-18h<br>Sam: 10h-16h</p>
        </div>
    </div>
    
    <div class="map">
        <h2>Nous trouver</h2>
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2625.963685512022!2d2.364829315508935!3d48.84046537928571!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e6720e67e5d6e1%3A0x8e2e57b3d5a3c0a4!2sEFREI%20Paris!5e0!3m2!1sfr!2sfr!4v1620000000000!5m2!1sfr!2sfr" 
            width="100%" 
            height="400" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</section>

<?php include 'footer.php'; ?>