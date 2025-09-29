    </main>
    
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Smartbike</h3>
                <p>Votre partenaire de mobilité urbaine durable. Nous concevons des vélos électriques innovants pour transformer vos déplacements.</p>
                <div class="social-links">
                    <a href="#" title="Facebook">📘</a>
                    <a href="#" title="Twitter">🐦</a>
                    <a href="#" title="Instagram">📷</a>
                    <a href="#" title="LinkedIn">💼</a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Navigation</h4>
                <ul class="footer-links">
                    <li><a href="?page=accueil">Accueil</a></li>
                    <li><a href="?page=produits">Nos Vélos</a></li>
                    <li><a href="?page=contact">Contact</a></li>
                    <li><a href="?page=commander">Commander</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contact</h4>
                <div class="contact-info">
                    <span>📍</span>
                    <p>EFREI Paris<br>30-32 Avenue de la République<br>94800 Villejuif</p>
                </div>
                <div class="contact-info">
                    <span>📞</span>
                    <p>01 46 78 12 34</p>
                </div>
                <div class="contact-info">
                    <span>✉️</span>
                    <p>contact@smartbike.fr</p>
                </div>
                <div class="contact-info">
                    <span>🕒</span>
                    <p>Lun-Ven: 9h-18h<br>Sam: 10h-16h</p>
                </div>
            </div>

            <div class="footer-section">
                <h4>Newsletter</h4>
                <p>Abonnez-vous pour recevoir nos offres exclusives !</p>
                <div class="newsletter">
                    <input type="email" placeholder="Votre email">
                    <button type="button">S'abonner</button>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 Smartbike. Tous droits réservés. | 
               <a href="#" style="color: #95a5a6;">Mentions légales</a> | 
               <a href="#" style="color: #95a5a6;">Politique de confidentialité</a> | 
               <a href="#" style="color: #95a5a6;">CGV</a>
            </p>
        </div>
    </footer>

    <script>
        document.querySelector('.newsletter button').addEventListener('click', function() {
            const email = document.querySelector('.newsletter input').value;
            if(email && email.includes('@')) {
                alert('Merci pour votre inscription à notre newsletter !');
                document.querySelector('.newsletter input').value = '';
            } else {
                alert('Veuillez entrer une adresse email valide.');
            }
        });
    </script>
</body>
</html>