<?php

	// Récupération du rôle
	$userRole = secure($_SESSION['user']['role']);

	// Récupération de l'identifiant de l'utilisateur
	$userId = secure($_SESSION['user']['id']);

	// Module de protection du compte
	if (!empty($_SESSION['login_datetime'])){

		// Récupération du dateTime de login
		$loginTime = new DateTime($_SESSION['login_datetime']);
		$now = new DateTime();
		$interval = $loginTime->diff($now);

		// Vérification du délai de modification du profil utilisateur
		// On autorise la modification si le temps écoulé est inférieur au délai de grâce + hysteresis
		// L'hysteresis permet de tolérer un léger dépassement pour éviter les blocages frustrants
		if (($interval->i >= ($protectAccountModule['sessionGracePeriodMinutes'] + $protectAccountModule['sessionGracePeriodHysteresisMinutes'])) || $interval->h !== 0){

			// Réactivation des accès sensibles
			if (!empty($_POST['sessionSecurity'])){
				if ($_POST['sessionSecurity'] == 'reload'){

					// ⚙️ Traitement CSRF
				    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				        $formId = $_POST['form_id'] ?? 'default_form';
				        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
				        if ($status === 'expired') {
				            destroyCsrfToken($formId);
				            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
				            header('Location:?section=myaccount');
				            exit();
				        }elseif($status === 'invalid') {
				            logCsrfFailure($_SERVER['REMOTE_ADDR']);
				            destroyCsrfToken($formId);
				            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
				            header('Location:?section=myaccount');
				            exit();
				        }else{
				            destroyCsrfToken($formId);
				        }
				    }else{
				        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
				        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
				        header('Location:?section=myaccount');
				        exit();
				    }

					if (!empty($_POST['password'])){

						// Vérification du mot de passe
						if (verifyUserLogin(secure($_SESSION['user']['email']), secure($_POST['password']))){

							// Activation du mode "🔒 Session sécurisée"
							$_SESSION['login_datetime'] = (new DateTime())->format('Y-m-d H:i:s');
							if ($sessionGracePeriodMinutes > 1){
								setAlert('success', 'Compte utilisateur', 'Accès aux fonctionnalités sensibles accordé pour '.$protectAccountModule['sessionGracePeriodMinutes'].' minutes.');
							}else{
								setAlert('success', 'Compte utilisateur', 'Accès aux fonctionnalités sensibles accordé pour '.$protectAccountModule['sessionGracePeriodMinutes'].' minute.');
							}

							// Remise à 0 des tentatives échouées si activées dans la configuration
							if ($protectAccountModule['resetFailedAttemptsForSensitiveAccessUnlockOnSuccess'] == true){
								unset($_SESSION['accountProtectionForFailedUnlock']);
							}

							header('Location:?section=myaccount');
							exit();

						// Tentative échouée de déverrouiller les accès sensibles
						}else{

							// Vérification du nombre de tentatives échouées 
							if (!empty($_SESSION['accountProtectionForFailedUnlock'])){

								// Incrémentation de la tentative échouée
								$_SESSION['accountProtectionForFailedUnlock']++;

								// Le nombre de tentatives a atteint la limite
								if ($_SESSION['accountProtectionForFailedUnlock'] >= $protectAccountModule['maxFailedAttemptsForSensitiveAccessUnlock']){
				        			setAlert('danger', 'Compte utilisateur', 'Le compte est désormais en accès restreint. Reconnectez-vous pour passer cette limitation. ');
				        			unset($_SESSION['login_datetime']);

				        		// Plus qu'une tentative avant d'atteindre la limite
				        		}elseif($_SESSION['accountProtectionForFailedUnlock'] >= ($protectAccountModule['maxFailedAttemptsForSensitiveAccessUnlock'] - 1)){
				        			setAlert('danger', 'Compte utilisateur', 'Votre mot de passe est incorrect ! Attention, encore une tentative ratée et le compte passe en accès restreint.');

				        		// Encore plusieurs tentatives avant d'atteindre la limite 
				        		}else{
				        			setAlert('danger', 'Compte utilisateur', 'Votre mot de passe est incorrect !');
				        		}

							}else{

								// Première tentative échouée 
								setAlert('danger', 'Compte utilisateur', 'Votre mot de passe est incorrect !');
								$_SESSION['accountProtectionForFailedUnlock'] = 1;

							}
							
							header('Location:?section=myaccount');
							exit();
						}
					}
				}
			}

			// Activation du mode "🔐 Vérification requise"
			setAlert('warning', 'Compte utilisateur', 'Aucune modification n\'a été tentée : 🔐 Vérification requise');
			header('Location:?section=myaccount');
			exit();

		}elseif ($interval->i >= $protectAccountModule['sessionGracePeriodHysteresisMinutes']){
			// ⏱️ Délai de grâce dépassé, mais encore dans l’hysteresis
		    // Activation du mode "🔒 Session sécurisée"
		    $_SESSION['login_datetime'] = (new DateTime())->format('Y-m-d H:i:s');
		}
		
	}else{

		// Activation du mode "🚫 Accès restreint"
		setAlert('danger', 'Compte utilisateur', 'Aucune modification n\'est permise : 🚫 Accès restreint');
		header('Location:?section=myaccount');
		exit();

	}

	// Le traitement PHP est autorisé pour les Administrateurs, Correcteurs et Candidats
	if ( ($userRole == 'Administrator') OR ($userRole == 'Proofreader') OR ($userRole == 'Candidate') ){

		// Traitement POST
		if (!empty($_POST['traitement'])){

			// Sauvegardes des informations personnelles du compte
			if (secure($_POST['traitement']) == 'updateUser'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=myaccount');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=myaccount');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=myaccount');
			        exit();
			    }

				// Récupération du compte à modifier
				if (!empty($_POST['id'])){

					if ( (!empty($_POST['firstName'])) && (!empty($_POST['lastName'])) && (!empty($_POST['email'])) ){
						
						// Vérification de l'adrese mail
						if (!secure($_POST['email'], 'email')){
							setAlert('warning', 'Compte utilisateur', 'L\'adresse mail saisie est incorrecte !');
							header('Location:?section=myaccount');
							exit();
						}

						// Sécurisation de la saisie
						$firstName = secure($_POST['firstName']);
						$lastName = secure($_POST['lastName']);
						$email = secure($_POST['email']);

						// Vérification de la disponibilité de l'adresse mail
						if (isEmailTaken($email, $userId)) {
		                    setAlert('warning', 'Compte utilisateur', 'Cette adresse email est déjà associée à un autre compte !');
		                    header('Location:?section=myaccount');
		                    exit();
		                }

		                // Modification des informations du compte
		                $updateUser = updateUser($userId, [
		                    'firstName' => $firstName,
		                    'lastName' => $lastName,
		                    'email' => $email
		                ], $userId);

		                if ($updateUser) {
		                    $_SESSION['user']['firstName'] = ucfirst(strtolower($firstName));
		                    $_SESSION['user']['lastName'] = ucfirst(strtolower($lastName));
		                    $_SESSION['user']['email'] = strtolower($email);
		                    setAlert('success', 'Compte utilisateur', 'Vos informations personnelles ont été mise à jour !');
		                } else {
		                    setAlert('danger', 'Compte utilisateur', 'Une erreur est survenue pendant la mise à jour de vos informations personnelles !');
		                }

		                header('Location:?section=myaccount');
                		exit();

					}else{
						setAlert('warning', 'Compte utilisateur', 'Veuillez saisir les camps "Prénom", "Nom" et "Adresse Mail" !');
						header('Location:?section=myaccount');
						exit();
					}

				}else{
					setAlert('danger', 'Compte utilisateur', 'Erreur lors de l\'obtention du compte avec lequel interagir !');
					header('Location:?section=myaccount');
					exit();
				}

			// Modification du mot de passe
			}elseif(secure($_POST['traitement']) == 'updatePassword'){

				// ⚙️ Traitement CSRF
			    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			        $formId = $_POST['form_id'] ?? 'default_form';
			        $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
			        if ($status === 'expired') {
			            destroyCsrfToken($formId);
			            setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
			            header('Location:?section=myaccount');
			            exit();
			        }elseif($status === 'invalid') {
			            logCsrfFailure($_SERVER['REMOTE_ADDR']);
			            destroyCsrfToken($formId);
			            setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
			            header('Location:?section=myaccount');
			            exit();
			        }else{
			            destroyCsrfToken($formId);
			        }
			    }else{
			        setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
			        logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
			        header('Location:?section=myaccount');
			        exit();
			    }

				// Récupération du compte à changer le mot de passe
				if (!empty($_POST['id'])){

					// Protection de la fonctionnalité du changement de mot de passe
					if (!empty($_SESSION['accountProtectionForBadPassword'])){
						if ($_SESSION['accountProtectionForBadPassword'] >= $protectAccountModule['maxFailedAttemptsForPasswordUnlock']){
							setAlert('danger', 'Compte utilisateur', 'La modification du mot de passe est désactivée pour la session en cours !');
							header('Location:?section=myaccount');
		                    exit();
						}
					}

					if ( (!empty($_POST['currentPassword'])) && (!empty($_POST['newPassword'])) && (!empty($_POST['confirmNewPassword'])) ){
						
						// Sécurisation de la saisie
						$currentPassword = secure($_POST['currentPassword']);
						$newPassword = secure($_POST['newPassword']);
						$confirmNewPassword = secure($_POST['confirmNewPassword']);

						// Vérification de la concordance des mots de passe
						if ($newPassword != $confirmNewPassword){
							setAlert('warning', 'Compte utilisateur', 'Les mots de passe fournis ne sont pas strictement les mêmes !');
		                    header('Location:?section=myaccount');
		                    exit();
						}

						// Vérification de la complexité du mot de passe
						if (!isPasswordComplex($newPassword, $passwordRequired['Length'], $passwordRequired['Lowercase'], $passwordRequired['Uppercase'], $passwordRequired['Digit'], $passwordRequired['Special'], $passwordRequired['Ambiguous'])) {
						    setAlert('warning', 'Compte utilisateur', 'Le mot de passe fourni ne respecte pas les exigences de sécurité !');
		                    header('Location:?section=myaccount');
		                    exit();
						}

						// Vérification du mot de passe
						if (!verifyUserLogin(secure($_SESSION['user']['email']), $currentPassword)){

							// Vérification du nombre de tentatives échouées 
							if (!empty($_SESSION['accountProtectionForBadPassword'])){

								// Incrémentation de la tentative échouée
								$_SESSION['accountProtectionForBadPassword']++;

								// Le nombre de tentatives a atteint la limite
								if ($_SESSION['accountProtectionForBadPassword'] >= $protectAccountModule['maxFailedAttemptsForPasswordUnlock']){
				        			setAlert('danger', 'Compte utilisateur', 'La modification du mot de passe est désactivée pour la session en cours. Reconnectez-vous pour passer cette limitation. ');

				        		// Plus qu'une tentative avant d'atteindre la limite
				        		}elseif($_SESSION['accountProtectionForBadPassword'] >= ($protectAccountModule['maxFailedAttemptsForPasswordUnlock'] - 1)){
				        			setAlert('danger', 'Compte utilisateur', 'Votre mot de passe actuel est incorrect ! Attention, encore une tentative ratée due au mot de passe actuel erroné et la modification du mot de passe sera désactivée pour la session en cours !');

				        		// Encore plusieurs tentatives avant d'atteindre la limite 
				        		}else{
				        			setAlert('danger', 'Compte utilisateur', 'Votre mot de passe actuel est incorrect !');
				        		}

							}else{

								// Première tentative échouée 
								setAlert('danger', 'Compte utilisateur', 'Votre mot de passe est incorrect !');
								$_SESSION['accountProtectionForBadPassword'] = 1;

							}

							header('Location:?section=myaccount');
		               	 	exit();

						}

						// Mise à jour du mot de passe 
						$updateUserPassword = updateUserPassword($userId, $currentPassword, $newPassword);
		                if ($updateUserPassword) {
		                    setAlert('success', 'Compte utilisateur', 'Le mot de passe de votre compte a été mis à jour !');
		                } else {
		                    setAlert('danger', 'Compte utilisateur', 'Une erreur est survenue pendant le changement de votre mot de passe !');
		                }

		                // Remise à 0 des tentatives échouées si activées dans la configuration
						if ($protectAccountModule['resetFailedAttemptsForPasswordUnlockOnSuccess'] == true){
							unset($_SESSION['accountProtectionForBadPassword']);
						}

		                header('Location:?section=myaccount');
		                exit();

					}else{
						setAlert('warning', 'Compte utilisateur', 'Veuillez saisir les camps "Mot de passe actuel", "Nouveau mot de passe" et "Confirmation du nouveau mot de passe" !');
						header('Location:?section=myaccount');
						exit();
					}

				}else{
					setAlert('danger', 'Compte utilisateur', 'Erreur lors de l\'obtention du compte avec lequel interagir !');
					header('Location:?section=myaccount');
					exit();
				}

			}

		}

		// Traitement GET
		if (!empty($_GET['traitement'])){

			// Génération d'un mot de passe
			if (secure($_GET['traitement']) == 'generatePassword'){
				echo generatePassword($suggestedPassword['Length'], $suggestedPassword['Lowercase'], $suggestedPassword['Uppercase'], $suggestedPassword['Digit'], $suggestedPassword['Special'], $suggestedPassword['Ambiguous']);
				exit();
			}

		}

	}

	// Que fais-tu encore ici ?
    header('Location:?section=myaccount');
    exit();

?>