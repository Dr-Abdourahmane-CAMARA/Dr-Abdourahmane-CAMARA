<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "â ï¸ L'adresse email n'est pas valide.";
            exit;
        }

        $to = "rahmane45@gmail.com"; // ta boîte Gmail
        $subject = "ð Nouveau message depuis le site abdourahmane Camara";
        $body = "Nom: $name\nEmail: $email\nMessage:\n$message";

        // adresse d'expéditeur autorisée par LWS
        $from = "no-reply@" . $_SERVER['HTTP_HOST'];

        $headers = "From: $from\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($to, $subject, $body, $headers)) {
            // â Redirection vers la page d'accueil après l'envoi
            header("Location: index.html");
            exit();
        } else {
            echo "â Erreur lors de l'envoi. Veuillez réessayer.";
        }

    } else {
        echo "â ï¸ Veuillez remplir tous les champs obligatoires.";
    }
} else {
    echo "â ï¸ Accès non autorisé (formulaire requis).";
}
?>
