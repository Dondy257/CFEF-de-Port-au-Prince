<?php
require_once('include.php');

if (isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

$err_pseudo = $err_password = '';

if (!empty($_POST)) {
    extract($_POST);

    if (isset($_POST['connexion'])) {
        [$err_pseudo, $err_password] = $_Connexion->verification_connexion($pseudo, $password);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Connexion</title>
    <?php 
    require_once('_head/meta.php');
    require_once('_head/link.php');
    require_once('_head/script.php');
    ?>
</head>
<body>
    <?php require_once('_menu/menu.php'); ?>

<div class="container-connexion">
  <h1 class="h1-connexion">Connexion</h1>
  <form class="form-connexion" action="" method="POST">

    <div class="group-connexion">
      <?php if (!empty($err_pseudo)) { echo '<div class="error-connexion">' . $err_pseudo . '</div>'; } ?>
      <label class="label-connexion">Pseudo</label>
      <input class="input-connexion" type="text" name="pseudo" value="<?= htmlspecialchars($pseudo ?? '') ?>" placeholder="Pseudo" />
    </div>

    <div class="group-connexion">
      <?php if (!empty($err_password)) { echo '<div class="error-connexion">' . $err_password . '</div>'; } ?>
      <label class="label-connexion">Mot de passe</label>
      <input class="input-connexion" type="password" name="password" placeholder="Mot de passe" />
    </div>

    <div class="group-connexion">
      <button type="submit" class="button-connexion" name="connexion">Se connecter</button>
    </div>

  </form>
</div>

    <?php require_once('_footer/footer.php'); ?>
</body>
</html>