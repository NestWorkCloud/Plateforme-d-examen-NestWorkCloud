<?php

	// Récupération du rôle
	$userRole = secure($_SESSION['user']['role']);

	// Récupération de l'identifiant de l'utilisateur
	$userId = secure($_SESSION['user']['id']);

	// La page est réservée exclusivement aux administrateurs
	if ($userRole == 'Administrator'){
		
		// Traitement PHP POST
		if (!empty($_POST['traitement'])){

			// Création d'un utilisateur
			if ($_POST['traitement'] == 'createUser'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				// Vérification des champs obligatoires
				if ((!empty($_POST['firstName'])) && (!empty($_POST['lastName'])) && (!empty($_POST['email'])) && (!empty($_POST['isActive'])) && (!empty($_POST['role'])) && (!empty($_POST['password']))){

					// Validation de l'adresse mail
					if (!secure($_POST['email'], 'email')){
						setAlert('warning', 'Gestion utilisateur', 'L\'adresse mail saisie n\'est pas une adresse valide !');
                    	header('Location:?section=adminDashboard');
                    	exit();
					}

					// Sécurisation des champs
					$firstName = ucfirst(strtolower(secure($_POST['firstName'])));
					$lastName = ucfirst(strtolower(secure($_POST['lastName'])));
					$email = strtolower(secure($_POST['email']));
					$isActive = secure($_POST['isActive']);
					$role = secure($_POST['role']);
					$password = secure($_POST['password']);

					// Validation de la complexité du mot de passe
					if (!isPasswordComplex($password, $passwordRequired['Length'], $passwordRequired['Lowercase'], $passwordRequired['Uppercase'], $passwordRequired['Digit'], $passwordRequired['Special'], $passwordRequired['Ambiguous'])){
						setAlert('warning', 'Gestion utilisateur', 'Le mot de passe saisie ne respecte pas l\'exigence de complexité de mot de passe !');
                    	header('Location:?section=adminDashboard');
                    	exit();
					}

					// Validation de la disponibilité de l'adresse mail
					if (isEmailTaken($email)){
						setAlert('warning', 'Gestion utilisateur', 'L\'adresse mail saisie est indisponible ou interdite !');
                    	header('Location:?section=adminDashboard');
                    	exit();
					}

					// Validation du rôle
					if ( ($role != 'Administrator') && ($role != 'Proofreader') && ($role != 'Candidate') ){
						setAlert('warning', 'Gestion utilisateur', 'Le type de compte saisi est interdit ou n\'existe pas !');
                    	header('Location:?section=adminDashboard');
                    	exit();
					}

					// Création de l'utilisateur
					$createUser = createUser($firstName, $lastName, $email, $password, $role, $isActive === 'true');

					if ($createUser) {
                        setAlert('success', 'Gestion utilisateur', 'L\'utilisateur "'.$firstName.' '.$lastName.'" a correctement été créer !');
                    } else {
                        setAlert('danger', 'Gestion utilisateur', 'Une erreur est survenue lors de la création de l’utilisateur "'.$firstName.' '.$lastName.'".');
                    }

                    header('Location:?section=adminDashboard');
                    exit();


				}else{
					setAlert('danger', 'Gestion utilisateur', 'Les champs "Prénom", "Nom", "Adresse email", "Type de compte", et "Mot de passe" sont requis !');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Mise à jour d'un utilisateur
			}elseif ($_POST['traitement'] == 'updateUser'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				if (!empty($_POST['id'])){

					// Vérification des champs obligatoires
					if ( (!empty($_POST['firstName'])) AND (!empty($_POST['lastName'])) AND (!empty($_POST['email'])) AND (!empty($_POST['isActive'])) AND (!empty($_POST['role'])) ){

						// Validation de l'adresse mail
						if (!secure($_POST['email'], 'email')){
							setAlert('danger', 'Gestion utilisateur', 'L\'adresse mail saisie n\'est pas une adresse valide !');
		                    header('Location:?section=adminDashboard');
		                    exit();
						}

						// Sécurisation des champs
						$firstName = ucfirst(strtolower(secure($_POST['firstName'])));
						$lastName = ucfirst(strtolower(secure($_POST['lastName'])));
						$email = strtolower(secure($_POST['email']));
						$role = secure($_POST['role']);
						$isActive = secure($_POST['isActive']);

						// Vérification de la disponibilité de l'adresse mail
						if (isEmailTaken($email, (int)secure($_POST['id']))) {
                            setAlert('warning', 'Gestion utilisateur', 'L\'adresse mail saisie est indisponible ou interdite !');
                            header('Location:?section=adminDashboard');
                            exit();
                        }

                        // Vérification du rôle
                        if ( ($role != 'Administrator') AND ($role != 'Proofreader') AND ($role != 'Candidate') ){
                        	setAlert('warning', 'Gestion utilisateur', 'Une erreur est survenue lors de l\'affectation du nouveau rôle de l\'utilisateur !');
                            header('Location:?section=adminDashboard');
                            exit();
                        }

                        // Vérification du statut
                        if ( ($isActive != 'true') AND ($isActive != 'false') ){
                        	setAlert('warning', 'Gestion utilisateur', 'Une erreur est survenue lors de l\'affectation de l\'activation de l\'utilisateur !');
                            header('Location:?section=adminDashboard');
                            exit();
                        }

                        // Préparation des données à mettre à jour
                        $newData = [
                            'firstName' => $firstName,
                            'lastName'  => $lastName,
                            'email'     => $email,
                            'isActive'  => $isActive,
                            'role'      => $role
                        ];

						// Mise à jour de l'utilisateur
                        if (updateUser((int)secure($_POST['id']), $newData, (int)secure($_SESSION['user']['id']))) {
                            setAlert('success', 'Gestion utilisateur', 'Le compte "'.$firstName.' '.$lastName.'" a correctement été mis à jour !');
                        } else {
                            setAlert('danger', 'Gestion utilisateur', 'Une erreur est survenue lors de la mise à jour du compte "'.$firstName.' '.$lastName.'" !');
                        }

                        header('Location:?section=adminDashboard');
                        exit();

					}else{
						setAlert('danger', 'Gestion utilisateur', 'Les champs "Prénom", "Nom", "Adresse email", "Compte activé", et "Type de compte" sont requis !');
	                    header('Location:?section=adminDashboard');
	                    exit();
					}

				}else{
					setAlert('danger', 'Gestion utilisateurs', 'Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Mise à jour du mot de passe
			}elseif($_POST['traitement'] == 'updateUserPassword'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				if (!empty($_POST['id'])){

					// Vérification des champs obligatoires
					if ( (!empty($_POST['newPassword'])) AND (!empty($_POST['confirmNewPassword'])) ){

						// Vérification de la concordance des mots de passe
						if ($_POST['newPassword'] != $_POST['confirmNewPassword']){
							setAlert('warning', 'Gestion utilisateur', 'Les mots de passe ne sont pas strictement identiques !');
	                    	header('Location:?section=adminDashboard');
	                    	exit();
						}

						// Vérification de la complexité du mot de passe
						if (!isPasswordComplex(secure($_POST['newPassword']), $passwordRequired['Length'], $passwordRequired['Lowercase'], $passwordRequired['Uppercase'], $passwordRequired['Digit'], $passwordRequired['Special'], $passwordRequired['Ambiguous'])) {
						    setAlert('warning', 'Gestion utilisateur', 'Le mot de passe fourni ne respecte pas les exigences de sécurité !');
		                    header('Location:?section=adminDashboard');
		                    exit();
						}

						// Préparation des données à mettre à jour
                        $newData = [
                            'password' => secure($_POST['newPassword'])
                        ];

                        // Récupération de l'utlilisateur
                    	$user = getUserById(secure($_POST['id']));

						if (updateUser((int)secure($_POST['id']), $newData, (int)secure($_SESSION['user']['id']))) {
                            setAlert('success', 'Gestion utilisateur', 'Le mot de passe de l\'utilisateur "'.$user['firstName'].' '.$user['lastName'].'" a été mis à jour !');
                        } else {
                            setAlert('danger', 'Gestion utilisateur', 'Une erreur est survenue pendant la mise à jour du mot de passe de l\'utilisateur "'.$user['firstName'].' '.$user['lastName'].'" !');
                        }

		                header('Location:?section=adminDashboard');
		                exit();

					}else{
						setAlert('danger', 'Gestion utilisateur', 'Les champs "Nouveau mot de passe" et "Confirmer le nouveau mot de passe" sont requis !');
	                    header('Location:?section=adminDashboard');
	                    exit();
					}

				}else{
					setAlert('danger', 'Gestion utilisateurs', 'Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Nettoyage des données d'inscriptions
			}elseif ($_POST['traitement'] == 'purgeUser'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

			    if (!empty($_POST['id'])){

					// Récupération de l'utlilisateur
                    $user = getUserById(secure($_POST['id']));

                    // Suppression des inscriptions de l'utilisateur
                    if ((deleteAllRegistrationsForUser(secure($_POST['id']))) AND (deleteAllRequestsForUser(secure($_POST['id'])))){
                    	setAlert('success', 'Gestion utilisateur', 'L\'utilisateur "'.$user['firstName'].' '.$user['lastName'].'" a correctement été purger !');
                    }else{
                    	setAlert('danger', 'Gestion utilisateur', 'Une erreur est survenue lors de la purge des données d\'inscriptions de l\'utilisateur "'.$user['firstName'].' '.$user['lastName'].'" !');
                    }

                    header('Location:?section=adminDashboard');
                    exit();

				}else{
					setAlert('danger', 'Gestion utilisateurs', 'Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Suppression d'un utilisateur
			}elseif ($_POST['traitement'] == 'deleteUser'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				if (!empty($_POST['id'])){

					// Récupération de l'utlilisateur
                    $user = getUserById(secure($_POST['id']));

					// Suppression du compte
                    if (deleteUser((int)secure($_POST['id']), (int)secure($_SESSION['user']['id']))) {
                        setAlert('success', 'Gestion utilisateur', 'L\'utilisateur "'.$user['firstName'].' '.$user['lastName'].'" a correctement été supprimé !');
                    } else {
                        setAlert('danger', 'Gestion utilisateur', 'Une erreur est survenue lors de la suppression de l\'utilisateur "'.$user['firstName'].' '.$user['lastName'].'" !');
                    }

                    header('Location:?section=adminDashboard');
                    exit();

				}else{
					setAlert('danger', 'Gestion utilisateurs', 'Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Création d'un examen
			}elseif($_POST['traitement'] == 'createExam'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				// Récupération de l'identifiant
			    if ( (!empty($_POST['generatingAnExamID'])) AND (!empty($_POST['examID'])) ){

			    	// Protection de l'identifiant de l'examen
				    if ($_POST['generatingAnExamID'] != $_POST['examID']){
				    	setAlert('danger', 'Examen', 'Une erreur est survenue pendant la récupération de l\'identifiant d\'examen');
	                    header('Location:?section=adminDashboard');
	                    exit();
				    }

				    // Récupération de l'id de l'examen
				    $examID = secure($_POST['examID']);

				    // Vérification de la présence d'examen portant le même nom
				    $examExists = examExists($test);
				    if ($examExists){
				    	setAlert('danger', 'Examen', 'L\'examen n°'.$examID.' existe déjà !');
                        header('Location:?section=adminDashboard');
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
                            header('Location:?section=adminDashboard');
                            exit();
                        }

                        // Création de l'examen avec le nom et le template
	                    $addExamToCsv = addExamToCsv($examID, $examName, $examTemplateName);

	                    if ($addExamToCsv){
	                    	setAlert('success', 'Examen', 'L\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName.' vient d’être généré !');
		                    logAction('addExam', 'Ajout de l\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName, $userId);
		                    header('Location:?section=adminDashboard');
		                    exit();
	                    }else{
	                    	setAlert('danger', 'Examen', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName);
		                    logAction('addExam', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examTemplateName, $userId);
		                    header('Location:?section=adminDashboard');
		                    exit();
	                    }

                        header('Location:?section=adminDashboard');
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
                            header('Location:?section=adminDashboard');
                            exit();
                        }

                        // Création du template
                    	$createExamTemplate = createExamTemplate($examNewTemplateName);

                    	if (!$createExamTemplate){
                    		setAlert('danger', 'Examen', 'Une erreur est survenue lors de la création du template n° '.$examNewTemplateName);
                            header('Location:?section=adminDashboard');
                            exit();
                    	}

                    	// Création de l'examen avec le nom et le template
	                    $addExamToCsv = addExamToCsv($examID, $examName, $examNewTemplateName);

	                    if ($addExamToCsv){
	                    	setAlert('success', 'Examen', 'L\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName.' vient d’être généré !');
		                    logAction('addExam', 'Ajout de l\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName, $userId);
		                    header('Location:?section=adminDashboard');
		                    exit();
	                    }else{
	                    	setAlert('danger', 'Examen', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName);
		                    logAction('addExam', 'Une erreur est survenue lors de la création de l\'examen n°'.$examID.' basé sur le template n°'.$examNewTemplateName, $userId);
		                    header('Location:?section=adminDashboard');
		                    exit();
	                    }

				    }

				header('Location:?section=adminDashboard');
			    exit();

			    }else{
			    	setAlert('danger', 'Examen', 'Une erreur est survenue pendant la récupération de l\'identifiant d\'examen');
                    header('Location:?section=adminDashboard');
                    exit();
			    }

			// Suppression d'un examen
			}elseif($_POST['traitement'] == 'deleteExam'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				if (!empty($_POST['id'])){

					// Tente la suppression
                    if (examExists(secure($_POST['id']))) {
                        deleteExamFromCsv(secure($_POST['id']));
                        setAlert('success', 'Gestion des examens', 'L’examen "'.secure($_POST['id']).' vient d\'être supprimé !');
                    }else{
                        setAlert('warning', 'Gestion des examens', 'Une erreur est survenue lors de la suppression de l\'examen "'.secure($_POST['id']).'" !');
                    }

                    header('Location:?section=adminDashboard');
                    exit();

				}else{
					setAlert('danger', 'Gestion des examens', 'Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Création d'une enregistration
			}elseif($_POST['traitement'] == 'createRegistration'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				// Vérification des champs obligatoires
				if ( (!empty($_POST['userId'])) AND (!empty($_POST['examId'])) AND (!empty($_POST['canSeeCorrection'])) ){

					// Vérification de l'existence de candidat
					if (!getUserById(secure($_POST['userId']))){
						setAlert('danger', 'Gestion des enregistrements', 'Le candidat sélectionné n\'est plus présent dans la base de données !');
                    	header('Location:?section=adminDashboard');
                    	exit();
					}

					// Vérification de l'existence de l'examen
					if (!getExamByID(secure($_POST['examId']))){
						setAlert('danger', 'Gestion des enregistrements', 'L\'examen sélectionné n\'est plus présent dans la base de données !');
                    	header('Location:?section=adminDashboard');
                    	exit();
					}

					// Sécurisation des données
                    $userId = secure($_POST['userId']);
                    $examId = secure($_POST['examId']);
                    $canSeeCorrection = secure($_POST['canSeeCorrection']);

                    // Récupération de l'utlilisateur
                    $user = getUserById($userId);

                    // Enregistrement de l'utilisateur
                    if ($canSeeCorrection == 'false'){
                        $addExamToUser = addExamToUser($userId, $examId, '');
                    }else{
                        $addExamToUser = addExamToUser($userId, $examId, $canSeeCorrection);
                    }
                    if ($addExamToUser) {
                        setAlert('success', 'Gestion des enregistrements', 'Le candidat "'.$user['firstName'].' '.$user['lastName'].'" a bien été inscrit à l\'examen "'.$examId.'" !');
                    } else {
                        setAlert('warning', 'Gestion des enregistrements', 'Le candidat "'.$user['firstName'].' '.$user['lastName'].'" est déjà inscrit à l\'examen "'.$examId.'" ou une erreur est survenue !');
                    }

                    header('Location:?section=adminDashboard');
                    exit();

				}else{
					setAlert('danger', 'Gestion des enregistrements', 'Les champs "Candidat", "Examen", et "Accès à la correction" sont requis !');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Mise à jour d'une enregistration
			}elseif($_POST['traitement'] == 'updateRegistration'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				if (!empty($_POST['id'])){

					// Vérification des champs obligatoires
					if (!empty($_POST['canSeeCorrection'])){

                        // Vérification des droits sur le corriger  
						if (($_POST['canSeeCorrection'] != 'false') AND ($_POST['canSeeCorrection'] != 'true') ){
							setAlert('danger', 'Gestion des enregistrements', 'Une erreur est survenue pendant le positionnement de la correction');
		                    header('Location:?section=adminDashboard');
		                    exit();
						}

						// Vérification de l'existence de l'enregistrement
						$registration = getRegistrationById(secure($_POST['id']));
						if (!$registration){
                            setAlert('warning', 'Gestion des enregistrements', 'Une erreur est survenue pendant la récupération de l\'enregistrement !');
                            header('Location:?section=adminDashboard');
                            exit();
						}

						// Récupération de l'utlilisateur
                    	$user = getUserById(secure($registration['user_id']));

                        // Mise à jour de l'enregistrement
                        $canSeeCorrection = strtolower(trim($_POST['canSeeCorrection'])) === 'true';
						$updateRegistration = updateRegistration(
						    secure($registration['user_id']),
						    secure($registration['exam_id']),
						    $canSeeCorrection
						);
                        if ($updateRegistration) {
                            setAlert('success', 'Gestion des enregistrements', 'L\'inscription du candidat "'.$user['firstName'].' '.$user['lastName'].'" à l\'examen "'.secure($registration['exam_id']).'"  a correctement été mise à jour !');
                        } else {
                            setAlert('warning', 'Gestion des enregistrements', 'Une erreur est survenue pendant la tentative de mise à jour de l\'inscription du candidat "'.$user['firstName'].' '.$user['lastName'].'" à l\'examen "'.secure($registration['exam_id']).'" !');
                        }
                        
                        header('Location:?section=adminDashboard');
                        exit();

					}else{
						setAlert('danger', 'Gestion des enregistrements', 'Le champ "Accès à la correction" est requis !');
	                    header('Location:?section=adminDashboard');
	                    exit();
					}

				}else{
					setAlert('danger', 'Gestion des enregistrements', 'Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Suppression d'une enregistration
			}elseif($_POST['traitement'] == 'deleteRegistration'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				if (!empty($_POST['id'])){

					// Vérification de l'existence de l'enregistrement
					$registration = getRegistrationById(secure($_POST['id']));
					if (!$registration){
                        setAlert('warning', 'Gestion des enregistrements', 'Une erreur est survenue pendant la récupération de l\'enregistrement !');
                        header('Location:?section=adminDashboard');
                        exit();
					}

					// Récupération de l'utlilisateur
                    $user = getUserById(secure($registration['user_id']));

					// Suppression de l'enregistrement
					$removeExamFromUser = removeExamFromUser(secure($registration['user_id']), secure($registration['exam_id']));
                    if ($removeExamFromUser) {
                        setAlert('success', 'Gestion des enregistrements', 'L\'inscription du candidat "'.$user['firstName'].' '.$user['lastName'].'" à l\'examen "'.secure($registration['exam_id']).'" a correctement été révoquée !');
                    }else{
                        setAlert('warning', 'Gestion des enregistrements', 'Une erreur est survenue pendant la révocation de l\'inscription du candidat "'.$user['firstName'].' '.$user['lastName'].'" à l\'examen "'.secure($registration['exam_id']).'" !');
                    }

                    header('Location:?section=adminDashboard');
                    exit();

				}else{
					setAlert('danger', 'Gestion des enregistrements', 'Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			// Nettoyage des enregistrements orphelins
			}elseif($_POST['traitement'] == 'cleanupOfOrphanRegistrations'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				// Nettoyage des inscriptions orphelines
                cleanInvalidRegistrations();
                setAlert('success', 'Gestion des enregistrements', "Les inscriptions orphelines ont correctement été nettoyées !");
                header('Location:?section=adminDashboard');
                exit();

			// Purge des logs
			}elseif($_POST['traitement'] == 'purgeLogs'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

				// Purge des logs
	            $purgeLogs = purgeLogs();
	            if ($purgeLogs) {
	                // Création de l'alerte
	                setAlert('success', 'Admin Dashboard', 'Les logs ont été purgés avec succès.');
	            } else {
	                // Création de l'alerte
	                setAlert('danger', 'Admin Dashboard', 'Échec lors de la purge des logs.');
	            }

	            header('Location:?section=adminDashboard');
                exit();

            // Traitement des demandes d'inscriptions
			}elseif ($_POST['traitement'] == 'viewUserRequest'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=adminDashboard');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=adminDashboard');
			        exit();
			    }

			    if (!empty($_POST['id'])){

					// Vérification des champs obligatoires
			    	if ( (!empty($_POST['adminReason'])) AND (!empty($_POST['action'])) ){

			    		// Sécurisation des données
			    		$id = secure($_POST['id']);
			    		$adminReason = secure($_POST['adminReason']);
			    		$action = secure($_POST['action']);

			    		// Récupération des informations sur la requête
			    		$applicationForRegistration = getRegistrationRequestById($id);

			    		// La demande d'inscription n'existe plus ou pas
			    		if (!$applicationForRegistration){
			    			setAlert('warning', 'Gestion des demandes d\'enregistrements', 'La demande d\'inscription n\'est plus disponible !');
	                    	header('Location:?section=adminDashboard');
	                    	exit();
			    		}

			    		// Vérification de la disponibilité de la demande d'inscription
			    		if (secure($applicationForRegistration['status']) != 'pending'){
			    			setAlert('warning', 'Gestion des demandes d\'enregistrements', 'La demande d\'inscription n\'est plus disponible !');
	                    	header('Location:?section=adminDashboard');
	                    	exit();
			    		}

			    		// Récupération des informations sur l'utilisateur
			    		$getUserById = getUserById(secure($applicationForRegistration['user_id']));

			    		// Vérification de l'existence de l'utilisateur
		    			if (!$getUserById){
		    				setAlert('warning', 'Gestion des demandes d\'enregistrements', 'L\'utilisateur n\'est plus disponible !');
	                    	header('Location:?section=adminDashboard');
	                    	exit();
		    			}

			    		// Sécurisation des informations de la demande d'inscription
			    		$sourceType = secure($applicationForRegistration['source_type']);
			    		$sourceId = secure($applicationForRegistration['source_id']);
			    		$canSeeCorrection = secure($applicationForRegistration['canSeeCorrection']) === 'true';

			    		// La demande est approuvée
			    		if ($action == 'approve'){

			    			// Inscription à un examen existant 
				    		if ($sourceType == 'exam'){

				    			// Vérification de l'existence de l'examen
				    			if (!examExists($sourceId)){
				    				logAction('registrationCreate', "L'examen : {$sourceId} n'existe pas ou plus !", $userId);
							        setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Une erreur est survenue pendant la récupération de l\'examen !');

							        // Mise à jour de la demande avec un statut refusée
					    			updateRequestRegistration(
									    $id,
									    [
									        'status' => 'rejected',
									        'adminMessage' => 'Une erreur est survenue pendant la récupération de l\'examen !'
									    ],
									    $_SESSION['user']['id'] ?? 'admin'
									);
		                    		header('Location:?section=adminDashboard');
		                    		exit();
				    			}

				    			// Mise à jour de l'inscription
				    			if (isUserRegistered(secure($applicationForRegistration['user_id']), $sourceId)['registered']) {

								    // Mise à jour de l'inscription
				    				$updateRegistration = updateRegistration(secure($applicationForRegistration['user_id']), $sourceId, $canSeeCorrection);

				    				if ($updateRegistration){

				    					// Mise à jour de la demande avec un statut accepté
							    		updateRequestRegistration(
										    $id,
										    [
										        'status' => 'approved',
										        'adminMessage' => $adminReason
										    ],
										    $_SESSION['user']['id'] ?? 'admin'
										);

										setAlert('success', 'Gestion des demandes d\'enregistrements', 'La demande d\'inscription a correctement été acceptée !');
					                    header('Location:?section=adminDashboard');
					                    exit();

				    				}else{

				    					// Mise à jour de la demande avec un statut refusée
						    			updateRequestRegistration(
										    $id,
										    [
										        'status' => 'rejected',
										        'adminMessage' => 'Une erreur est survenue pendant l\'inscription à l\'examen : '.$sourceId
										    ],
										    $_SESSION['user']['id'] ?? 'admin'
										);
			                    		header('Location:?section=adminDashboard');
			                    		exit();

				    				}

								// Création de l'inscription
								}else{

									// Création de l'inscription
								    $addExamToUser = addExamToUser(secure($applicationForRegistration['user_id']), $sourceId, $canSeeCorrection);

					    			// Vérification de la création de l'inscription
								    if (!$addExamToUser){
								    	logAction('registrationCreate', "Impossible de créer la demande sur l'examen : {$sourceId}", $userId);
								        setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Une erreur est survenue pendant l\'inscription à l\'examen : '.$sourceId);

								        // Mise à jour de la demande avec un statut refusée
						    			updateRequestRegistration(
										    $id,
										    [
										        'status' => 'rejected',
										        'adminMessage' => 'Une erreur est survenue pendant l\'inscription à l\'examen : '.$sourceId
										    ],
										    $_SESSION['user']['id'] ?? 'admin'
										);
			                    		header('Location:?section=adminDashboard');
			                    		exit();
								    }

								    // Mise à jour de la demande avec un statut accepté
						    		updateRequestRegistration(
									    $id,
									    [
									        'status' => 'approved',
									        'adminMessage' => $adminReason
									    ],
									    $_SESSION['user']['id'] ?? 'admin'
									);

									setAlert('success', 'Gestion des demandes d\'enregistrements', 'La demande d\'inscription a correctement été acceptée !');
				                    header('Location:?section=adminDashboard');
				                    exit();

								}

				    		// Création d'un examen, puis inscription
				    		}elseif($sourceType == 'template'){

				    			// Vérification de l'existence du template
				    			if (!examTemplateExists($sourceId)) {
							        logAction('registrationCreate', "Template inexistant : {$sourceId}", $userId);
							        setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Le template sélectionner n\'existe pas ou plus !');

							        // Mise à jour de la demande avec un statut refusée
					    			updateRequestRegistration(
									    $id,
									    [
									        'status' => 'rejected',
									        'adminMessage' => 'Le template sélectionner n\'existe pas ou plus !'
									    ],
									    $_SESSION['user']['id'] ?? 'admin'
									);
		                    		header('Location:?section=adminDashboard');
		                    		exit();
							    }

				    			// Création de l'examen
							    $examId = generateExamId();
							    $addExamToCsv = addExamToCsv($examId, $sourceId, $sourceId);

							    // Vérification de l'existence de l'examen
				    			if (!examExists($examId)){
				    				logAction('registrationCreate', "L'examen : {$examId} n'existe pas ou plus !", $userId);
							        setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Une erreur est survenue pendant la récupération de l\'examen !');

							        // Mise à jour de la demande avec un statut refusée
					    			updateRequestRegistration(
									    $id,
									    [
									        'status' => 'rejected',
									        'adminMessage' => 'Une erreur est survenue pendant la récupération de l\'examen !'
									    ],
									    $_SESSION['user']['id'] ?? 'admin'
									);
		                    		header('Location:?section=adminDashboard');
		                    		exit();
				    			}

				    			// Création de l'inscription
							    $addExamToUser = addExamToUser(secure($applicationForRegistration['user_id']), $examId, $canSeeCorrection);

				    			// Vérification de la création de l'inscription
							    if (!$addExamToUser){
							    	logAction('registrationCreate', "Impossible de créer la demande sur l'examen : {$examId}", $userId);
							        setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Une erreur est survenue pendant l\'inscription à l\'examen : '.$examId);

							        // Mise à jour de la demande avec un statut refusée
					    			updateRequestRegistration(
									    $id,
									    [
									        'status' => 'rejected',
									        'adminMessage' => 'Une erreur est survenue pendant l\'inscription à l\'examen : '.$examId
									    ],
									    $_SESSION['user']['id'] ?? 'admin'
									);
		                    		header('Location:?section=adminDashboard');
		                    		exit();
							    }

							    // Mise à jour de la demande avec un statut accepté
					    		updateRequestRegistration(
								    $id,
								    [
								        'status' => 'approved',
								        'adminMessage' => $adminReason
								    ],
								    $_SESSION['user']['id'] ?? 'admin'
								);

								setAlert('success', 'Gestion des demandes d\'enregistrements', 'La demande d\'inscription a correctement été acceptée !');
			                    header('Location:?section=adminDashboard');
			                    exit();

				    		// Le type de demande d'inscription est erroné
				    		}else{
				    			setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Une erreur s\'est produite durant le traitement de la demande d\'inscription ');
		                    	header('Location:?section=adminDashboard');
		                    	exit();
				    		}

			    		// La demande est refusée
			    		}elseif($action = 'reject'){

			    			// Mise à jour de la demande avec un statut refusée
			    			updateRequestRegistration(
							    $id,
							    [
							        'status' => 'rejected',
							        'adminMessage' => $adminReason
							    ],
							    $_SESSION['user']['id'] ?? 'admin'
							);

							setAlert('success', 'Gestion des demandes d\'enregistrements', 'La demande d\'inscription a correctement été refusée !');
		                    header('Location:?section=adminDashboard');
		                    exit();

			    		// Erreur de traitement
			    		}else{

			    			setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Une erreur s\'est produite durant le traitement de la demande d\'inscription ');
	                    	header('Location:?section=adminDashboard');
	                    	exit();

			    		}

			    	}else{
			    		setAlert('danger', 'Gestion des demandes d\'enregistrements', 'Une erreur s\'est produite avant le traitement de la demande d\'inscription ');
                    	header('Location:?section=adminDashboard');
                    	exit();
			    	}

				}else{
					setAlert('danger', 'Gestion des demandes d\'inscription, Une erreur s’est produite lors de la tentative de récupération de l’identifiant.');
                    header('Location:?section=adminDashboard');
                    exit();
				}

			}

		}

		// Traitement PHP GET
		if (!empty($_GET['traitement'])){

			// Génération d'un mot de passe sécurisé
			if ($_GET['traitement'] == 'generatePassword'){
				echo generatePassword($suggestedPassword['Length'], $suggestedPassword['Lowercase'], $suggestedPassword['Uppercase'], $suggestedPassword['Digit'], $suggestedPassword['Special'], $suggestedPassword['Ambiguous']);
				exit();

			// Génération d'un identifiant d'examen
			}elseif($_GET['traitement'] == 'generateExamID'){
				echo generateExamId();
                exit();
			}

		}

	}else{
		setAlert('danger', 'adminDashboard', 'Vous n\'êtes pas autorisé à accéder à cette fonctionnalité !');
		header('Location:?section='.$defaultPages['home']);
		exit();
	}

	// Que fais-tu encore ici ?
    header('Location:?section=adminDashboard');
    exit();

?>