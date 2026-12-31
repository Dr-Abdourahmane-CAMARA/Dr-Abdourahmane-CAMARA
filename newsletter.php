<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);

    $to = "rahmane45@gmail.com"; // remplace par ton vrai email
    $subject = "Nouvelle inscription newsletter";
    $body = "Nouvel abonné à la newsletter: $email";

    $headers = "From: no-reply@tonsite.com";

    if (mail($to, $subject, $body, $headers)) {
        echo "Merci, vous êtes bien inscrit à la newsletter.";
    } else {
        echo "Erreur lors de l'inscription. Veuillez réessayer.";
    }
}
?>
