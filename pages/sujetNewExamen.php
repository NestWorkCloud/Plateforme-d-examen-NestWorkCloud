<?php

	// Sécurisation de la page
	if ( empty($_SESSION['user']) OR empty($_SESSION['user']['role']) OR empty($_SESSION['user']['id']) ){
		header('?section='.$page['login']);
		exit();
	}

	// Récupération du rôle
	$userRole = secure($_SESSION['user']['role']);

	// Récupération de l'identifiant de l'utilisateur
	$userId = secure($_SESSION['user']['id']);

	if (empty($_GET['examID']) || empty($_GET['examMode'])){
		setAlert('danger', 'Examen', 'La demande d\'accès à la ressource a été mal formatée !');
		header('Location:?section='.$page['home']);
		exit();
	}

	// Récupération des informations du sujet
	$examID = secure($_GET['examID']);
	$examArray = getExamByID($examID);
	$examTemplate = $examArray['template'];
	$examMode = secure($_GET['examMode']);

	// Application des restrictions
	if ( ($userRole != 'Administrator') AND ($userRole != 'Proofreader') ){

		if ($userRole == 'Candidate'){

			// Vérification 
			$isUserRegistered = isUserRegistered($userId, $examID);

			// Accès à l'examen
			if ($examMode == 'examTopic'){
				if ($isUserRegistered['registered'] != true){
					setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à accéder à cet examen !');
					header('Location:?section='.$page['home']);
					exit();
				}

			// Accès au corrigé de l'examen
			}elseif($examMode == 'examAnswerKey'){
				if ($isUserRegistered['canSeeCorrection'] != true){
					setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à voir le corrigé de cet examen !');
					header('Location:?section='.$page['home']);
					exit();
				}

			}else{
				setAlert('danger', 'Examen', 'Le mode d\'examen est incorrect !');
				header('Location:?section='.$page['home']);
				exit();
			}

		}

	}

	// Chargement du layout de l'examen
	if (file_exists(EXAM_DIR_PATH . '/' . $examTemplate . '/db.exam.php')){
		require_once(EXAM_DIR_PATH . '/' . $examTemplate . '/db.exam.php');
	}else{
		setAlert('danger', 'Examen', 'Impossible de générer l\'examen ('.$examID.'), vérifier le template ('.secure($examTemplate).')');
		header('Location:?section='.$page['home']);
		exit();
	}

	// Calcule la durée totale de l'examen
	function getReadableTotalExamDuration(array $exercises): string {
	    $totalMinutes = 0;
	    foreach ($exercises as $part) {
	        if (!empty($part['durationOfTheTest'])) {
	            $duration = strtolower(trim($part['durationOfTheTest']));
	            // Normalisation des espaces
	            $duration = preg_replace('/\s+/', '', $duration);
	            // Format "5j", "5jours", "5jour"
	            if (preg_match('/(\d+)(j|jour|jours)/i', $duration, $matches)) {
	                $days = (int)$matches[1];
	                $totalMinutes += $days * 8 * 60; // 8h par jour
	            }
	            // Format "2h30", "1h", "45min"
	            if (preg_match('/(\d+)h(\d+)?/i', $duration, $matches)) {
	                $hours = (int)$matches[1];
	                $minutes = isset($matches[2]) ? (int)$matches[2] : 0;
	                $totalMinutes += ($hours * 60) + $minutes;
	            } elseif (preg_match('/(\d+)min/i', $duration, $matches)) {
	                $totalMinutes += (int)$matches[1];
	            }
	        }
	    }
	    $finalDays = floor($totalMinutes / (8 * 60));
	    $remainingMinutes = $totalMinutes % (8 * 60);
	    $finalHours = floor($remainingMinutes / 60);
	    $finalMinutes = $remainingMinutes % 60;
	    $parts = [];
	    if ($finalDays > 0) {
	        $parts[] = $finalDays . ' jour' . ($finalDays > 1 ? 's' : '');
	    }
	    if ($finalHours > 0) {
	        $parts[] = $finalHours . ' heure' . ($finalHours > 1 ? 's' : '');
	    }
	    if ($finalMinutes > 0) {
	        $parts[] = $finalMinutes . ' minute' . ($finalMinutes > 1 ? 's' : '');
	    }
	    return implode(' et ', $parts);
	}

	// Convertit un entier (0 à 99) en lettres françaises, avec option pour ordinal sans suffixe ajouté
	function numberToWordsFr($number, $ordinal = false) {
	    $cardinals = array(
	        0 => 'zéro', 1 => 'un', 2 => 'deux', 3 => 'trois', 4 => 'quatre', 5 => 'cinq',
	        6 => 'six', 7 => 'sept', 8 => 'huit', 9 => 'neuf', 10 => 'dix',
	        11 => 'onze', 12 => 'douze', 13 => 'treize', 14 => 'quatorze', 15 => 'quinze',
	        16 => 'seize', 17 => 'dix-sept', 18 => 'dix-huit', 19 => 'dix-neuf'
	    );
	    $ordinals = array(
	        1 => 'premier', 2 => 'deuxième', 3 => 'troisième', 4 => 'quatrième', 5 => 'cinquième',
	        6 => 'sixième', 7 => 'septième', 8 => 'huitième', 9 => 'neuvième', 10 => 'dixième',
	        11 => 'onzième', 12 => 'douzième', 13 => 'treizième', 14 => 'quatorzième', 15 => 'quinzième',
	        16 => 'seizième', 17 => 'dix-septième', 18 => 'dix-huitième', 19 => 'dix-neuvième',
	        20 => 'vingtième', 21 => 'vingt-et-unième', 22 => 'vingt-deuxième', 23 => 'vingt-troisième',
	        24 => 'vingt-quatrième', 25 => 'vingt-cinquième', 26 => 'vingt-sixième', 27 => 'vingt-septième',
	        28 => 'vingt-huitième', 29 => 'vingt-neuvième', 30 => 'trentième'
	    );
	    if ($ordinal) {
	        return isset($ordinals[$number]) ? $ordinals[$number] : $number;
	    }
	    if ($number < 20) {
	        return $cardinals[$number];
	    }
	    $tens = array(
	        20 => 'vingt', 30 => 'trente', 40 => 'quarante', 50 => 'cinquante',
	        60 => 'soixante', 70 => 'soixante-dix', 80 => 'quatre-vingt', 90 => 'quatre-vingt-dix'
	    );
	    if ($number < 100) {
	        $ten = floor($number / 10) * 10;
	        $unit = $number % 10;
	        if ($unit === 0) {
	            return $tens[$ten];
	        }
	        if ($ten === 70 || $ten === 90) {
	            return $tens[$ten - 10] . '-' . $cardinals[$unit + 10];
	        }
	        if ($unit === 1 && $ten !== 80) {
	            return $tens[$ten] . '-et-un';
	        }
	        return $tens[$ten] . '-' . $cardinals[$unit];
	    }
	    return (string) $number;
	}

