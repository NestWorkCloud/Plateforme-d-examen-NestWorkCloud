<?php

	// Démarrage de la session
	session_start();

	/*
	|--------------------------------------------------------------------------
	| ⚙️ DÉBUT DE LA CONFIGURATION
	|--------------------------------------------------------------------------
	| Ce bloc contient les paramètres de sécurité, de session et de validation.
	| ⚠️ Ne modifiez ces options que si vous comprenez leur impact sur le système.
	| Toute mauvaise configuration peut compromettre la stabilité ou la sécurité.
	*/

	/* 🔐 Durée de vie d’un jeton CSRF en secondes
	   - Définit combien de temps un jeton CSRF reste valide après sa génération.
	   - Clé : CSRF_TOKEN_LIFETIME
	*/
	define('CSRF_TOKEN_LIFETIME', 600);

	/* 🛡️ Module de protection des comptes utilisateur
	   - Gère les règles de sécurité liées aux modifications de profil et aux accès sensibles.
	*/
	$protectAccountModule = array(
	    // ⏳ Délai de grâce pour modifier le profil sans mot de passe
	    // Clé : sessionGracePeriodMinutes
	    'sessionGracePeriodMinutes' => 3,

	    // ⏱️ Temps tampon (hysteresis) en minutes ajouté au délai de grâce
		// Clé : sessionGracePeriodHysteresisMinutes
		'sessionGracePeriodHysteresisMinutes' => 5,

	    // 🔓 Limite d’échecs pour changer le mot de passe avant blocage
	    // Clé : maxFailedAttemptsForPasswordUnlock
	    'maxFailedAttemptsForPasswordUnlock' => 3,

	    // 🔁 Réinitialise le compteur d’échecs du mot de passe après succès
	    // Clé : resetFailedAttemptsForPasswordUnlockOnSuccess
	    'resetFailedAttemptsForPasswordUnlockOnSuccess' => true,

	    // 🔐 Limite d’échecs pour modifier nom, prénom ou email avant verrouillage complet du profil
	    // Clé : maxFailedAttemptsForSensitiveAccessUnlock
	    'maxFailedAttemptsForSensitiveAccessUnlock' => 3,

	    // 🔁 Réinitialise le compteur d’échecs des accès sensibles après succès
	    // Clé : resetFailedAttemptsForSensitiveAccessUnlockOnSuccess
	    'resetFailedAttemptsForSensitiveAccessUnlockOnSuccess' => true
	);

	/* 🔑 Exigences minimales pour qu’un mot de passe soit accepté
	   - Utilisé lors de la création ou modification du mot de passe utilisateur.
	*/
	$passwordRequired = array(
	    // 📏 Longueur minimale du mot de passe
	    // Clé : Length
	    'Length' => 6,

	    // 🔡 Doit contenir au moins une lettre minuscule (a-z)
	    // Clé : Lowercase
	    'Lowercase' => true,

	    // 🔠 Doit contenir au moins une lettre majuscule (A-Z)
	    // Clé : Uppercase
	    'Uppercase' => true,

	    // 🔢 Doit contenir au moins un chiffre (0-9)
	    // Clé : Digit
	    'Digit' => true,

	    // 💲 Doit contenir au moins un caractère spécial (!@#$...)
	    // Clé : Special
	    'Special' => true,

	    // 🔀 Peut contenir des caractères ambigus ({}[]()/\<>~)
	    // Clé : Ambiguous
	    'Ambiguous' => false
	);

	/* 💡 Critères utilisés pour générer automatiquement un mot de passe suggéré
	   - Utilisé pour proposer un mot de passe fort à l’utilisateur.
	*/
	$suggestedPassword = array(
	    // 📏 Longueur du mot de passe suggéré
	    // Clé : Length
	    'Length' => 12,

	    // 🔡 Inclure des lettres minuscules
	    // Clé : Lowercase
	    'Lowercase' => true,

	    // 🔠 Inclure des lettres majuscules
	    // Clé : Uppercase
	    'Uppercase' => true,

	    // 🔢 Inclure des chiffres
	    // Clé : Digit
	    'Digit' => true,

	    // 💲 Inclure des caractères spéciaux
	    // Clé : Special
	    'Special' => true,

	    // 🔀 Inclure des caractères ambigus
	    // Clé : Ambiguous
	    'Ambiguous' => false
	);

	/* 📊 Configuration d’affichage des tableaux (logs, inscriptions, etc.)
   	- Permet de définir le nombre de lignes à restituer pour chaque vue.
   	- Clé : logDisplayConfig
	*/
	$logDisplayConfig = array(
	    // 📁 Nombre de lignes à afficher dans le tableau des logs
	    // Clé : maxLogRows
	    'maxLogRows' => 50,

	    // 🧑‍🎓 Nombre de lignes à afficher dans le tableau des inscriptions actives
	    // Clé : maxActiveRegistrations
	    'maxActiveRegistrations' => 25
	);

	/*
	|--------------------------------------------------------------------------
	| 🛑 FIN DE LA CONFIGURATION
	|--------------------------------------------------------------------------
	| À partir d’ici, ne modifiez rien.
	| Ces sections sont critiques pour la stabilité, la performance, l’optimisation
	| et la sécurité de la plateforme. Toute modification non maîtrisée est déconseillée.
	*/

	// Récupération des fonctions
	require_once __DIR__ . '/config/function.php';

	// Définition des fichiers HTACCESS
	$htaccessConfig = [
	    // 🔒 Racine du site
	    [
	        'label' => 'Protection de la racine',
	        'path' => ROOT_DIR_PATH . '/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => [],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier pages (affiché côté client, mais pas indexé)
	    [
	        'label' => 'Protection des pages',
	        'path' => ROOT_DIR_PATH . '/pages/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => [],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier scripts
	    [
	        'label' => 'Protection des scripts',
	        'path' => ROOT_DIR_PATH . '/scripts/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => [],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier assets
	    [
	        'label' => 'Protection des assets',
	        'path' => ROOT_DIR_PATH . '/assets/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => [],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier config
	    [
	        'label' => 'Protection du dossier config',
	        'path' => CONFIG_DIR_PATH . '/.htaccess',
	        'enabled' => true,
	        'blockDirs' => ['config/databases', 'config/examBlueprints', 'config/exams', 'config/functions'],
	        'blockTypes' => ['csv'],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier databases
	    [
	        'label' => 'Protection des bases de données',
	        'path' => CONFIG_DIR_PATH . '/databases/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => ['csv'],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier examBlueprints
	    [
	        'label' => 'Protection des templates d’examen',
	        'path' => CONFIG_DIR_PATH . '/examBlueprints/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => [],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier exams
	    [
	        'label' => 'Protection des examens',
	        'path' => CONFIG_DIR_PATH . '/exams/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => ['csv'],
	        'noIndex' => true
	    ],

	    // 🔒 Dossier functions
	    [
	        'label' => 'Protection des fonctions PHP',
	        'path' => CONFIG_DIR_PATH . '/functions/.htaccess',
	        'enabled' => true,
	        'blockDirs' => [],
	        'blockTypes' => [],
	        'noIndex' => true
	    ]
	];

    // Définition des pages par défaut
    $defaultPages = array(
    	'home' => 'accueil',
    	'login' => 'login',
    	'404' => '404',
    	'setup' => 'setup'
    );

    // Vérification de l'installation du site
    $initializationOfTheSiteInstallation = checkInstallationStatus();

	// Vérification de l’existence des fichiers .csv
	ensureLogsCsvExists();
	ensureExamDirectory();
	ensureExamCsvExists();
	ensureRequestCsvExists();
	ensureRegistrationCsvExists();

    // Vérification des fichiers HTACCESS
	verifyHtaccessSet($htaccessConfig);

	// Déclaration des pages et scripts
	$pages = array('accueil', 'adminDashboard', 'login', 'myaccount', 'setup', 'sujetNewExamen', '404', 'error');
	$scripts = array('accueil', 'adminDashboard', 'login', 'logout', 'myaccount', 'setup');

	// Sauvegarde de l'URL en cas de redirection
	if (empty($_SESSION['user'])){
		if (!empty($_GET['section'])){
			if (($_GET['section'] != $defaultPages['setup']) AND ($_GET['section'] != $defaultPages['login']) AND ($_GET['section'] != $defaultPages['accueil'])){
				if (in_array($_GET['section'], $pages)){
					if (preg_match('/^(section=)[a-zA-Z0-9_-]+(&.*)?$/', $_SERVER['QUERY_STRING'])) {
						$_SESSION['redirect_after_login'] = [
						    'url' => '?' . filter_var($_SERVER['QUERY_STRING'], FILTER_SANITIZE_URL),
						    'expires' => time() + 300
						];
					}
				}
			}
		}
	}

	// Le site est installé
	if ($initializationOfTheSiteInstallation == 'installed'){

		// Priorité aux scripts
		if (!empty($_GET['script'])){

			// Le visiteur est connecté
			if(!empty($_SESSION['user'])){
				if (($_GET['script'] == $defaultPages['setup']) OR ($_GET['script'] == $defaultPages['login'])){
					header('Location:?section='.$defaultPages['home']);
					exit();
				}

			// Le visiteur est déconnecté
			}else{
				if ($_GET['script'] != $defaultPages['login']){
					header('Location:?section='.$defaultPages['login']);
					exit();
				}
			}

		// Une page est consultée
		}elseif(!empty($_GET['section'])){

			// Le visiteur est connecté
			if(!empty($_SESSION['user'])){

				if (($_GET['section'] == $defaultPages['setup']) OR ($_GET['section'] == $defaultPages['login'])){
					header('Location:?section='.$defaultPages['home']);
					exit();
				}

			// Le visiteur est déconnecté
			}else{
				if ($_GET['section'] != $defaultPages['login']){
					header('Location:?section='.$defaultPages['login']);
					exit();
				}
			}

		// Redirection
		}else{

			// Le visiteur est connecté
			if(!empty($_SESSION['user'])){
				header('Location:?section='.$defaultPages['home']);
				exit();

			// Le visiteur est déconnecté
			}else{
				header('Location:?section='.$defaultPages['login']);
				exit();
			}

		}

	// Installation du site
	}else{

		// Déconnexion de l'utilisateur si connectée
		if (!empty($_SESSION['user'])){
			logoutUser();
		}

		// Priorité aux scripts
		if (!empty($_GET['script'])){

			// Si un autre script que celui d'installation est consulté, on redirige
			if ($_GET['script'] != $defaultPages['setup']){
				header('Location:?section='.$defaultPages['setup']);
				exit();
			}

		// Une page est consultée
		}elseif(!empty($_GET['section'])){

			// Si une autre page que celle d'installation est consultée, on redirige
			if ($_GET['section'] != $defaultPages['setup']){
				header('Location:?section='.$defaultPages['setup']);
				exit();
			}

		// Redirection vers la page d'installation
		}else{
			header('Location:?section='.$defaultPages['setup']);
			exit();
		}

	}

	// Construction des scripts
	if (!empty($_GET['script'])){

		// Sécurisation de la section demandée
        $script = secure($_GET['script']);

        // Vérifie si la section est autorisée
        if (in_array($script, $scripts)) {

            // Construction des chemins possibles vers le fichier de la page
            $directPath = __DIR__ . '/scripts/' . $script . '.php';
            $nestedPath = __DIR__ . '/scripts/' . $script . '/' . $script . '.php';

            // Inclusion du fichier si l'un des chemins est valide
            if (file_exists($directPath)) {
                require_once $directPath;
            } elseif (file_exists($nestedPath)) {
                require_once $nestedPath;
            }

        }

        // Fin des scripts PHP
        exit();

	}

	// Construction des pages
	if (!empty($_GET['section'])){

		// Inclusion du fichier d'en-tête
        require_once __DIR__ . '/assets/header.php';

        // Sécurisation de la section demandée
        $section = secure($_GET['section']);

        // Vérifie si la section est autorisée
        if (in_array($section, $pages)) {

            // Construction des chemins possibles vers le fichier de la page
            $directPath = __DIR__ . '/pages/' . $section . '.php';
            $nestedPath = __DIR__ . '/pages/' . $section . '/' . $section . '.php';

            // Inclusion du fichier si l'un des chemins est valide
            if (file_exists($directPath)) {
                require_once $directPath;
            }elseif(file_exists($nestedPath)) {
                require_once $nestedPath;
            }

            // Inclusion du fichier de pied de page
            require_once __DIR__ . '/assets/footer.php';

        }else{

            // Redirection vers la page 404 si la section est invalide
            header('Location:?section='.$defaultPages['404']);
            exit;

        }

	}

?>