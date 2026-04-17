<?php
include 'db.php';
include 'header.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM projets WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $projet = $stmt->fetch();
}
?>

<?php if (!$projet): ?>
    <div class="container" style="padding-top: 150px; text-align: center;">
        <h2>Projet introuvable</h2>
        <a href="index.php" class="cta-button">Retour</a>
    </div>
<?php else: ?>

    <section class="project-detail">
        <div class="container">
            <a href="index.php#portfolio" class="back-link">← Retour</a>
            
            <div class="detail-content">
                <div class="detail-image-box">
                    <img src="./images/<?php echo $projet['image']; ?>" alt="<?php echo $projet['titre']; ?>">
                </div>
                
                <div class="detail-text-box">
                    <h1 class="detail-title"><?php echo $projet['titre']; ?></h1><br>
                    <p class="detail-description"><?php echo $projet['description']; ?></p>
                    <p class="detail-long-text">
                        <br>Merci d'avoir consacré du temps sur ce projet.
                    </p>
                </div>
            </div>
        </div>
    </section>

<?php endif; ?>

<?php include 'footer.php'; ?>