?>
<?php 

	// Vérification que tous les fichiers sont présents
	$missingExercises = [];
	for ($part = 1; $part <= count(secure($exercises, 'array')); $part++) {
	  	for ($category = 1; $category <= count(secure($exercises[$part]['categories'], 'array')); $category++) {
	    	for ($exercise = 1; $exercise <= count(secure($exercises[$part]['categories'][$category]['exercises'], 'array')); $exercise++) {
		      	$topicPath = EXAM_DIR_PATH . '/' . $examTemplate . '/exerciseTopics/part' . $part . 'Category' . $category . 'Exercise' . $exercise . '.php';
		      	$codePath  = EXAM_DIR_PATH . '/' . $examTemplate . '/exerciseCodes/part' . $part . 'Category' . $category . 'Exercise' . $exercise . '.php';
		      	$missingFiles = [];
		      	if (!file_exists($topicPath)) {
		        	$missingFiles[] = 'exerciseTopics/' . basename($topicPath);
		      	}
		      	if (!file_exists($codePath)) {
		        	$missingFiles[] = 'exerciseCodes/' . basename($codePath);
		      	}
		      	if (!empty($missingFiles)) {
		        	$missingExercises[] = [
		          		'part'     => $part,
		          		'category' => $category,
		          		'exercise' => $exercise,
		          		'files'    => $missingFiles
		        	];
		      	}
	   		}
	  	}
	}

	// Script d'ajouts des fichiers manquants
	if ($userRole == 'Administrator') {
	    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_missing_files'])) {
	        foreach ($missingExercises as $item) {
	            foreach ($item['files'] as $file) {
	                $fullPath = EXAM_DIR_PATH . '/' . $examTemplate . '/' . $file;
	                $dir = dirname($fullPath);
	                if (!is_dir($dir)) {
	                    mkdir($dir, 0775, true);
	                }
	                if (!file_exists($fullPath)) {
	                    $parentFolder = basename($dir);
	                    // 📘 Contenu pour exerciseTopics
	                    if ($parentFolder === 'exerciseTopics') {
	                        $content = file_get_contents(PATH_TO_TEMPLATE_TOPICS);
	                    }
	                    // 🧬 Contenu pour exerciseCodes
	                    elseif ($parentFolder === 'exerciseCodes') {
	                        $content = file_get_contents(PATH_TO_TEMPLATE_CODES);
	                    }
	                    // 📦 Fallback générique
	                    else {
	                        $content = "<?php\n// Fichier généré automatiquement\n";
	                    }
	                    file_put_contents($fullPath, $content);
	                }
	            }
	        }
	        // ✅ Redirection après création
	        setAlert('success', 'Examen', 'Les fichiers manquants ont correctement été ajoutés !');
	        header('Location:?section=sujetNewExamen&examID=' . $examID . '&examMode=' . $examMode);
	        exit();
	    }
	}
	

