<?php
require_once('include.php');

if (isset($_SESSION['id'])) {
  $var = "Bonjour" . $_SESSION['pseudo'];
}else {
  $var = "Bonjour a vous";
}

require_once('include.php');

// Message de bienvenue
$var = isset($_SESSION['id']) ? " " . $_SESSION['pseudo'] : "Bonjour à vous";

// Récupérer les 5 actualités les plus récentes
$queryActualites = "SELECT * FROM actualites ORDER BY date_creation DESC LIMIT 5";
$stmtActualites = $DB->prepare($queryActualites);
$stmtActualites->execute();
$actualites = $stmtActualites->fetchAll();

// Récupérer les catégories que tu veux afficher
$categories = ['Sport', 'Politique', 'Culture', 'Economie'];
$articlesParCategorie = [];

foreach ($categories as $cat) {
    $query = "SELECT * FROM actualites WHERE categorie = ? ORDER BY date_creation DESC LIMIT 5";
    $stmt = $DB->prepare($query);
    $stmt->execute([$cat]);
    $articlesParCategorie[$cat] = $stmt->fetchAll();
}

// Traitement de la recherche
$motCle = $_GET['recherche'] ?? null;
if ($motCle) {
    $queryRecherche = "SELECT * FROM actualites WHERE titre LIKE :motCle OR contenu LIKE :motCle ORDER BY date_creation DESC";
    $stmt = $DB->prepare($queryRecherche);
    $stmt->execute(['motCle' => '%' . $motCle . '%']);
    $resultatsRecherche = $stmt->fetchAll();
}

// Si vous souhaitez vider le champ de recherche après une soumission
if (isset($_GET['recherche'])) {
    unset($_GET['recherche']);
}
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
     <title>Accueil</title>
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
 <div class="container-actualites">
  <h1 class="titre1-actualites"><?= $var ?>, Bienvenue sur le site officiel de la fédération haïtienne de tennis de table !</h1>
  
  <!-- Barre de recherche -->
<div class="bloc-rechercher">
    <form class="form-recherche" method="GET" action="index.php" autocomplete="off">
        <input class="input-recherche" type="text" name="recherche" id="recherche" placeholder="Rechercher une actualité..." value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
        <div id="suggestions-box" class="suggestions-box"></div>
        <button class="bouton-recherche" type="submit">Rechercher</button>
    </form>
</div>

<?php if (!empty($motCle)): ?>
    <div class="actualites">
        <h2>Résultats pour "<?= htmlspecialchars($motCle) ?>"</h2>
        <?php if (count($resultatsRecherche) > 0): ?>
            <div class="flex-actualites">
                <?php foreach ($resultatsRecherche as $article): ?>
                    <a href="article.php?id=<?= $article['id'] ?>" class="actualite-link">
                        <div class="actualite">
                            <?php if (!empty($article['images'])): ?>
                                <img src="<?= htmlspecialchars($article['images']); ?>" alt="Image de l'article" class="image-actualite">
                            <?php endif; ?>
                            <div class="contenu-actualite">
                                <h3 class="titre3-actualite"><?= htmlspecialchars($article['titre']); ?></h3>
                                <p class="paragraphe-actualite"><?= mb_strimwidth(strip_tags($article['contenu']), 0, 50, "...") ?></p>
                                <small class="date-actualite">Publié le <?= date('d/m/Y', strtotime($article['date_creation'])); ?></small>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Aucun article trouvé.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

  <!-- Section Actualités -->
  <div class="actualites">
    <h2 class="titre2-actualite">Les actualités les plus récentes</h2>
    <div class="flex-actualites">
      <?php foreach ($actualites as $actualite): ?>
        <a href="article.php?id=<?= $actualite['id'] ?>" class="actualite-link">
          <div class="actualite">
            <?php if (!empty($actualite['images'])): ?>
              <img src="<?= htmlspecialchars($actualite['images']); ?>" alt="Image de l'actualité" class="image-actualite">
            <?php endif; ?>
            <div class="contenu-actualite">
              <h3 class="titre3-actualite"><?= htmlspecialchars($actualite['titre']); ?></h3>
              <p class="paragraphe-actualite"><?= mb_strimwidth(strip_tags($actualite['contenu']), 0, 50, "...") ?></p>
              <small class="date-actualite">Publié le <?= date('d/m/Y', strtotime($actualite['date_creation'])); ?></small>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Autres catégories -->
  <?php foreach ($articlesParCategorie as $categorie => $articles): ?>
    <?php if (count($articles) > 0): ?>
      <div class="actualites">
        <h2><?= htmlspecialchars($categorie) ?></h2>
        <div class="flex-actualites">
          <?php foreach ($articles as $article): ?>
            <a href="article.php?id=<?= $article['id'] ?>" class="actualite-link">
              <div class="actualite">
                <?php if (!empty($article['images'])): ?>
                  <img src="<?= htmlspecialchars($article['images']); ?>" alt="Image de l'article" class="image-actualite">
                <?php endif; ?>
                <div class="contenu-actualite">
                  <h3 class="titre3-actualite"><?= htmlspecialchars($article['titre']); ?></h3>
                  <p class="paragraphe-actualite"><?= mb_strimwidth(strip_tags($article['contenu']), 0, 50, "...") ?></p>
                  <small class="date-actualite">Publié le <?= date('d/m/Y', strtotime($article['date_creation'])); ?></small>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
</div>
				
    </div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("recherche");
    const box = document.getElementById("suggestions-box");

    input.addEventListener("input", () => {
        const query = input.value.trim();
        if (query.length < 2) {
            box.innerHTML = '';
            box.style.display = 'none';
            return;
        }

        fetch(`suggestions.php?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                box.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(titre => {
                        const div = document.createElement("div");
                        div.className = "suggestion-item";
                        div.textContent = titre;
                        div.onclick = () => {
                            input.value = titre;
                            box.innerHTML = '';
                            box.style.display = 'none';
                        };
                        box.appendChild(div);
                    });
                    box.style.display = 'block';
                } else {
                    box.style.display = 'none';
                }
            })
            .catch(error => console.error("Erreur de suggestion :", error));
    });

    document.addEventListener("click", (e) => {
        if (!e.target.closest(".form-recherche")) {
            box.style.display = 'none';
        }
    });
});
</script>

    <?php 
    require_once('_footer/footer.php');
    ?>
  </body>
</html>

