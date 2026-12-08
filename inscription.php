<?php
require_once('include.php');

if (isset($_SESSION['id'])) {
  header("Location:index.php");
  exit;
}
//var_dump($_POST);
if (!empty($_POST)) {
  extract($_POST);
  
  if (isset($_POST['Inscription'])) {
    
    [$err_pseudo, $err_mail, $err_password] = $_Inscription->verification_inscription($pseudo, $mail, $confmail, $password, $confpassword);
    
    
  }
}

?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <title>Inscription</title>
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
    <div class="container-inscription">
  <h1 class="h1-inscription">Inscription</h1>
  <form class="form-inscription" method="POST">

    <div class="group-inscription">
      <?php if(isset($err_pseudo)){echo '<div class="error-inscription">' . $err_pseudo . '</div>';} ?>
      <label class="label-inscription">Pseudo</label>
      <input class="input-inscription" type="text" name="pseudo" value="<?= isset($pseudo) ? $pseudo : '' ?>" placeholder="Pseudo">
    </div>

    <div class="group-inscription">
      <?php if(isset($err_mail)){echo '<div class="error-inscription">' . $err_mail . '</div>';} ?>
      <label class="label-inscription">Mail</label>
      <input class="input-inscription" type="email" name="mail" value="<?= isset($mail) ? $mail : '' ?>" placeholder="Mail">
    </div>

    <div class="group-inscription">
      <label class="label-inscription">Confirmation du mail</label>
      <input class="input-inscription" type="email" name="confmail" value="<?= isset($confmail) ? $confmail : '' ?>" placeholder="Confirmation du mail">
    </div>

    <div class="group-inscription">
      <?php if(isset($err_password)){echo '<div class="error-inscription">' . $err_password . '</div>';} ?>
      <label class="label-inscription">Mot de passe</label>
      <input class="input-inscription" type="password" name="password" value="<?= isset($password) ? $password : '' ?>" placeholder="Mot de passe">
    </div>

    <div class="group-inscription">
      <label class="label-inscription">Confirmation de mot de passe</label>
      <input class="input-inscription" type="password" name="confpassword" value="<?= isset($confpassword) ? $confpassword : '' ?>" placeholder="Confirmation mot de passe">
    </div>

    <div class="group-inscription">
      <button type="submit" class="button-inscription" name="Inscription">Inscription</button>
    </div>

  </form>
</div>
    
    <?php 
    require_once('_footer/footer.php');
    ?>
  </body>
</html>