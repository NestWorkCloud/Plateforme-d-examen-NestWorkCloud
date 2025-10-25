<?php

?>
<!Doctype HTML>
<HTML lang="fr">
	<Head>
	    <meta charset="UTF-8">
	    <Title>Générateur d'examen IT</Title>
	    <meta name="viewport" content="width=device-width, initial-scale=1">

	    <!-- Bootstrap 5 CDN -->
	    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

	    <!-- DataTables CSS -->
	    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

	    <!-- Font Awesome -->
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

	    <!-- Style personnalisé -->
	    <style>
	    	html {
			  	scroll-behavior: smooth;
			}
	        @media print {
	            .no-print {
	                display: none !important;
	            }
	        }
	        html, body {
			    height: 100%;
			}
			body {
			    display: flex;
			    flex-direction: column;
			}
			main {
			    flex: 1;
			}
			footer {
			    flex-shrink: 0;
			}
	    </style>

	    <!-- Style pour les modales -->
	    <style>
			.modal-fullscreen {
		  		width: 100vw;
		  		height: 100vh;
		  		margin: 0;
		  		padding: 0;
		  		max-width: none;
			}
		</style>

		<!-- Génère les classes w-1 à w-100 pour largeur en pourcentage via PHP, utile avec Bootstrap CDN -->
		<style>
			<?php 

				// Si ecrire un fichier js avec la boucle php
				// header("Content-Type: application/javascript");
				// <script src="script.php"></script>

				for ($i = 1; $i <= 100; $i++) {
				    echo ".w-$i { width: {$i}% !important; }\n";
				}
			?>
		</style>
	</head>
	<Body>
	    <header class="bg-dark text-white py-3 mb-4 no-print">
  			<div class="container-fluid">
    			<div class="d-flex justify-content-between align-items-center">
      				<!-- Titre aligné à gauche mais avec marge -->
      				<h1 class="h2 mb-0 ms-3">
      					<a href="?section=<?= secure($defaultPages['home']) ?>" class="text-white text-decoration-none">
      						🧠 Générateur d'examen IT
      					</a>
      				</h1>
      				<?php 
      					if (!empty($_SESSION['user'])){
      				?>
      				<!-- Menu Mon compte -->
      				<div class="dropdown me-3">
				        <a class="btn btn-outline-light dropdown-toggle px-3 py-2" href="#" id="accountMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
				          	<i class="fas fa-user-circle me-2"></i> Mon compte
				        </a>
        				<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountMenu">
  							<li><a class="dropdown-item" href="?section=myaccount"><i class="fas fa-id-badge me-2"></i> Profil utilisateur</a></li>
							<?php if (secure($_SESSION['user']['role']) == 'Administrator'): ?>
							<li><a class="dropdown-item" href="?section=adminDashboard"><i class="fas fa-tools me-2"></i> Tableau admin</a></li>
							<?php endif; ?>
							<li><a class="dropdown-item" href="?script=logout"><i class="fas fa-sign-out-alt me-2"></i> Se déconnecter</a></li>
						</ul>
      				</div>
      				<?php
      					}
      				?>
    			</div>
  			</div>
		</header>
	    <main class="container-fluid">