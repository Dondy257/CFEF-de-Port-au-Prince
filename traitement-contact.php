<?php
   if ($_SEVER["REQUEST_METHOD"] == "POST") {
     $nom = htmlspecialchars(trim($_POST["nom"]));
     $prenom = htmlspecialchars(trim($_POST["prenom"]));
     $email = htmlspecialchars(trim($_POST["email"]));
     $phone = htmlspecialchars(trim($_POST["phone"]));
     $message = htmlspecialchars(trim($_POST["message"]));
     
     if (empty($nom) || empty($prenom) || empty($email) || empty($phone) || empty($message)) {
       echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires"]);
       exit;
     }
     
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       echo json_encode(["status" => "error", "message" => "L'adresse mail n'est pas valide."]);
       exit;
     }
     
     $to = "donsleyestanus123@gmail.com";
     $subject = "[NOUVEAU MESSAGE] de la part de $nom";
     $headers = "From: $email\r\n";
     $headers .= "Reply-To: $email\r\n";
     $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
     
     $body = "Nom : $nom $prenom\n";
     $body .= "Telephone : $phone\n";
     $body .= "E-mail : $email\n";
     $body .= "Message : \n$message\n";
     
     if (mail($to, $subject, $body, $headers)) {
           echo json_encode(["status" => "succes", "message" => "Votre message a bien ete envoye !"]);
     } else {
           echo json_encode(["status" => "error", "message" => "Il y a eu une erreur..."]);
     }
   } else {
         echo json_encode(["status" => "succes", "message" => " Methode non autorisee !"]);
   }
?>