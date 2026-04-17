<?php
// 1. On se connecte à la base de données
include 'db.php';

// 2. On vérifie si le formulaire a bien été envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- SÉCURITÉ N°1 : Nettoyage des données (Faille XSS) ---
    // htmlspecialchars() transforme les chevrons < et > en code inoffensif.
    // Ça empêche un pirate d'injecter du Javascript dans ton site.
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $objet = htmlspecialchars($_POST['objet']);
    $message = htmlspecialchars($_POST['message']);

    // 3. On vérifie que les champs ne sont pas vides
    if (!empty($nom) && !empty($email) && !empty($objet) && !empty($message)) {

        // --- SÉCURITÉ N°2 : Requêtes préparées (Injection SQL) ---
        // Au lieu de coller les variables directement, on met des "?"
        // La base de données va analyser la requête AVANT d'insérer les données.
        // C'est la protection ultime contre le piratage de base de données.
        
        $sql = "INSERT INTO messages (nom, email, objet, message) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        // On exécute l'insertion
        $stmt->execute([$nom, $email, $objet, $message]);

        // 4. Succès ! On redirige vers l'accueil avec un petit code succès
        header("Location: index.php?success=1#contact");
        exit();

    } else {
        // Si un champ est vide
        header("Location: index.php?error=empty#contact");
        exit();
    }
} else {
    // Si quelqu'un essaie d'ouvrir ce fichier sans passer par le formulaire
    header("Location: index.php");
    exit();
}
?>