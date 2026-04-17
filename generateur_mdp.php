<?php

$mot_de_passe = "Cracotte07!";
$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
echo "<strong>" . $hash . "</strong>";
?>