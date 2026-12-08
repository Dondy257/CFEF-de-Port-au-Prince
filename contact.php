<?php 
require_once('include.php');



?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contactez-nous</title>
    <?php 
    require_once('_head/meta.php');
    require_once('_head/link.php');
    require_once('_head/script.php');
    ?>
</head>
<body>
    <?php
       require_once('_menu/menu.php');
    ?>

    <div class="container-contact">
        <h1 class="h1-contact">Contactez la Fédération Haïtienne de Tennis de Table</h1>
        
        <div class="section-contact">
            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
       <div class="alert-contact success-contact">
            Votre message a été envoyé avec succès. Merci de nous avoir contactés !
       </div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] == 1): ?>
       <div class="alert-contact error-contact">
    Une erreur est survenue lors de l’envoi du message. Veuillez réessayer plus tard.
  </div>
           <?php endif; ?>
           
            <form action="traitement-contact.php" method="POST" class="form-contact">
                <label for="nom" class="label-contact">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="Votre nom" class="input-contact" required>
                
                <label for="prenom" class="label-contact">Prenom</label>
                <input type="text" name="prenom" id="prenom" class="input-contact" required>

                <label for="email" class="label-contact">E-mail</label>
                <input type="email" name="email" id="email" class="input-contact" required>
                
                <label for="phone" class="label-contact">N* de telephone</label>
                <input type="tel" name="phone" id="phone" class="input-contact" required>

                <label for="message" class="label-contact">Message</label>
                <textarea name="message" id="message" rows="5" placeholder="Votre message" class="textarea-contact" required></textarea>

                <button class="btn-contact">Envoyer</button>
            </form>

            <div class="infos-contact">
                <h2 class="titre-infos-contact">Coordonnées</h2>
                <p class="text-infos-contact"><strong>Email :</strong> contact@fhtt.ht</p>
                <p class="text-infos-contact"><strong>Téléphone :</strong> +509 1234 5678</p>
                <p class="text-infos-contact"><strong>Adresse :</strong> 10 Rue Sportive, Port-au-Prince, Haïti</p>

                <div class="socials-contact">
                    <a href="#" class="social-icon-contact"><img src="assets/icons/facebook.svg" alt="Facebook"></a>
                    <a href="#" class="social-icon-contact"><img src="assets/icons/instagram.svg" alt="Instagram"></a>
                    <a href="#" class="social-icon-contact"><img src="assets/icons/whatsapp.svg" alt="WhatsApp"></a>
                    <a href="#" class="social-icon-contact"><img src="assets/icons/tiktok.svg" alt="TikTok"></a>
                    <a href="#" class="social-icon-contact"><img src="assets/icons/twitter-x.svg" alt="Twitter-x"></a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
      
      document.addEventListener("DOMContentLoaded", function(){
        document.querySelector("boutton").addEventListener("click", function(e) {
          event.preventDefault();
          
          let formData = new FormData();
          formData.append("nom", document.querySelector("#nom").value.trim());
          formData.append("prenom", document.querySelector("#prenom").value.trim());
          formData.append("email", document.querySelector("#email").value.trim());
          formData.append("phone", document.querySelector("#phone").value.trim());
          formData.append("message", document.querySelector("#message").value.trim());
          
          console.log(formData)
          
          fetch("/send_mail.php", {
            method: "POST",
            body: formData,
          })
           .then(response => response.json())
           .then(data => {
             alert(data.message)
           })
        })
      })
      
    </script>

    <?php require_once('_footer/footer.php'); ?>
</body>
</html>