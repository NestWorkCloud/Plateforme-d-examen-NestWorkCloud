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


	// Protection du compte
	if (!empty($_SESSION['login_datetime'])){

		$loginTime = new DateTime($_SESSION['login_datetime']);
		$now = new DateTime();
		$interval = $loginTime->diff($now);

		// Définition des modes d'accès
		if ($interval->i < $protectAccountModule['sessionGracePeriodMinutes'] && $interval->h === 0){

			// Mode : 🔒 Session sécurisée
			$sessionSecurity = 0;
			$sessionSecurityBadge = '<span class="badge bg-success">🔒 Session sécurisée</span>';
		}else{

			// Mode : 🔐 Vérification requise
			$sessionSecurity = 1;
			$sessionSecurityBadge = '<span class="badge bg-warning">🔐 Vérification requise</span>';
		}
	}else{

		// Mode : 🚫 Accès restreint
		$sessionSecurity = 2;
		$sessionSecurityBadge = '<span class="badge bg-danger">🚫 Accès restreint</span>';
	}

?>
<!-- Affichage du badge de sécurité -->
<div class="row">
  	<div class="col text-end">
	  	<?= $sessionSecurityBadge ?>
  	</div>
</div>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
        	<?php 

        		// Affichage des alertes
        		if (!empty($_SESSION['alert'])){
        	?>
        	<div class="alert alert-<?= secure($_SESSION['alert']['type']) ?> alert-dismissible fade show text-center" role="alert">
			    <strong><?= secure($_SESSION['alert']['strong']) ?></strong> <?= secure($_SESSION['alert']['message']) ?>
			    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
        	<?php
        			unset($_SESSION['alert']);
        		}

        		// Affichages des informations de comptes pour tous les types de compte
        		if ( ($userRole == 'Administrator') OR ($userRole == 'Proofreader') OR ($userRole == 'Candidate') ){
			?>
			<h1 class="display-6 text-center mb-4"><em>Mon compte</em></h1>
			<?php 

  				// Vérification du mode : 🚫 Accès restreint
  				if (!empty($_SESSION['accountProtectionForFailedUnlock'])){
  					if ($_SESSION['accountProtectionForFailedUnlock'] >= $protectAccountModule['maxFailedAttemptsForSensitiveAccessUnlock']){
  			?>
  			<div class="alert alert-danger fade show text-center" role="alert">
			    <strong>Protection du compte activé</strong></br> Le compte est désormais en accès restreint. Reconnectez-vous pour passer cette limitation.
			</div>
			<?php 
					}
  				}
  			?>
			<form action="?script=myaccount" method="POST">
				<h5 class="mb-3 mt-4 border-bottom pb-2">👤 Informations personnelles</h5>
				<div class="mb-3">
				  	<label class="form-label" for="inputFirstName"><font color="red">*</font> Prénom</label>
				  	<input type="text" class="form-control" id="inputFirstName" name="firstName" value="<?php if (!empty($_SESSION['user']['firstName'])){ echo secure($_SESSION['user']['firstName']); } ?>" required<?php if ($sessionSecurity != 0){ echo ' disabled'; } ?>>
				</div>
				<div class="mb-3">
				  	<label class="form-label" for="inputLastName"><font color="red">*</font> Nom</label>
				  	<input type="text" class="form-control" id="inputLastName" name="lastName" value="<?php if (!empty($_SESSION['user']['lastName'])){ echo secure($_SESSION['user']['lastName']); } ?>" required<?php if ($sessionSecurity != 0){ echo ' disabled'; } ?>>
				</div>
				<div class="mb-3">
				  	<label class="form-label" for="inputEmail"><font color="red">*</font> Adresse Mail</label>
				  	<input type="email" class="form-control" id="inputEmail" name="email" value="<?php if (!empty($_SESSION['user']['email'])){ echo secure($_SESSION['user']['email']); } ?>" required<?php if ($sessionSecurity != 0){ echo ' disabled'; } ?>>
				</div>
				<h5 class="mb-3 mt-4 border-bottom pb-2">🧑‍💼 Type de compte</h5>
				<div class="mb-3">
                    <label for="role" class="form-label">Type de compte</label>
                    <select class="form-select" id="role" disabled>
                        <option<?php if (!empty($userRole)){ if ($userRole == 'Administrator'){ echo ' selected'; } } ?>>Administrator (Administrateur)</option>
                        <option<?php if (!empty($userRole)){ if ($userRole == 'Proofreader'){ echo ' selected'; } } ?>>Proofreader (Correcteur)</option>
                        <option<?php if (!empty($userRole)){ if ($userRole == 'Candidate'){ echo ' selected'; } } ?>>Candidate (Candidat)</option>
                    </select>
                </div>
                <input type="hidden" name="traitement" value="updateUser" />
		      	<input type="hidden" name="id" value="<?= secure($_SESSION['user']['id']) ?>" />
                <div class="row">
				    <div class="col-md-6 d-grid gap-2">
				    	<?php 

				    		// Affichage du bouton de réactivation des accès sensible 
				    		if ($sessionSecurity == 1){
				    	?>
				    	<button class="btn btn-outline-primary" type="button" data-modalGroup="enableGroup" data-modalBranch="1" data-requestedModalLevel="1">🔓 Réactivation des accès sensibles</button>
				    	<?php

				    		// Affichage du bouton de sauvegarde des modifications
				    		}else{
				    	?>
				    	<button class="btn btn-primary" type="submit"<?php if ($sessionSecurity != 0){ echo ' disabled'; } ?>>💾 Sauvegarder les modifications</button>
				    	<?php
				    		}
				    	?>
				    </div>
				    <div class="col-md-6 d-grid gap-2">
				    	<input type="hidden" name="form_id" value="updateProfilForm">
						<input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('updateProfilForm')) ?>">
				        <button class="btn btn-secondary" type="button" data-modalGroup="passwordGroup" data-modalBranch="1" data-requestedModalLevel="1"<?php if ($sessionSecurity != 0){ echo ' disabled'; } ?>>🔐 Modifier le mot de passe</button>
				    </div>
				</div>
			</form>

			<!-- Modal de modification du mot de passe de l'utilisateur -->
			<div class="modal fade" id="updatePassword" tabindex="-1" data-modalGroup="passwordGroup" data-modalBranch="1" data-modalLevel="1">
			  	<div class="modal-dialog">
			    	<div class="modal-content">
			    		<form action="?script=myaccount" method="POST">
				      		<div class="modal-header">
				        		<h1 class="modal-title fs-5" id="updatePasswordLabel">Modification du mot de passe : </h1>
				        		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				      		</div>
				      		<div class="modal-body">
				      			<?php 

				      				// Vérification de la désactivation du modale de changement du mot de passe
				      				if (!empty($_SESSION['accountProtectionForBadPassword'])){
				      					if ($_SESSION['accountProtectionForBadPassword'] >= $protectAccountModule['maxFailedAttemptsForPasswordUnlock']){
				      			?>
				      			<div class="alert alert-danger fade show text-center" role="alert">
								    <strong>Protection du compte activé</strong></br> La fonctionnalité de modification du mot de passe a été désactivée pour protéger votre compte. Reconnectez-vous pour regagner cette fonctionnalité !
								</div>
								<?php 
										}
				      				}
				      			?>
				        		<div class="mb-3">
								  	<label class="form-label" for="inputCurrentPassword">Mot de passe actuel : </label>
								  	<input type="password" class="form-control" id="inputCurrentPassword" name="currentPassword" required<?php if (!empty($_SESSION['accountProtectionForBadPassword'])){ if ($_SESSION['accountProtectionForBadPassword'] >= $protectAccountModule['maxFailedAttemptsForPasswordUnlock']){ echo ' disabled';} } ?>>
								</div>
								<div class="mb-3">
								  	<label class="form-label" for="inputNewPassword">Nouveau mot de passe : </label>
								  	<input type="password" class="form-control" id="inputNewPassword" name="newPassword" required<?php if (!empty($_SESSION['accountProtectionForBadPassword'])){ if ($_SESSION['accountProtectionForBadPassword'] >= $protectAccountModule['maxFailedAttemptsForPasswordUnlock']){ echo ' disabled';} } ?>>
							  		<?php 

							  			// Affichage de la notice pour le mot de passe
							  			if (!empty($passwordRequired)){
							  				$passwordNotice = passwordNotice($passwordRequired);
										    echo '<div class="form-text">'.$passwordNotice.'</div>';
							  			}

							  		?>
								</div>
								<div class="mb-3">
								  	<label class="form-label" for="inputConfirmNewPassword">Confirmation du nouveau mot de passe : </label>
								  	<input type="password" class="form-control" id="inputConfirmNewPassword" name="confirmNewPassword" required<?php if (!empty($_SESSION['accountProtectionForBadPassword'])){ if ($_SESSION['accountProtectionForBadPassword'] >= $protectAccountModule['maxFailedAttemptsForPasswordUnlock']){ echo ' disabled';} } ?>>
								  	<?php 

							  			// Affichage de la notice pour le mot de passe
							  			if (!empty($passwordRequired)){
							  				$passwordNotice = passwordNotice($passwordRequired);
										    echo '<div class="form-text">'.$passwordNotice.'</div>';
							  			}

							  		?>
								</div>

								<div class="mb-3">
								  	<label for="inputPasswordSuggestion_userPasswordUpdateModal<?= secure($getUser['id']) ?>" class="form-label">Suggestion de mot de passe sécurisé : </label>
								  	<div class="input-group">
								  		<input type="text" class="form-control" for="inputPasswordSuggestion_userPasswordUpdateModal<?= secure($getUser['id']) ?>" value="<?= generatePassword($suggestedPassword['Length'], $suggestedPassword['Lowercase'], $suggestedPassword['Uppercase'], $suggestedPassword['Digit'], $suggestedPassword['Special'], $suggestedPassword['Ambiguous']); ?>" data-password data-passwordGenerate="inputPasswordSuggestion" data-passwordGenerateUrl="?script=myaccount&traitement=generatePassword" readonly disabled>
								    	<button type="button" class="btn btn-outline-secondary" data-copy title="Copier le mot de passe">📋 Copier</button>
								    	<button type="button" class="btn btn-outline-secondary" data-refresh-password title="Changer le mot de passe">♻️ Changer</button>
								  	</div>
								</div>

								
				      		</div>
				      		<div class="modal-footer">
				      			<input type="hidden" name="traitement" value="updatePassword" />
			      				<input type="hidden" name="id" value="<?= secure($_SESSION['user']['id']) ?>" />
			      				<input type="hidden" name="form_id" value="updatePasswordForm">
								<input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('updatePasswordForm')) ?>">
				        		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
				        		<button type="submit" class="btn btn-primary"<?php if (!empty($_SESSION['accountProtectionForBadPassword'])){ if ($_SESSION['accountProtectionForBadPassword'] >= $protectAccountModule['maxFailedAttemptsForPasswordUnlock']){ echo ' disabled';} } ?>>🔐 Modifier mon mot de passe</button>
				      		</div>
				      	</form>
			    	</div>
			  	</div>
			</div>
			<!-- Script pour le fonctionnement du bloque de suggesstion de mot de passe -->
			<script src="assets/js/function.generatePassword.js"></script>
			<?php
        		}

        		// Affichages des examens auquel le candidat est inscrit
        		if ($userRole == 'Candidate'){
        			$examens = getUserExams($userId);
			?>
			<h5 class="mb-3 mt-4 border-bottom pb-2"><?php if (count($examens) > 1){ echo '📄 Examens auxquels vous êtes inscrits'; }elseif(count($examens) == 1){ echo '📄 Examen auquel vous êtes inscrit'; }else{ echo '❌ Vous n\'êtes encore inscrit à aucun examen'; } ?></h5>
			<?php

					// Affichage des examens
					if (count($examens) > 0){ 

			?>
			<div class="mb-3">
            	<style>
					table {
					  	width: 100%;
					  	table-layout: fixed;
					  	border-collapse: collapse;
					}
					td {
					  	padding: 8px;
					  	vertical-align: top;
					}
					td:nth-child(1) { width: 32%; }
					td:nth-child(2) { width: 32%; }
					td:nth-child(3) { width: 26%; }
				</style>
				<table class="table">
				  	<tr>
				    	<td class="text-center">📄 Examen :</td>
				    	<td class="text-center">Date de parution :</td>
				    	<td class="text-center">Accès au corrigé :</td>
				  	</tr>
				  	<li class="list-group-item d-flex justify-content-between align-items-center">
				  	<?php
						foreach ($examens as $examen){
					?>
					  	<tr>
					   	 	<td class="text-center"><em><?= secure($examen['exam_id']) ?></em></td>
					    	<td class="text-center"><?= formatDateFr(secure($examen['date'])) ?></td>
					    	<td class="text-center"><?= $examen['canSeeCorrection'] ? '🔓 Accès autorisé' : '🔒 Accès interdit' ?></td>
					  	</tr>
					<?php
						}
					?>
				</table>
			</div>
			<?php
					}
        		}
        	?>

        	<!-- Modale de réactivation des accès sensibles -->
			<div class="modal fade" id="sessionModal" tabindex="-1" data-modalGroup="enableGroup" data-modalBranch="1" data-modalLevel="1">
			  	<div class="modal-dialog modal-dialog-centered">
			    	<div class="modal-content">
			    		<form action="?script=myaccount" method="POST">
				      		<div class="modal-header">
				        		<h5 class="modal-title" id="sessionModalLabel">🔓 Réactivation des accès sensibles</h5>
				        		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
				      		</div>
				      		<div class="modal-body">
				        		<p>Pour pouvoir modifier vos informations sensibles (données personnelles, mot de passe…), veuillez confirmer votre mot de passe.</p>
			          			<div class="mb-3">
			            			<input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
			          			</div>
			          			<button type="submit" class="btn btn-primary w-100">
			            			🔐 Réactiver les modifications sensibles
			          			</button>
				      		</div>
					      	<div class="modal-footer">
					        	<small class="text-muted">
					          		Cette vérification débloque temporairement l’accès aux fonctions sensibles pendant <?= $protectAccountModule['sessionGracePeriodMinutes'] ?> minute<?php if ($protectAccountModule['sessionGracePeriodMinutes'] > 1){ echo 's';} ?>, afin de renforcer la sécurité de votre compte.
					        	</small>
					      	</div>
					      	<input type="hidden" name="sessionSecurity" value="reload" />
					      	<input type="hidden" name="form_id" value="reactivationOfSensitiveAccessForm">
							<input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('reactivationOfSensitiveAccessForm')) ?>">
					    </form>
			    	</div>
			  	</div>
			</div>
        </div>
    </div>
</div>