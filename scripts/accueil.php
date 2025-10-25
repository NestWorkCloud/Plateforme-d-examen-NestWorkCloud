<?php

	// Récupération du rôle
	$userRole = secure($_SESSION['user']['role']);

	// Récupération de l'identifiant de l'utilisateur
	$userId = secure($_SESSION['user']['id']);

	// Le traitement PHP est autorisé pour les Administrateurs seulement
	if ($userRole == 'Administrator'){

		// Traitement POST
		if (!empty($_POST['traitement'])){

			// Création d'un examen
			if (secure($_POST['traitement']) == 'createExame'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section='.$defaultPages['setup']);
			        exit();
			    }

			    // Récupération de l'identifiant
			    if ( (!empty($_POST['generatingAnExamID'])) AND (!empty($_POST['examID'])) ){

			    	// Protection de l'identifiant de l'examen
				    if ($_POST['generatingAnExamID'] != $_POST['examID']){
				    	setAlert('danger', 'Examen', 'Une erreur est survenue pendant la récupération de l\'identifiant d\'examen');
	                    header('Location:?section='.$defaultPages['home']);
	                    exit();
				    }

				    // Récupération de l'id de l'examen
				    $examID = secure($_POST['examID']);

				    // Vérification de la présence d'examen portant le même nom
				    $examExists = examExists($test);
				    if ($examExists){
				    	setAlert('danger', 'Examen', 'L\'examen n°'.$examID.' existe déjà !');
                        header('Location:?section='.$defaultPages['home']);
                        exit();
				    }

				    // Définition du nom de l'examen
				    if (!empty($_POST['examName'])){
				    	$examName = secure($_POST['examName']);
				    }else{
				    	$examName = 'Examen : '.$examID;
				    }

				    // Récupération du template
				    if (isset($_POST['examTemplateMode'])){
				    	
				    	$examTemplateName = secure($_POST['examTemplateSelect']);

				    	// Vérification de l'existence du template
                        if (!examTemplateExists(secure($_POST['examTemplateSelect']))){
                            setAlert('danger', 'Examen', 'Le template sélectionné n\'existe pas !');
                            header('Location:?section='.$defaultPages['home']);
                            exit();
                        }

                        // Création de l'examen avec le nom et le template
	                    $addExamToCsv = addExamToCsv($examID, $examName, $examTemplateName);

	                    if ($addExamToCsv){
	                    	setAlert('success', 'Examen', 'L\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName.' vient d’être généré !');
		                    logAction('addExam', 'Ajout de l\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName, $userId);
		                    header('Location:?section='.$defaultPages['home']);
		                    exit();
	                    }else{
	                    	setAlert('danger', 'Examen', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName);
		                    logAction('addExam', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName, $userId);
		                    header('Location:?section='.$defaultPages['home']);
		                    exit();
	                    }

                        header('Location:?section='.$defaultPages['home']);
		                exit();

				    // Création du template
				    }else{
				    	
				    	// Création de la template ...
				    	if (!empty($_POST['examNewTemplateName'])){
				    		$examNewTemplateName = secure($_POST['examNewTemplateName']);

				    	// Création de la template examID
				    	}else{
				    		$examNewTemplateName = $examName;
				    	}

				    	// Vérification de l'existence du template
                        if (examTemplateExists(secure($_POST['examNewTemplateName']))){
                            setAlert('danger', 'Examen', 'Le template existe déjà !');
                            header('Location:?section='.$defaultPages['home']);
                            exit();
                        }

                        // Création du template
                    	$createExamTemplate = createExamTemplate($examNewTemplateName);

                    	if (!$createExamTemplate){
                    		setAlert('danger', 'Examen', 'Une erreur est survenue lors de la création du template n° '.$examNewTemplateName);
                            header('Location:?section='.$defaultPages['home']);
                            exit();
                    	}

                    	// Création de l'examen avec le nom et le template
	                    $addExamToCsv = addExamToCsv($examID, $examName, $examNewTemplateName);

	                    if ($addExamToCsv){
	                    	setAlert('success', 'Examen', 'L\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName.' vient d’être généré !');
		                    logAction('addExam', 'Ajout de l\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName, $userId);
		                    header('Location:?section='.$defaultPages['home']);
		                    exit();
	                    }else{
	                    	setAlert('danger', 'Examen', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName);
		                    logAction('addExam', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName, $userId);
		                    header('Location:?section='.$defaultPages['home']);
		                    exit();
	                    }

				    }

				header('Location:?section='.$defaultPages['home']);
			    exit();

			    }else{
			    	setAlert('danger', 'Examen', 'Une erreur est survenue pendant la récupération de l\'identifiant d\'examen');
                    header('Location:?section='.$defaultPages['home']);
                    exit();
			    }

			}

			// Suppression d'un examen
			if (secure($_POST['traitement']) == 'deleteExamen'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section='.$defaultPages['setup']);
			        exit();
			    }

				// Récupération de l'examen à supprimer
				if (!empty($_POST['id'])){

					// Protection de l'id
					$idExam = secure($_POST['id']);

					// Suppression de l'examen
					if ($idExam){
						deleteExamFromCsv($idExam);
						setAlert('success', 'Examen', 'L\'examen numéro '.$idExam.' vient d\'être supprimé !');
						logAction('deleteExam', 'Suppression de l\'examen n°'.$idExam, $userId);
					}else{
						setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à supprimer un examen !');
					}

					header('Location:?section='.$defaultPages['home']);
					exit();

				}else{
					setAlert('danger', 'Erreur interne', 'Erreur lors de l\'obtention de l\'examen avec lequel interagir !');
					header('Location:?section='.$defaultPages['home']);
					exit();
				}

			}

		}

		// Traitement GET
		if (!empty($_GET['traitement'])){

			// Génération d'un identifiant d'examen
			if (secure($_GET['traitement']) == 'generateExamID'){
				echo generateExamId();
				exit();
			}

		}

	// Traitement php autorisé pour les candidats
	}elseif ($userRole == 'Candidate'){

		// Traitement POST
		if (!empty($_POST['traitement'])){

			// Création d'une demande d'inscription
			if (secure($_POST['traitement']) == 'createRegistrationRequest'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section='.$defaultPages['setup']);
			        exit();
			    }

			    // Vérification des champs requis
			    if ( (!empty($_POST['selectedSource'])) AND (!empty($_POST['canSeeCorrection'])) AND (!empty($_POST['candidateMessage'])) ){

			    	// Récupération du type de la source
			    	if (!empty($_POST['sourceType'])){

			    		// Le type de la source est incorrect
			    		if ( ($_POST['sourceType'] != 'exam') AND ($_POST['sourceType'] != 'template') ){
			    			setAlert('danger', 'Demande d\'inscription', 'Une erreur est survenue pendant la récupération du type de la source');
		                    header('Location:?section='.$defaultPages['home']);
		                    exit();
			    		}

			    		// Sécurisation des champs
						$canSeeCorrection = strtolower(trim($_POST['canSeeCorrection'])) === 'true';
						$candidateMessage = secure($_POST['candidateMessage']);

			    		// La source est un examen
			    		if (secure($_POST['sourceType']) == 'exam'){

			    			// Vérification de l'existence de l'examen 
			    			$getExamByID = getExamByID(secure($_POST['selectedSource']));

			    			// L’examen n’existe plus !
			    			if (!$getExamByID){
			    				setAlert('danger', 'Demande d\'inscription', 'L’examen n’existe plus ! ');
			                    header('Location:?section='.$defaultPages['home']);
			                    exit();
			    			}

			    			// Protection contre les duplications de demande d'examen
					    	if (hasExistingExamRequest($userId, secure($_POST['selectedSource']))){
					    		setAlert('warning', 'Demande d\'inscription', 'Une demande d\'inscription est déjà en cours pour l\'examen n°'.secure($_POST['selectedSource']));
						        header('Location:?section='.$defaultPages['home']);
		                    	exit();
					    	}

					    	// Soumission de la demande d'inscription
					    	$addRequestRegistration = addRequestRegistration($userId, secure($_POST['selectedSource']), secure($_POST['sourceType']), $canSeeCorrection, $candidateMessage);

					    	if ($addRequestRegistration){
					    		logAction('registrationForm', 'Formulaire d\'inscription déposée pour l\'examen n°'.secure($_POST['selectedSource']), $userId);
					    		setAlert('success', 'Demande d\'inscription', 'Le formulaire d\'inscription a correctement été soumis aux administrateurs !');
						        header('Location:?section='.$defaultPages['home']);
		                    	exit();
						    }else{
						    	logAction('registrationForm', 'Échec lors du dépôt du formulaire d\'inscription pour l\'examen n°'.secure($_POST['selectedSource']), $userId);
						        setAlert('danger', 'Demande d\'inscription', 'Une erreur est survenue pendant la soumission de la demande d\'inscription aux administrateurs !');
						        header('Location:?section='.$defaultPages['home']);
		                    	exit();
					    	}

			    			var_dump($getExamByID);
			    			exit();

			    		// La source est un template
			    		}elseif(secure($_POST['sourceType']) == 'template'){

			    			// Vérification de l'existence du template
			    			$examTemplateExists = examTemplateExists(secure($_POST['selectedSource']));

			    			// Le template n’existe plus !
			    			if (!$examTemplateExists){
			    				setAlert('danger', 'Demande d\'inscription', 'Le template n’existe plus ! ');
			                    header('Location:?section='.$defaultPages['home']);
			                    exit();
			    			}

			    			// Soumission de la demande d'inscription
					    	$addRequestRegistration = addRequestRegistration($userId, secure($_POST['selectedSource']), secure($_POST['sourceType']), $canSeeCorrection, $candidateMessage);

					    	if ($addRequestRegistration){
					    		logAction('registrationForm', 'Formulaire d\'inscription déposée pour le template n°'.secure($_POST['selectedSource']), $userId);
					    		setAlert('success', 'Demande d\'inscription', 'Le formulaire d\'inscription a correctement été soumis aux administrateurs !');
						        header('Location:?section='.$defaultPages['home']);
		                    	exit();
						    }else{
						    	logAction('registrationForm', 'Échec lors du dépôt du formulaire d\'inscription pour le template n°'.secure($_POST['selectedSource']), $userId);
						        setAlert('danger', 'Demande d\'inscription', 'Une erreur est survenue pendant la soumission de la demande d\'inscription aux administrateurs !');
						        header('Location:?section='.$defaultPages['home']);
		                    	exit();
					    	}

			    			var_dump($examTemplateExists);
			    			exit();

			    		}

			    	}else{
			    		setAlert('danger', 'Demande d\'inscription', 'Une erreur est survenue pendant la récupération du type de la source');
	                    header('Location:?section='.$defaultPages['home']);
	                    exit();
			    	}

			    }else{
			    	setAlert('danger', 'Demande d\'inscription', 'Les champs "Examens disponibles OU Templates d\'examens disponibles", "Sélection du contenu à recevoir" et "Quels sont les attentes ou besoins à l’origine de cette demande ?" sont requis !');
                    header('Location:?section='.$defaultPages['home']);
                    exit();
			    }

			// Suppression de la demande d'inscription
			}elseif(secure($_POST['traitement']) == 'deleteRegistrationRequest'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section='.$defaultPages['setup']);
			        exit();
			    }

				// Récupération de l'examen à supprimer
				if (!empty($_POST['requestId'])){

					// Protection de l'id
					$requestId = secure($_POST['requestId']);

					if (!requestBelongsToUser($requestId, $userId)) {
				        setAlert('danger', 'Demande d\'inscription', 'Une erreur est survenue lors de la suppression de la demande d\'inscription');
				    } elseif (deleteRegistrationRequest($requestId)) {
				        setAlert('success', 'Demande d\'inscription', 'Votre demande a bien été supprimé !');
				    } else {
				        setAlert('danger', 'Demande d\'inscription', 'Une erreur est survenue lors de la suppression de la demande d\'inscription');
				    }

					header('Location:?section='.$defaultPages['home']);
					exit();

				}else{
					setAlert('danger', 'Demande d\'inscription', 'Erreur lors de l\'obtention de la demande d\'inscription avec laquelle interagir !');
					header('Location:?section='.$defaultPages['home']);
					exit();
				}

			// Suppression de l'inscription d'un examen
			}elseif(secure($_POST['traitement']) == 'deleteRegistration'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section='.$defaultPages['setup']);
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section='.$defaultPages['setup']);
			        exit();
			    }

			    // Récupération de l'inscription à supprimer
			    if (!empty($_POST['registrationId'])){

			    	// Protection de l'id
					$registrationId = secure($_POST['registrationId']);

					// Suppression de l'inscription à l'examen
					$removeExamFromUser = removeExamFromUser($userId, $registrationId);

					if ($removeExamFromUser){
						setAlert('success', 'Demande d\'inscription', 'La suppression de l\'inscription à l\'examen : '.$registrationId);
						logAction('register', 'Suppression de l\'inscription à l\'examen n°'.$registrationId, $userId);
					}else{
						setAlert('danger', 'Demande d\'inscription', 'Une erreur est survenue lors de la suppression de l\'inscription à l\'examen : '.$registrationId);
					}

					header('Location:?section='.$defaultPages['home']);
					exit();

			    }else{
			    	setAlert('danger', 'Demande d\'inscription', 'Erreur lors de l\'obtention de l\'inscription avec laquelle interagir !');
					header('Location:?section='.$defaultPages['home']);
					exit();
			    }

			}

		}

	}

	// Que fais-tu encore ici ?
    header('Location:?section='.$defaultPages['home']);
    exit;

?>