?>
<style>
	.card-success-strong {
	  	border-width: 3px !important;
	  	box-shadow: 0 0 10px rgba(25, 135, 84, 0.3); /* couleur Bootstrap success */
	}
	.card-success-strong:hover {
  		box-shadow: 0 0 15px rgba(25, 135, 84, 0.4);
  		transition: box-shadow 0.3s ease;
	}
	@media print {
	  	.filigrane-mode {
	    	display: none !important;
	  	}


	  	.btn,
	  	nav,
	  	footer,
	  	.alert,
	  	.badge,
	  	.no-print {
	    	display: none !important;
	  	}

	  	body {
	    	font-size: 12pt;
	    	line-height: 1.5;
	    	color: #000;
	    	background: none;
	  	}

	  	h1, h2, h3 {
	    	color: #000;
	    	border-bottom: 1px solid #ccc;
	    	padding-bottom: 4px;
	    	margin-bottom: 10px;
	  	}

	  	.card,
  		.card-body {
    		padding: 0;
    		margin-bottom: 10px;
    		border: none;
  		}

  		.container {
    		width: 100%;
    		padding: 0;
    		margin: 0;
  		}

  		.card {
    		page-break-inside: avoid;
  		}

  		h1, h2, h3 {
    		page-break-after: avoid;
  		}

  		.page-break {
  			page-break-before: always;
		}

	}
</style>
<?php
	if (!empty($missingExercises)){
?>
  	<div class="alert alert-warning text-center mb-4">
    	⚠️ <strong>Attention :</strong> certains exercices sont incomplets ou corrompus. Veuillez vérifier le template <code><?= secure($examTemplate) ?></code>.
    	<details class="mt-2">
	      	<summary class="text-decoration-underline">Voir les détails</summary>
	      	<ul class="mt-2 text-start d-inline-block">
	        	<?php
	        		foreach ($missingExercises as $item){
	        	?>
	          	<li>
	            	Partie <?= $item['part'] ?> — Catégorie <?= $item['category'] ?> — Exercice <?= $item['exercise'] ?><br>
	            	<small>Fichiers manquants :</small>
	            	<ul>
	              	<?php
	              		foreach ($item['files'] as $file){
	              	?>
	                	<li><code><?= $file ?></code></li>
	              	<?php
	              		}
	              	?>
	            	</ul>
	          	</li>
	        	<?php
	        		}
	        	?>
	      	</ul>
    	</details>
    	<?php 
    		if ($userRole == 'Administrator'){
    	?>
    	<form method="post">
		    <button type="submit" name="create_missing_files" class="btn btn-sm btn-warning mt-3">
		        🛠️ Créer tous les fichiers manquants automatiquement
		    </button>
		</form>
		<?php 
			}
		?>
  	</div>
<?php
	}
