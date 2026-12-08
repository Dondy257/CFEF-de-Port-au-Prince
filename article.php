<?php
require_once('include.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo "Article invalide.";
  exit;
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM actualites WHERE id = ?";
$stmt = $DB->prepare($query);
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
  echo "Article introuvable.";
  exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <title><?= htmlspecialchars($article['titre']) ?></title>
  <?php 
    require_once('_head/meta.php');
    require_once('_head/link.php');
    require_once('_head/script.php');
  ?>
</head>
<body>
  <?php require_once('_menu/menu.php'); ?>
  <div class="article-container">
  <h1><?= htmlspecialchars($article['titre']) ?></h1>
  <?php if (!empty($article['images'])): ?>
    <img class="article-image" src="<?= htmlspecialchars($article['images']) ?>" alt="Image de l'article">
  <?php endif; ?>
  <div class="article-meta">Publié le <?= date('d/m/Y', strtotime($article['date_creation'])) ?></div>
  <div class="article-content">
    <?= nl2br(htmlspecialchars($article['contenu'])) ?>
  </div>
</div>
  </div>
</body>
</html>