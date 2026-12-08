<nav class="navbar navbar-expand-lg navbar-light bg-light">
	<div class="container-fluid">
		<div class="Logo"><a class="navbar-brand" href="/SITE%202/index.php"><img src="/SITE%202/_images/fhtt_image.jpg" alt="FHTT LOGO"></a></div>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
			  <span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarNavAltMarkup">
			<div class="navbar-nav">
				<a class="nav-link" href="/SITE%202/_forum/forum.php">Forum</a>
				<a class="nav-link" href="/SITE%202/_profil/membres.php">Membres</a>
				<?php
					if(!isset($_SESSION['id'])){
				?>
			
				<a class="nav-link" href="/SITE%202/connexion.php">Connexion</a>
				<a class="nav-link" href="/SITE%202/inscription.php">Inscription</a>
				<?php
					}else{
				?>
				<a class="nav-link" href="/SITE%202/_profil/profil.php">Mon profil</a>
				<a class="nav-link" href="/SITE%202/_quiz/dashboard.php">Dashboard</a>
				<a class="nav-link" href="/SITE%202/_quiz/quiz.php">Jouez Quiz</a>
				<?php
				  if (in_array($_SESSION['role'], [1, 2, 3])) {
				?>
				<a class="nav-link" href="/SITE%202/_admin/accueil.php">Admin</a>
				<?php
				  }
				?>
				<a class="nav-link" href="/SITE%202/apropos.php">A propos de nous</a>
				<a class="nav-link" href="/SITE%202/contact.php">Contactez-nous</a>
				<a class="nav-link" href="/SITE%202/deconnexion.php">Déconnexion</a>
				<?php		
					}
				?>
				
			</div>
		</div>
	</div>
</nav>
