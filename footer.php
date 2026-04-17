<!-- Footer -->
    <section id="contact" class="contact">
    <footer class="footer">
        <div class="container">

            <h3 class="contact-title">Me contacter ?</h3>

        <form action="traitement_contact.php" method="POST" class="contact-form">
            <div class="form-group">
                <label for="name">Nom</label>
                <input type="text" id="name" name="nom" required placeholder="Votre nom">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="votre@email.com">
            </div>
            <div class="form-group">
                <label for="subject">Objet</label>
                <input type="text" id="subject" name="objet" required placeholder="Sujet du message">
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required placeholder="Votre message..."></textarea>
            </div>
            <button type="submit" class="submit-btn">Envoyer le message</button>
        </form>

        <?php 
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success">
                    <span class="icon">✨</span>
                    <span>Message bien reçu ! Je vous répondrai très vite.</span>
                  </div>';
        }
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-error">
                    <span class="icon">⚠️</span>
                    <span>Oups ! N\'oubliez pas de remplir tous les champs.</span>
                  </div>';
        }
        ?>

            <div class="social-links">
                <a href="https://www.instagram.com/dreams_artbook/" target="_blank" class="social-link">Instagram</a>
                <a href="https://www.tiktok.com/@dreams_artbook" target="_blank" class="social-link">TikTok</a>
            </div>
            <p class="copyright">&copy; 2025 Dreams_artbook. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    </section>

    <script>
        const messageInterdit = "Non désolé, vous n'êtes pas autorisé 🔒";
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            alert(messageInterdit);
        });
        document.onkeydown = function(e) {
            if (
                e.keyCode == 123 ||
                (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) ||
                (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) ||
                (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0))
            ) {
                alert(messageInterdit);
                return false;
            }
        }
    </script>

</body>
</html>