?>
<?php
	if (!empty($_SESSION['alert'])){
?>
<div class="alert alert-<?= secure($_SESSION['alert']['type']) ?> alert-dismissible fade show text-center" role="alert">
    <strong><?= secure($_SESSION['alert']['strong']) ?></strong> <?= secure($_SESSION['alert']['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php
		unset($_SESSION['alert']);
	}
?>
<?php
	if ($examMode == 'examTopic'){
?>
  	<div class="alert alert-primary text-center mb-4">
    	📄 <strong>Mode Examen</strong> — Répondez aux questions sans aide extérieure.
  	</div>
<?php
	}elseif($examMode == 'examAnswerKey'){
?>
  	<div class="alert alert-danger text-center mb-4">
    	🛠️ <strong>Mode Correction</strong> — Consultez les réponses et les barèmes pour chaque exercice.
  	</div>
<?php
	}
?>
<div class="filigrane-mode" style="position: fixed; bottom: 10px; right: 10px; z-index: 999; opacity: 0.6;">
  	<?php
  		if ($examMode == 'examAnswerKey'){
  	?>
    	<span class="badge bg-danger">🛠️ Correction</span>
  	<?php
  		}else{
  	?>
    	<span class="badge bg-primary">📄 Examen</span>
  	<?php
  		}
  	?>
</div>
<div class="card mb-4 border border-secondary-subtle bg-white shadow-sm">
  	<div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
    	<div>
      		<strong>📝 Examen</strong><br>
      		<span class="text-light">ID : <?= $examID ?> — Template : <?= secure($examTemplate) ?></span>
    	</div>
    	<?php
    		if (strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome') !== false){
    	?>
  		<button class="btn btn-light btn-sm" onclick="window.print()">
    		🖨️ Imprimer
  		</button>
    	<?php
    		}else{
    	?>
      	<button class="btn btn-outline-warning btn-sm" disabled>
		  	⚠️ Impression disponible uniquement sur Google Chrome
		</button>
    	<?php
    		}
    	?>
  	</div>
  	<div class="card-body">
    	<p class="mb-2">
    		<?php 
    			if ($examMode== 'examTopic'){
    		?>
    		<span class="badge bg-success">📄 Mode : Examen</span>
    		<?php
    			}elseif($examMode== 'examAnswerKey'){
    		?>
    		<span class="badge bg-danger">🛠️ Mode : Correction</span>
    		<?php
    			}
    		?>
    	</p>
    	<p class="text-danger fw-bold">
      		❗ Important : assurez-vous que votre exemplaire d'examen est complet. En cas d'anomalie, signalez-le immédiatement.
    	</p>
    	<div class="border rounded p-3 bg-light">
		    <h6 class="text-secondary">📊 Barème de réussite</h6>
		    <ul class="mb-0">
		        <li>🎯 Objectif de réussite : <strong><?= secure($successCriteria['categoryThreshold']) ?> % minimum par catégorie</strong></li>
		        <li>⚠️ En dessous de <?= secure($successCriteria['categoryThreshold']) ?> %, la catégorie devient un <em>axe d'amélioration</em></li>
		        <li>✅ <strong><?= secure(ucfirst(strtolower(numberToWordsFr($successCriteria['maxAllowedImprovements'])))) ?> axes d'amélioration</strong> sont tolérés</li>
		        <li>❌ Au <strong><?= secure(numberToWordsFr($successCriteria['maxAllowedImprovements'] + 1, true)) ?></strong>, l'examen est <span class="text-danger fw-bold">raté</span></li>
		    </ul>
		</div>
  	</div>
</div>
<?php 
	if ($examMode== 'examAnswerKey'){
?>
<div class="card border-success card-success-strong mb-4">
  	<div class="card-header bg-success text-white">🛠️ Correction de l'examen</div>
  		<div class="card-body">
<?php
	}
?>
<h1 class="text-center text-secondary mb-4">
  	📑 Sommaire
</h1>
<h5 class="text-center text-muted mb-4">
  🕒 Durée totale de l'examen : <strong><?= getReadableTotalExamDuration(secure($exercises)) ?></strong>
</h5>
<div class="card mb-4 border border-secondary-subtle bg-white shadow-sm">
  	<div class="card-header bg-secondary text-white">
    	<strong>📋 Sommaire</strong>
  	</div>
  	<div class="card-body">
    	<ul class="list-group list-group-flush">
      		<?php
      			for ($part = 1; $part < count(secure($exercises, 'array')) + 1; $part++){
      		?>
        	<li class="list-group-item">
          		<a href="#part-<?= $part ?>" class="text-decoration-none fw-bold text-primary">
            		📚 Partie <?= $part ?> : <?= secure($exercises[$part]['name']) ?>
          		</a>
          		<span class="text-muted"> — <?= secure($exercises[$part]['scale']) ?> pts</span><br>
          		<small class="text-muted">🎯 <?= secure($exercises[$part]['educationalObjective']) ?></small><br>
          		<small class="text-muted">🕒 Durée : <?= secure($exercises[$part]['durationOfTheTest']) ?></small>
          		<ul class="mt-2">
            		<?php
            			for ($category = 1; $category < count(secure($exercises[$part]['categories'], 'array')) + 1; $category++){
            		?>
              		<li class="mb-2">
	                	<a href="#cat-<?= $part ?>-<?= $category ?>" class="text-decoration-none text-secondary">
	                  		📂 Catégorie <?= $category ?> : <?= secure($exercises[$part]['categories'][$category]['name']) ?>
	                	</a>
	                	<span class="text-muted"> — <?= secure($exercises[$part]['categories'][$category]['scale']) ?> pts</span><br>
	                	<small class="text-muted">🎯 <?= secure($exercises[$part]['categories'][$category]['educationalObjective']) ?></small>
	                	<ul class="ms-3 mt-2">
	                  		<?php
	                  			for ($exercise = 1; $exercise < count(secure($exercises[$part]['categories'][$category]['exercises'], 'array')) + 1; $exercise++){
	                  		?>
	                    	<li class="mb-1">
	                      		<?php 

	                      			// Chemins des fichiers requis
								  	$topicPath = EXAM_DIR_PATH . '/' . $examTemplate . '/exerciseTopics/part'.$part.'Category'.$category.'Exercise'.$exercise.'.php';
								  	$codePath  = EXAM_DIR_PATH . '/' . $examTemplate . '/exerciseCodes/part'.$part.'Category'.$category.'Exercise'.$exercise.'.php';

								  	// Vérification des fichiers
								  	$missingFiles = [];
								  	if (!file_exists($topicPath)) {
								    	$missingFiles[] = 'exerciseTopics/' . basename($topicPath);
								  	}
								  	if (!file_exists($codePath)) {
								    	$missingFiles[] = 'exerciseCodes/' . basename($codePath);
								  	}

								  	// Si tout est OK
								  	if (empty($missingFiles)){
								?>
								<a href="#exo-<?= $part ?>-<?= $category ?>-<?= $exercise ?>" class="text-decoration-none text-muted">
	                        		✏️ Exercice <?= $exercise ?> : <?= secure($exercises[$part]['categories'][$category]['exercises'][$exercise]['name']) ?>
	                      		</a>
								<?php
								  	}else{
								?>
								<h5 class="text-decoration-line-through text-danger">
								  	✏️ Exercice <?= $exercise ?> : <?= secure($exercises[$part]['categories'][$category]['exercises'][$exercise]['name']) ?>
								  	<span class="badge bg-danger ms-2">Fichier manquant</span>
								</h5>
								<?php
								  	}
	                      		?>
	                      		<span class="text-muted"> — <?= secure($exercises[$part]['categories'][$category]['exercises'][$exercise]['scale']) ?> pts</span><br>
	                      		<small class="text-muted">🎯 <?= secure($exercises[$part]['categories'][$category]['exercises'][$exercise]['educationalObjective']) ?></small>
	                    	</li>
	                  		<?php
	                  			}
	                  		?>
	                	</ul>
	              	</li>
            		<?php
            			}
            		?>
          		</ul>
        	</li>
      		<?php
      			}
      		?>
    	</ul>
  	</div>
</div>
<h1 class="text-center text-secondary mb-4">
  	📝 Examen
</h1>
<?php 
	// Affichage des parties
	for ($part = 1; $part < (count(secure($exercises, 'array')) + 1); $part++){
?>
<!-- Parties -->
<div class="card mb-4 border border-secondary-subtle bg-white shadow-sm" id="part-<?= $part ?>">
  	<div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
    	<strong>📚 Partie <?= $part ?> : <?= secure($exercises[$part]['name']) ?></strong>
    	<span class="badge bg-light text-dark fs-6 text-center" style="min-width: 100px;">
      		🧮 <?= secure($exercises[$part]['scale']) ?> pts
    	</span>
  	</div>
  	<div class="card-body">
    	<p class="mb-2">
      		<span class="badge bg-secondary">🎯 Objectif pédagogique</span><br>
      		<em><?= secure($exercises[$part]['educationalObjective']) ?></em>
   		</p>
   		<?php 
   			// Affichage des catégories
			for ($category = 1; $category < (count(secure($exercises[$part]['categories'], 'array')) + 1); $category++){
	   	?>
   		<!-- Catégories -->
   		<div class="card mb-4 border border-secondary-subtle bg-white shadow-sm" id="cat-<?= $part ?>-<?= $category ?>">
		  	<div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
		    	<strong>📂 Catégorie <?= $category ?> : <?= secure($exercises[$part]['categories'][$category]['name']) ?></strong>
		    	<span class="badge bg-light text-dark fs-6 text-center" style="min-width: 100px;">
		      		🧮 <?= secure($exercises[$part]['categories'][$category]['scale']) ?> pts
		    	</span>
		  	</div>
		  	<div class="card-body">
		    	<p class="mb-2">
		      		<span class="badge bg-secondary">🎯 Objectif pédagogique</span><br>
		      		<em><?= secure($exercises[$part]['categories'][$category]['educationalObjective']) ?></em>
		    	</p>
		    	<?php 
		    		// Affichage des exercices
					for ($exercise = 1; $exercise < (count(secure($exercises[$part]['categories'][$category]['exercises'], 'array')) + 1); $exercise++){
		    	?>
		    	<!-- Exercices --> 
		    	<div class="card mb-4 border border-secondary-subtle bg-white shadow-sm exercise-card" id="exo-<?= $part ?>-<?= $category ?>-<?= $exercise ?>">
				  	<div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
				    	<div>
				      		<strong>✏️ Exercice n°<?= $exercise ?></strong><br>
				      		<span><?= secure($exercises[$part]['categories'][$category]['exercises'][$exercise]['name']) ?></span>
				    	</div>
				    	<span class="badge bg-light text-dark fs-6 text-center" style="min-width: 100px;">
				  			🧮 <?= secure($exercises[$part]['categories'][$category]['exercises'][$exercise]['scale']) ?> pts
						</span>
				  	</div>
				  	<div class="card-body">
				    	<p class="mb-3">
				      		<span class="badge bg-secondary">🎯 Objectif pédagogique</span><br>
				      		<em><?= secure($exercises[$part]['categories'][$category]['exercises'][$exercise]['educationalObjective']) ?></em>
				    	</p>
				    	<div class="border rounded p-3 bg-light">
				      		<h6 class="text-secondary">📄 Contenu de l'exercice</h6>
				      		<div class="mt-2">
				        		<?php
								  	// Chemins des fichiers requis
								  	$topicPath = EXAM_DIR_PATH . '/' . $examTemplate . '/exerciseTopics/part'.$part.'Category'.$category.'Exercise'.$exercise.'.php';
								  	$codePath  = EXAM_DIR_PATH . '/' . $examTemplate . '/exerciseCodes/part'.$part.'Category'.$category.'Exercise'.$exercise.'.php';

								  	// Vérification des fichiers
								  	$missingFiles = [];
								  	if (!file_exists($topicPath)) {
								    	$missingFiles[] = 'exerciseTopics/' . basename($topicPath);
								  	}
								  	if (!file_exists($codePath)) {
								    	$missingFiles[] = 'exerciseCodes/' . basename($codePath);
								  	}

								  	// Si tout est OK
								  	if (empty($missingFiles)) {
								    	require_once($topicPath);
								    	require_once($codePath);
								  	}else{
								    	// Phrase d’intro dynamique
								    	if (count($missingFiles) == 1) {
										  	$intro = "Le fichier suivant est introuvable";
										}else{
										  	$intro = "Les fichiers suivants sont introuvables";
										}
									?>
								  	<div class="alert alert-danger d-flex align-items-center" role="alert">
								    	<span class="me-2">❌</span>
								    	<div>
								      		<strong>Impossible de charger l'exercice demandé.</strong><br>
								      		<small class="text-light-emphasis">
								        		<?= $intro ?> dans le template <code><?= secure($examTemplate) ?></code>.<br>
								        		Détails de l'exercice concerné :
								      		</small>
								      		<ul class="mb-2 mt-2">
								        		<li>📚 Partie : <?= $part ?></li>
								        		<li>📂 Catégorie : <?= $category ?></li>
								        		<li>✏️ Exercice : <?= $exercise ?></li>
								      		</ul>
								      		<p class="mb-0"><?= $intro ?> :</p>
							      			<ul class="mb-0">
							        			<?php
							        				foreach ($missingFiles as $file){
							        			?>
							          			<li><code><?= $file ?></code></li>
							        			<?php
							        				}
							        			?>
							      			</ul>
								    	</div>
								  	</div>
								<?php
								  }
								?>
				      		</div>
				    	</div>
				  	</div>
				</div>
				<?php 
					}
				?>
		  	</div>
		</div>
		<?php 
			}
		?>
  	</div>
</div>
<?php 
	}
?>
<?php 
	if ($examMode== 'examAnswerKey'){
?>
		</div>
	</div>
</div>
<?php
	}
?>
<?php
	if ($examMode == 'examAnswerKey'){
?>
<div class="alert alert-info text-center mt-5">
	ℹ️ Vous consultez la correction officielle. Les réponses affichées sont celles attendues lors de l'examen.
</div>
<?php
	}
?>