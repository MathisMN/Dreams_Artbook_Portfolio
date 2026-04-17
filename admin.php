<?php
session_start();
include 'db.php';


if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}


$sql = "SELECT * FROM messages ORDER BY id DESC";
$req = $pdo->query($sql);
$messages = $req->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Simplifié</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #1a1a1a;
            color: #ffffff;   
            padding: 20px;
            margin: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #444;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        h1 { margin: 0; }

        a.logout {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        /* Le tableau */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #2c2c2c;
        }

        th, td {
            border: 1px solid #444;
            padding: 15px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #333;
            color: #ddd;
        }

        tr:nth-child(even) {
            background-color: #323232;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>🛠️ Espace Admin</h1>
        <a href="logout.php" class="logout">Déconnexion</a>
    </div>

    <p>Il y a <strong><?php echo count($messages); ?></strong> message(s) enregistré(s).</p>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">ID</th>
                <th style="width: 200px;">Qui ?</th>
                <th>Sujet & Message</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($messages as $msg): ?>
            <tr>
                <td>#<?php echo $msg['id']; ?></td>
                <td>
                    <strong><?php echo htmlspecialchars($msg['nom']); ?></strong><br>
                    <small style="color: #aaa;"><?php echo htmlspecialchars($msg['email']); ?></small>
                </td>
                <td>
                    <strong style="color: #4ade80;"><?php echo htmlspecialchars($msg['objet']); ?></strong><br><br>
                    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>