<?php 
include 'db.php';

include 'header.php'; 
?>   
   <!-- Section Aceuil -->
    <section id="accueil" class="hero">
    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-title">
                Où l'<span class="text-gradient">imaginaire</span> prend vie
            </h1>
            <p class="hero-subtitle">Artiste digital · New french graphiste · Influenceur Web</p>
            <a href="#portfolio" class="cta-button">Découvrir l'univers</a>
        </div>
        
        <div class="hero-profile">
            <div class="profile-image-container">
                <div class="profile-image">
                    <img src="./images/PP_Dreams.png" alt="Dreams_artbook" class="profile-photo">
                </div>
                <div class="profile-decoration">
                    <div class="decoration-circle"></div>
                    <div class="decoration-dots"></div>
                </div>
            </div>
        </div>
    </div>
    </section>

    <!-- Section Portfolio -->
    <section id="portfolio" class="portfolio">
        <div class="container">
            <h2 class="section-title">Créations Récentes</h2>
            <div class="portfolio-grid">

                <?php
                if (isset($pdo)) {
                    $sql = "SELECT * FROM projets";
                    $requete = $pdo->query($sql);
                    while ($projet = $requete->fetch()) {
                ?>
                        <a href="projet.php?id=<?php echo $projet['id']; ?>" class="portfolio-item">
                            
                            <img src="./images/<?php echo $projet['image']; ?>" alt="<?php echo $projet['titre']; ?>" class="portfolio-image">
                            <div class="item-overlay">
                                <h3><?php echo $projet['titre']; ?></h3>
                                <p><?php echo $projet['description']; ?></p>
                            </div>
                            
                        </a>
                <?php
                    } 
                }
                ?>

            </div>

            <div class="portfolio-more">
                <a href="https://ton-lien-google-drive.com" target="_blank" class="cta-button">Voir plus...</a>
            </div>

        </div>
    </section>

    <!-- Section À propos -->
    <section id="apropos" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2 class="section-title">Dreams_artbook</h2>
                    <p>
                        Je suis un jeune créateur passionné par l'art digital.
                        J’aime mêler couleurs, émotions et univers imaginaires afin de donner vie à des concepts uniques.
                        Mon objectif est de créer une identité visuelle forte et reconnaissable.
                    </p>
                    <div class="stats">
                        <div class="stat">
                            <span class="stat-number">100+</span>
                            <span class="stat-label">Œuvres créées</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">13 ans</span>
                            <span class="stat-label">D'expérience</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">162</span>
                            <span class="stat-label">Follower</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php include 'footer.php'; ?>