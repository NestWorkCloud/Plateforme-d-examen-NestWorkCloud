<?php

	// Récupération du rôle
	$userRole = secure($_SESSION['user']['role']);

	// Récupération de l'identifiant de l'utilisateur
	$userId = secure($_SESSION['user']['id']);

	// La page est réservée exclusivement aux administrateurs
	if ($userRole != 'Administrator'){
		setAlert('danger', 'adminDashboard', 'Vous n\'êtes pas autorisé à accéder à cette fonctionnalité !');
		header('Location:?section='.$defaultPages['home']);
		exit();
	}

	// Génération d'un identifiant d'examen
	$newExamID = generateExamId();

?>
<!-- Structure du tableau de bord administrateur -->
<div class="container mt-5">
    <div class="position-relative mb-4">
        <h1 class="display-5 text-center">🧭 Espace administrateur</h1>
        <button type="button" class="btn btn-outline-secondary position-absolute top-0 end-0" data-modalGroup="configurationGroup" data-modalBranch="1" data-requestedModalLevel="1">
            ⚙️ Voir la configuration
        </button>
    </div>
    <p class="lead text-muted text-center">
        Bienvenue <?= secure($_SESSION['user']['firstName'].' '.$_SESSION['user']['lastName']) ?>, tout est prêt pour gérer les utilisateurs, examens et inscriptions.
    </p></br>
    <?php 

        // Récupération des alertes
        if (isset($_SESSION['alert'])){

    ?>
    <div class="alert alert-<?= secure($_SESSION['alert']['type']) ?> alert-dismissible fade show text-center" role="alert">
        <strong><?= secure($_SESSION['alert']['strong']) ?></strong> <?= secure($_SESSION['alert']['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php 

            unset($_SESSION['alert']);
        }
    ?>
    <!-- 🔢 Statistiques principales -->
    <div class="row text-center mb-5">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">👥 Utilisateurs</h5>
                    <p class="card-text fs-4"><?= countUsers() ?></p>
                    <button type="button" class="btn btn-secondary w-100" data-modalGroup="userGroup" data-modalBranch="1" data-requestedModalLevel="1">
                        🛠️ Gérer les utilisateurs
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">📄 Examens</h5>
                    <p class="card-text fs-4"><?= countExams() ?></p>
                    <button type="button" class="btn btn-secondary w-100" data-modalGroup="examGroup" data-modalBranch="1" data-requestedModalLevel="1">
                        🛠️ Gérer les examens
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">📥 Inscriptions</h5>
                    <p class="card-text fs-4"><?= countAllRegistrations() ?></p>
                    <div class="position-relative w-100">
                        <button type="button" class="btn btn-secondary w-100" data-modalGroup="registrationGroup" data-modalBranch="1" data-requestedModalLevel="1">
                            🛠️ Gérer les inscriptions
                        </button>
                        <?php
                            $pending = countRegistrationRequests(null, 'active');
                            if ($pending > 0){
                        ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $pending ?>
                            <span class="visually-hidden">demandes en attente</span>
                        </span>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ⚙️ Actions rapides -->
    <h5 class="mb-3 border-bottom pb-2">⚙️ Actions rapides</h5>
    <div class="row mb-4">
        <div class="col-md-4 mb-2">
            <button type="button" class="btn btn-secondary w-100" data-modalGroup="userGroup" data-modalBranch="2" data-requestedModalLevel="2">
                ✚ Créer un utilisateur
            </button>
        </div>
        <div class="col-md-4 mb-2">
            <button type="submit" class="btn btn-secondary w-100" data-modalGroup="examGroup" data-modalBranch="2" data-requestedModalLevel="2">
                ✚ Créer un examen
            </button>
        </div>
        <div class="col-md-4 mb-2">
            <button type="button" class="btn btn-secondary w-100" data-modalGroup="registrationGroup" data-modalBranch="2" data-requestedModalLevel="2">
                ✚ Créer une inscription
            </button>
        </div>
    </div>
    <!-- 🧾 Dernières inscriptions -->
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
        <h5 class="mb-0">📥 Dernières inscriptions</h5>
    </div>
    <div class="table-responsive p-1" data-container>
        <table id="latestNewsTable" class="table table-bordered table-hover table-striped align-middle text-nowrap" data-datatable="true" data-emptyrow="📭 Aucun candidat n’a encore été inscrit à un examen pour le moment.">
            <thead>
                <tr>
                    <td class="text-center">👤 Candidat</td>
                    <td class="text-center">📘 Examen</td>
                    <td class="text-center">📅 Date d’inscription</td>
                </tr>
            </thead>
            <tbody>
                <?php 

                    // Récupération des enregistrements
                    foreach (getAllRegistrations($logDisplayConfig['maxActiveRegistrations']) as $reg){

                        // Récupération de l'utilisateur
                        $UserById = getUserById($reg['user_id']);
                        if ($UserById){
                            $UserByIdDisplay = $UserById['firstName'].' '.$UserById['lastName'];
                        }else{
                            $UserByIdDisplay = '<s>Utilisateur supprimé</s>';
                        }
                ?>
                <tr>
                    <td class="text-center">👤 <?= secure($UserByIdDisplay) ?></td>
                    <td class="text-center">📘 n°<strong><?= secure($reg['exam_id']) ?></strong></td>
                    <td class="text-center">📅 <?= formatDateFr($reg['date']) ?></td>
                </tr>
                <?php 
                    }
                ?>
            </tbody>
        </table>
    </div>
    <div class="my-4"></div>
    <!-- 🧾 Historique ou notifications -->
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
        <h5 class="mb-0">🧾 Dernières activités</h5>
        <button type="button" class="btn btn-secondary" data-modalGroup="logGroup" data-modalBranch="1" data-requestedModalLevel="1">
            🧹 Purger les logs
        </button>
    </div>

    <div class="table-responsive p-1" data-container>
        <?php 

            // Fonction pour retrouver l'identité
            function getAlertUserbyId(string $id){
                // Récupération de l'identité de l'utilisateur déclencheur
                if (is_numeric(secure($id))){
                    $userTrigger = getUserById($id);
                    // Si l'utilisateur est introuvable (supprimé)
                    if ($userTrigger === null) {
                        return 'Utilisateur supprimé';
                    }
                    $userTrigger = $userTrigger['firstName'].' '.$userTrigger['lastName'];

                // L'utilisateur déclencheur est le système, ou alors il est inconnu
                }else{
                    if (secure($id) == 'system'){
                        $userTrigger = 'Système';
                    }else{
                        $userTrigger = 'Utilisateur inconnu';
                    }
                }
                return $userTrigger;
            }

            // Définition des emoji
            $emojiArray = array(
                'default' => '📄',
                'createUser' => '👤',
                'updateUser' => '🛠️',
                'deleteUser' => '🗑️',
                'login' => '🔐',
                'logout' => '🚪',
                'password_update' => '🔑',
                'createExam' => '📝',
                'publishExam' => '✅',
                'register' => '📧',
                'purgeLogs' => '🧹',
                'csrf_failure' => '🧨',
                'exam_access_denied' => '🧨',
                'file_include_failure' => '🧨',
                'systemInit' => '⚙️',
                'cleaningTheInscriptions' => '🧹',
                'cleaningUpRegistrationRequests' => '🧹'
            );

        ?>
        <table id="latestLogsTable" class="table table-bordered table-hover align-middle table-striped text-nowrap" data-datatable="true" data-emptyrow="📭 Aucun candidat n’a encore été inscrit à un examen pour le moment." data-order='[[0,"desc"]]'>
            <thead>
                <tr>
                    <td class="text-center">📅 Date</td>
                    <td class="text-center">⚡ Déclencheur</td>
                    <td class="text-center">👤 Utilisateur</td>
                    <td class="text-center">⚙️ Action effectuée</td>
                </tr>
            </thead>
            <tbody>
                <?php 

                    // Récupération des logs
                    foreach (getLastLogs($logDisplayConfig['maxLogRows']) as $log) {

                        // Récupération de l'emoji
                        if (array_key_exists(secure($log['action']), $emojiArray)){
                            $emoji = $emojiArray[secure($log['action'])];
                        }else{
                            $emoji = $emojiArray['default'];
                        }

                        // Récupération du nom de l'utilisateur déclencher
                        $userTrigger = secure(getAlertUserbyId(secure($log['user'])));

                        // Récupération de l'identité de la personne concernée par l'action
                        $targetRaw = $log['target'] ?? '';
                        $targetParts = explode("ID", $targetRaw);
                        $target = $targetRaw;
                        if (count($targetParts) >= 1){
                            if (strpos($log['target'], "l'utilisateur ID ") !== false){
                                $prefix = trim($targetParts[0]);
                                //var_dump($targetParts);
                                if (is_numeric(trim($targetParts[1]))){
                                    $idPart = trim($targetParts[1]);
                                    $target = secure($prefix).' '.secure(getAlertUserbyId($idPart));
                                }else{
                                    $trim = explode(" ", $targetParts[1]);
                                    $idPart = trim($trim[1]);
                                    $test = explode("ID $idPart", $targetRaw);
                                    $target = secure($prefix).' '.secure(getAlertUserbyId($idPart)).' '.secure($test['1']);
                                }
                            }
                        }

                        // Définition du trigger
                        if ($userTrigger == 'Système'){
                            $userTriggerDisplay = '<span class="badge bg-secondary">Système</span>';
                        }elseif($userTrigger == 'Utilisateur supprimé'){
                            $userTriggerDisplay = '<s>Utilisateur supprimé</s>';
                        }else{
                            $userTriggerDisplay = $userTrigger;
                        }

                        // Définition de la couleur
                        if (!empty($log['action'])){
                            if ($log['action'] === 'purgeLogs' OR $log['action'] === 'exam_access_denied'){
                                $trColorDisplay = 'table-warning';
                            }elseif($log['action'] === 'csrf_failure' OR $log['action'] === 'file_include_failure'){
                                $trColorDisplay = 'table-danger';
                            }elseif($log['action'] === 'systemInit'){
                                $trColorDisplay = 'table-secondary';
                            }
                        }
                ?>
                <tr<?php if (!empty($trColorDisplay)){ echo ' class="'.$trColorDisplay.'"'; unset($trColorDisplay); } ?>>
                    <td class="text-nowrap text-center"><?= '📅 '.formatDateFr(secure($log['timestamp'])) ?></td>
                    <td class="text-nowrap text-center"><?= $emoji.' <strong>' . secure($log['action']) . '</strong>'; ?></td>
                    <td class="text-nowrap text-center"><?= '👤 '.$userTriggerDisplay ?></td>
                    <td class="text-wrap text-start"><?= '⚙️ '.str_replace("Utilisateur supprimé", "<s>Utilisateur supprimé</s>", $target); ?></td>
                </tr>
                <?php 
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modale de gestion des utilisateurs -->
<div class="modal fade" id="userManagementModal" aria-labelledby="userManagementLabel" tabindex="-1" data-modalGroup="userGroup" data-modalBranch="1" data-modalLevel="1">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="userManagementLabel">👥 Gestion des utilisateurs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="mb-0"><em>📋 Liste des utilisateurs</em></h5>
                    <button type="button" class="btn btn-secondary" data-modalGroup="userGroup" data-modalBranch="2" data-requestedModalLevel="2">
                        ✚ Créer un utilisateur
                    </button>
                </div>
            	<div class="table-responsive p-1">
	                <table id="userGroupTable" class="table table-bordered table-hover table-striped table-sm align-middle" data-datatable="true" data-emptyrow="👤 Aucun utilisateur enregistré pour le moment.">
	                    <thead>
	                        <tr>
	                            <th class="text-center" style="width: 25%;">👤 Nom</th>
	                            <th class="text-center" style="width: 25%;">📧 Email</th>
	                            <th class="text-center" style="width: 15%;">🏷️ Type</th>
                                <th class="text-center text-nowrap" style="width: 5%;">🔓 Activation du compte</th>
	                            <th class="text-center" style="width: 30%;">⚙️ Actions</th>
	                        </tr>
	                    </thead>
	                    <tbody>
	                        <?php
	                        	foreach (getAllUsers() as $user){
	                        ?>
	                        <tr>
	                            <td class="text-center"><?= secure($user['firstName'].' '.$user['lastName']) ?></td>
	                            <td class="text-center"><?= secure($user['email']) ?></td>
	                            <td class="text-center">
	                            	<?php 

	                            		// Récupération du type de compte
	                            		if ($user['role'] == 'Administrator'){
	                            			echo 'Administrator (Administrateur)';
	                            		}elseif($user['role'] == 'Proofreader'){
	                            			echo 'Proofreader (Correcteur)';
	                            		}elseif($user['role'] == 'Candidate'){
	                            			echo 'Candidate (Candidat)';
	                            		}else{
	                            			echo 'Type de compte falsifié';
	                            		}

	                            	?>
	                            </td>
                                <td class="text-center">
                                    <?php 

                                        // Récupération de l'activation du compte
                                        if (isUserActive(secure($user['email']))){
                                            echo '<span class="text-success">🔓 Actif</span>';
                                        }else{
                                            echo '<span class="text-danger">🔒 Inactif</span>';
                                        }

                                    ?>
                                </td>
	                            <td class="text-center text-nowrap">
	                                <?php
	                                	if ($user['id'] !== secure($_SESSION['user']['id'])){
	                                ?>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="d-flex flex-column gap-1">
                                                <button type="button" class="btn btn-link text-decoration-none text-primary" title="Modifier l'utilisateur"
                                                data-modalGroup="userGroup" data-modalBranch="3" data-requestedModalLevel="2" data-modalRequestId="<?= $user['id'] ?>">
                                                    ✏️ Editer l'utilisateur
                                                </button>
                                                <button type="button" class="btn btn-link text-decoration-none text-warning" title="Purger les données"
                                                data-modalGroup="userGroup" data-modalBranch="4" data-requestedModalLevel="2" data-modalRequestId="<?= $user['id'] ?>">
                                                    🧹 Purger l'utilisateur
                                                </button>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <button type="button" class="btn btn-link text-decoration-none text-danger" title="Supprimer l'utilisateur"
                                                data-modalGroup="userGroup" data-modalBranch="5" data-requestedModalLevel="2" data-modalRequestId="<?= $user['id'] ?>">
                                                    🗑️ Supprimer l'utilisateur
                                                </button>
                                            </div>
                                          </div>
	                                <?php
	                            		}else{
	                            	?>
	                                	<span class="badge bg-secondary">Votre compte</span>
	                                <?php
	                            		}
	                            	?>
	                            </td>
	                        </tr>
	                        <?php
	                    		}
	                   	 	?>
	                    </tbody>
	                </table>
	            </div>
            </div>
            <div class="modal-footer justify-content-end flex-wrap">
                <div>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                        ❌ Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modale de gestion des examens -->
<div class="modal fade" id="examManagementModal" aria-labelledby="examManagementLabel" tabindex="-1" data-modalGroup="examGroup" data-modalBranch="1" data-modalLevel="1">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="examManagementLabel">📄 Gestion des examens</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="mb-0"><em>📋 Liste des examens</em></h5>
                    <button class="btn btn-secondary" data-modalGroup="examGroup" data-modalBranch="2" data-requestedModalLevel="2">
                        <i class="fa-solid fa-plus"></i> Créer un examen
                    </button>
                </div>
            	<div class="table-responsive p-1">
                    <table id="accueilTable" class="table table-bordered align-middle table-striped text-nowrap table-sm" data-datatable="true" data-emptyrow="📭 Il n’y a actuellement aucun examen enregistré.">
                        <thead>
                            <tr>
                                <th class="text-center">📋 Détails de l'examen</th>
                                <th class="text-center">📅 Date contextuelle</th>
                                <th class="text-center">⚙️ Action(s)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                                // Récupération des examens
                                $examList = getExamList();

                                // Récupération des examens
                                foreach($examList as $examUnit){

                            ?>
                            <tr>
                                <td>
                                    <div class="container-fluid">
                                        <div class="row justify-content-center">
                                            <div class="col-auto">
                                                <div class="d-flex flex-column gap-2">
                                                    <div class="d-flex align-items-baseline gap-3">
                                                        <div class="flex-shrink-0 text-end" style="min-width: 140px;">
                                                            <em>Identifiant de l'examen:</em>
                                                        </div>
                                                        <div class="flex-grow-1 text-start text-break">
                                                            <em><?= secure($examUnit['id']) ?></em>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-baseline gap-3">
                                                        <div class="flex-shrink-0 text-end" style="min-width: 140px;">
                                                            <em>Nom de l'examen :</em>
                                                        </div>
                                                        <div class="flex-grow-1 text-start text-break">
                                                            <em><?= secure($examUnit['name']) ?></em>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-baseline gap-3">
                                                        <div class="flex-shrink-0 text-end" style="min-width: 140px;">
                                                            <em>Template de l'examen :</em>
                                                        </div>
                                                        <div class="flex-grow-1 text-start text-break">
                                                            <em><?= secure($examUnit['template']) ?></em>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="container-fluid">
                                        <div class="row justify-content-center">
                                            <div class="col-auto">
                                                <div class="d-flex flex-column gap-2">
                                                    <div class="d-flex align-items-baseline gap-3">
                                                        <div class="flex-shrink-0 text-end" style="min-width: 140px;">
                                                            <em>Date de parution :</em>
                                                        </div>
                                                        <div class="flex-grow-1 text-start text-break">
                                                            <em><?= formatDateFr(secure($examUnit['timestamp'])) ?></em>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-3 flex-nowrap">
                                        <div class="d-flex flex-column gap-1">
                                            <a href="?section=sujetNewExamen&examID=<?= secure($examUnit['id']) ?>&examMode=examTopic" target="_examen_<?= secure($examUnit['id']) ?>" class="btn btn-link text-decoration-none text-primary"><em>📄 Consulter le sujet</em></a>
                                            <a href="?section=sujetNewExamen&examID=<?= secure($examUnit['id']) ?>&examMode=examAnswerKey" target="_corrig_<?= secure($examUnit['id']) ?>" class="btn btn-link text-decoration-none text-success"><em>🧾 Consulter le corrigé</em></a>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <button type="button" class="btn btn-link text-decoration-none text-danger" data-modalGroup="examGroup" data-modalBranch="3" data-requestedModalLevel="2" data-modalRequestId="<?= secure($examUnit['id']) ?>">
                                                <em>🗑️ Supprimer l'examen</em>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-end flex-wrap">
                <div>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                        ❌ Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modale de gestion des inscriptions -->
<div class="modal fade" id="registrationManagementModal" aria-labelledby="registrationManagementLabel" tabindex="-1" data-modalGroup="registrationGroup" data-modalBranch="1" data-modalLevel="1">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="registrationManagementLabel">📥 Gestion des inscriptions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="mb-0"><em>📋 Liste des inscriptions</em></h5>
                    <button type="button" class="btn btn-secondary" data-modalGroup="registrationGroup" data-modalBranch="2" data-requestedModalLevel="2">
                        ✚ Créer une inscription
                    </button>
                </div>
            	<div class="table-responsive p-1">
	                <table id="registerGroupTable" class="table table-bordered table-hover table-striped table-sm align-middle" data-datatable="true" data-emptyrow="📝 Aucune inscription n’a été trouvée.">
	                    <thead class="table-light">
	                        <tr>
	                            <th class="text-center">👤 Utilisateur</th>
	                            <th class="text-center">🎓 Examen</th>
	                            <th class="text-nowrap text-center">📅 Date</th>
	                            <th class="text-nowrap text-center">🔓 Corrigé visible</th>
	                            <th class="text-nowrap text-center">⚙️ Actions</th>
	                        </tr>
	                    </thead>
	                    <tbody>
	                        <?php 
	                        	foreach (getAllRegistrations() as $reg){
	                        		$userRegistrations = getUserById(secure($reg['user_id']));

	                        ?>
	                        <tr>
	                            <td class="text-center">
	                            	<?php

	                            		// Récupération de l'utilisateur
	                            		if ($userRegistrations){
	                            			echo secure($userRegistrations['firstName'].' '.$userRegistrations['lastName']);
	                            		}else{
	                            			echo '<s>Utilisateur supprimé</s>';
	                            		}

	                            	?>
	                            </td>
	                            <td class="text-center text-nowrap"><?= secure($reg['exam_id']) ?></td>
	                            <td class="text-center text-nowrap"><?= formatDateFr(secure($reg['date'])) ?></td>
	                            <td class="text-center text-nowrap">
	                            	<?php
	                            		
	                            		if ($reg['canSeeCorrection'] == 'true'){
	                            			echo '🔓 Accès à la correction autorisé';
	                            		}else{
	                            			echo '🔒 Accès à la correction révoqué';
	                            		}

	                            	?>	
	                            </td>
	                            <td class="text-nowrap text-center">
                                    <button type="button" class="btn btn-link text-decoration-none" data-modalGroup="registrationGroup" data-modalBranch="3" data-requestedModalLevel="2" data-modalRequestId="<?= $reg['id'] ?>">
                                        ✏️ Modifier
                                    </button>
                                    <button type="button" class="btn btn-link text-decoration-none text-danger" data-modalGroup="registrationGroup" data-modalBranch="4" data-requestedModalLevel="2" data-modalRequestId="<?= $reg['id'] ?>">
                                        🗑️ Supprimer
                                    </button>
	                            </td>
	                        </tr>
	                        <?php
	                    		}
	                    	?>
	                    </tbody>
	                    <tfoot>
                            <tr>
                                <td colspan="5" class="text-center">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="position-relative">
                                                <button type="button" class="btn btn-secondary w-100" data-modalGroup="groupOfRegistrationRequests" data-modalBranch="1" data-requestedModalLevel="2">
                                                    📑 Afficher les demandes d'inscriptions
                                                    <?php
                                                        $pending = countRegistrationRequests(null, 'active');
                                                        if ($pending > 0){
                                                    ?>
                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                        <?= $pending ?>
                                                        <span class="visually-hidden">demandes en attente</span>
                                                    </span>
                                                    <?php
                                                        }
                                                    ?>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <form action="?script=adminDashboard" method="POST">
                                                <input type="hidden" name="traitement" value="cleanupOfOrphanRegistrations">
                                                <input type="hidden" name="form_id" value="cleanupOfOrphanRegistrationsForm">
                                                <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('cleanupOfOrphanRegistrationsForm')) ?>">
                                                <button type="submit" class="btn btn-outline-secondary w-100">
                                                    🧹 Nettoyer les inscriptions orphelines
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
	            		</tfoot>
	                </table>
	            </div>
            </div>
            <div class="modal-footer justify-content-end flex-wrap">
                <div>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                        ❌ Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modale de gestion des demandes d'inscription -->
<div class="modal fade" id="managementOfRegistrationRequestsModal" aria-labelledby="managementOfRegistrationRequestsLabel" tabindex="-1" data-modalGroup="groupOfRegistrationRequests" data-modalBranch="1" data-modalLevel="2">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="managementOfRegistrationRequestsLabel">📭 Gestion des demandes d'inscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="mb-0"><em>📋 Liste des demandes d'inscriptions</em></h5>
                </div>
                <div class="table-responsive p-1">
                    <table id="registrationRequestTable" class="table table-bordered table-hover table-striped table-sm align-middle" data-datatable="true" data-emptyrow="📥 Aucune demande d'inscription en attente.">
                        <thead>
                            <tr>
                                <th class="text-center" style="white-space: nowrap;">🎓 Source</th>
                                <th class="text-center" style="white-space: nowrap;">🔓 Visibilité du corrigé</th>
                                <th class="text-center" style="white-space: nowrap;">📅 Dernière mise à jour</th>
                                <th class="text-center" style="white-space: nowrap;">⏳ Statut</th>
                                <th class="text-center" style="white-space: nowrap;">⚙️ Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $userRequests = getRegistrationRequests(null, 'active');
                                if (!empty($userRequests)){
                                    foreach ($userRequests as $userRequest){
                            ?>
                            <tr>
                                <td class="text-center" style="white-space: nowrap;">
                                    <?php 
                                        if (strtolower(secure($userRequest['source_type'])) == 'exam'){
                                            echo 'Examen n°'.secure($userRequest['source_id']);
                                        }elseif(strtolower(secure($userRequest['source_type'])) == 'template'){
                                            echo 'Template n°'.secure($userRequest['source_id']);
                                        }
                                    ?>
                                </td>
                                <td class="text-center" style="white-space: nowrap;">
                                    <?php 
                                        if (trim($userRequest['canSeeCorrection']) === 'true'){
                                            echo '🔓 Accès à la correction autorisé';
                                          }else{
                                            echo '🔒 Accès à la correction révoqué';
                                          }
                                    ?>
                                </td>
                                <td class="text-center" style="white-space: nowrap;"><?= formatDateFr(secure($userRequest['updated_at'])) ?></td>
                                <td class="text-center" style="white-space: nowrap;">
                                    <?php
                                        if (strtolower(secure($userRequest['status'])) == 'pending'){
                                            echo '<span class="badge bg-warning text-dark">⏳ En attente</span>';
                                        }elseif(strtolower(secure($userRequest['status'])) == 'approved'){
                                            echo '<span class="badge bg-success">✅ Acceptée</span>';
                                        }elseif(strtolower(secure($userRequest['status'])) == 'rejected'){
                                            echo '<span class="badge bg-danger">🚫 Refusée</span>';
                                        }
                                    ?>
                                </td>
                                <td class="text-center" style="white-space: nowrap;">
                                    <button type="button" class="btn btn-link text-decoration-none" data-modalGroup="groupOfRegistrationRequests" data-modalBranch="2" data-requestedModalLevel="3" data-modalRequestId="<?= secure($userRequest['id']) ?>">📋 Afficher la demande d'inscription</button>
                                </td>
                            </tr>
                            <?php
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-between flex-wrap">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                        ⬅️ Retour
                    </button>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                        ❌ Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modale de purge des logs -->
<div class="modal fade" id="purgeLogsModal" aria-labelledby="purgeLogsLabel" tabindex="-1" data-modalGroup="logGroup" data-modalBranch="1" data-modalLevel="1">
    <div class="modal-dialog modal-lg">
        <form action="?script=adminDashboard" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="purgeLogsLabel">Confirmation de la purge des logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                Cette action va <strong>supprimer définitivement</strong> tous les logs du système.</br>  
                Cela inclut les connexions, modifications, créations et autres activités enregistrées.</br></br>
                ⚠️ <strong>Attention :</strong> cette opération est irréversible.  
                Êtes-vous sûr de vouloir purger les logs ?
            </div>
            <div class="modal-footer justify-content-between flex-wrap">
                <input type="hidden" name="traitement" value="purgeLogs">
                <input type="hidden" name="form_id" value="purgeLogsForm">
                <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('purgeLogsForm')) ?>">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                        ❌ Fermer
                    </button>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">🧹 Purger les logs</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modale de création des utilisateurs -->
<div class="modal fade" id="userCreationModal" aria-labelledby="userCreationLabel" tabindex="-1" data-modalGroup="userGroup" data-modalBranch="2" data-modalLevel="2">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="userCreationLabel">👤 Formulaire de création d'utilisateurs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=adminDashboard">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="inputFirstName"><font color="red">*</font> Prénom</label>
                            <input type="text" class="form-control" id="inputFirstName" name="firstName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="inputLastName"><font color="red">*</font> Nom</label>
                            <input type="text" class="form-control" id="inputLastName" name="lastName" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="inputEmail"><font color="red">*</font> Adresse email</label>
                        <input type="email" class="form-control" id="inputEmail" name="email" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="selectIsActive">Activation du compte</label>
                            <select class="form-select" id="selectIsActive" name="isActive">
                                <option value="true" selected>Oui</option>
                                <option value="false">Non</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="selectRole">Type de compte</label>
                            <select class="form-select" id="selectRole" name="role">
                                <option value="Administrator">Administrateur</option>
                                <option value="Proofreader">Correcteur</option>
                                <option value="Candidate" selected>Candidat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
					  	<label for="inputPasswordSuggestion" class="form-label">Suggestion de mot de passe sécurisé : </label>
					  	<div class="input-group">
					  		<input type="text" class="form-control" for="inputPasswordSuggestion" value="<?= generatePassword($suggestedPassword['Length'], $suggestedPassword['Lowercase'], $suggestedPassword['Uppercase'], $suggestedPassword['Digit'], $suggestedPassword['Special'], $suggestedPassword['Ambiguous']); ?>" data-password data-passwordGenerate="inputPasswordSuggestion" data-passwordGenerateUrl="?script=adminDashboard&traitement=generatePassword" readonly disabled>
					    	<button type="button" class="btn btn-outline-secondary" data-copy title="Copier le mot de passe">📋 Copier</button>
					    	<button type="button" class="btn btn-outline-secondary" data-refresh-password title="Changer le mot de passe">♻️ Changer</button>
					  	</div>
					</div>
                    <div class="mb-3">
                        <label class="form-label" for="inpuPpassword"><font color="red">*</font> Mot de passe</label>
                        <input type="password" class="form-control" id="inpuPpassword" name="password" required>
                        <?php 

				  			// Affichage de la notice pour le mot de passe
				  			if (!empty($passwordRequired)){
				  				$passwordNotice = passwordNotice($passwordRequired);
							    echo '<div class="form-text">'.$passwordNotice.'</div>';
				  			}

				  		?>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="createUser">
                    <input type="hidden" name="form_id" value="createUserForm">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('createUserForm')) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            ✚ Créer l’utilisateur
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modale de création des examens -->
<?php

    // Génération d'un identifiant d'examen
    $generateExamId = generateExamId();
?>
<div class="modal fade" id="creatingAReviewModal" aria-labelledby="creatingAReviewLabel" tabindex="-1" data-modalGroup="examGroup" data-modalBranch="2" data-modalLevel="2">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="creatingAReviewLabel">🎓 Formulaire de création d’examens</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=adminDashboard">
                <div class="modal-body">
                    <h5 class="mb-3 border-bottom pb-2">📋 Examen</h5>
                    <div class="mb-3">
                        <label for="examIDCreatingAReviewModalInput" class="form-label">Identifiant de l’examen : </label>
                        <div class="input-group">
                            <input type="text" id="examIDCreatingAReviewModalInput" name="examID" class="form-control flex-fill w-70" value="<?= $generateExamId ?>" data-examGenerate="idInput" data-examGenerateUrl="?script=accueil&traitement=generateExamID" readonly style="background-color: #e9ecef; opacity: 1;" />
                            <button class="btn btn-outline-success flex-fill w-30" type="button" id="examIDCreatingAReviewModalButton" data-examGenerate="idButton">♻️ Changer</button>
                        </div>
                        <div class="form-text" id="examIDCreatingAReviewModalText">Ce champ est non modifiable. Un identifiant valide est généré par défaut. Utilisez ♻️ Changer uniquement si vous souhaitez le remplacer.</div>
                    </div>
                    <div class="mb-3">
                        <label for="examNameCreatingAReviewModalInput" class="form-label">Nom de l’examen : </label>
                        <div class="input-group">
                            <input type="text" id="examNameCreatingAReviewModalInput" name="examName" class="form-control flex-fill w-70" value="Examen <?= $generateExamId ?>" data-examGenerate="nameInput" />
                            <button class="btn btn-outline-success flex-fill w-30" type="button" id="examNameCreatingAReviewButton" data-examGenerate="nameButton">♻️ Réinitialiser</button>
                        </div>
                        <div class="form-text" id="examNameCreatingAReviewModalText">Nom complet tel qu’il apparaîtra dans la liste des examens. Si ce champ est vide, l’identifiant sera utilisé comme nom.</div>
                    </div>
                    <h5 class="mb-3 mt-4 border-bottom pb-2">🗂️ Template</h5>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="examTemplateCheckbox" name="examTemplateMode" data-templateMode="checkbox" />
                        <label class="form-check-label" for="examTemplateCheckbox">
                            Utiliser un template d'examen déjà existant
                        </label>
                        <div class="form-text" id="examTemplateText">
                            Cochez cette case pour sélectionner un modèle existant au lieu d’en créer un nouveau.
                        </div>
                    </div>
                    <div id="templateCreationBlock" class="d-none mb-3" data-templateMode="create">
                        <label for="examCreateTemplateInput" class="form-label">Nom du nouveau template</label>
                        <input type="text" id="examCreateTemplateInput" name="examNewTemplateName" class="form-control" data-templateMode="input" />
                        <div id="examCreateTemplateText" class="form-text">
                            Si ce champ est vide, le nom de l’examen sera utilisé comme nom de template.
                        </div>
                        <div id="examCreateTemplateInputError" class="invalid-feedback" data-templateMode="inputError">
                            Ce nom de template existe déjà. Veuillez en choisir un autre ou le sélectionner dans la liste.
                        </div>
                    </div>
                    <div id="templateSelectionBlock" class="d-none mb-3" data-templateMode="select">

                        <div class="table-responsive pt-1">
                            <table id="creatingAReviewTable" class="table table-striped table-bordered table-hover align-middle text-nowrap" data-datatable="true" data-emptyrow="📭">
                                <thead>
                                    <tr>
                                        <th class="text-center">📋 Détails du template</th>
                                        <th class="text-center">🎯 Sélection du template</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $templates = array_filter(scandir(EXAM_DIR_PATH), function($item) {
                                            return is_dir(EXAM_DIR_PATH . '/' . $item) && $item !== '.' && $item !== '..';
                                        });
                                        foreach ($templates as $folderName){
                                            $templateId = htmlspecialchars($folderName);
                                            $templateLabel = htmlspecialchars(pathinfo($folderName, PATHINFO_FILENAME));
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <div class="d-grid gap-1" style="grid-template-columns: auto 1fr;">
                                                <div class="text-end"><em>Nom du template  :</em></div>
                                                <div class="text-start text-break"><em><?= $templateLabel ?></em></div>
                                                <div class="text-end"><em>Date de création :</em></div>
                                                <div class="text-start text-break"><em><?= formatDateFr(filectime(secure(EXAM_DIR_PATH . '/' . $folderName))) ?></em></div>
                                                <div class="text-end"><em>Dernière modification :</em></div>
                                                <div class="text-start text-break"><em><?= formatDateFr(filemtime(secure(EXAM_DIR_PATH . '/' . $folderName))) ?></em></div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check d-inline-block">
                                                <input class="form-check-input" type="radio" name="examTemplateSelect" id="templateRadio<?= $templateLabel ?>" value="<?= $templateLabel ?>" data-templateMode="radio">
                                                <label class="form-check-label" for="templateRadio<?= $templateLabel ?>">Sélectionner</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php   
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="createExam">
                    <input type="hidden" name="generatingAnExamID" data-examGenerate="nameSecureInput" value="<?= $generateExamId ?>">
                    <input type="hidden" name="form_id" value="creatingAReviewForm">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('creatingAReviewForm')) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary" data-templateMode="button">
                            <i class="fa-solid fa-plus"></i> Créer l'examen
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modale de création des inscriptions -->
<div class="modal fade" id="registrationCreationModal" aria-labelledby="registrationCreationLabel" tabindex="-1" data-modalGroup="registrationGroup" data-modalBranch="2" data-modalLevel="2">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="?script=adminDashboard" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="registrationCreationLabel">📥 Formulaire de création d'inscriptions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="addRegistration">
                    <div class="mb-3">
                        <label class="form-label" for="selectUserId_registrationCreationModal"><font color="red">*</font> Candidat</label>
                        <select class="form-select" id="selectUserId_registrationCreationModal" name="userId" required>
                            <option value="" disabled selected>Choisir un candidat</option>
                            <?php

                            	// Récupération des candidats
                            	foreach (getAllUsers() as $user){
                                	if ($user['role'] === 'Candidate'){
                            ?>
                            <option value="<?= secure($user['id']) ?>">
                                <?= secure($user['firstName'] . ' ' . $user['lastName']) ?>
                            </option>
                            <?php
                            		}
                        		}
                        	?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="selectExamId_registrationCreationModal"><font color="red">*</font> Examen</label>
                        <select class="form-select" id="selectExamId_registrationCreationModal" name="examId" required>
                            <option value="" disabled selected>Choisir un examen</option>
                            <?php

                            	// Récupération des examens de l'utilisateur connecté
                                $userId = $_SESSION['user']['id'] ?? null;
                                $alreadyRegistered = $userId ? array_column(getUserExams($userId), 'exam_id') : [];

                                foreach (getExamList() as $exam){
                                    if (!in_array($exam['id'], $alreadyRegistered)){
                            ?>
                            <option value="<?= secure($exam['id']) ?>">
                                (<?= secure($exam['id']) ?>)
                            </option>
                            <?php
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="selectCanSeeCorrection_registrationCreationModal"><font color="red">*</font> Accès à la correction</label>
                        <select class="form-select" id="selectCanSeeCorrection_registrationCreationModal" name="canSeeCorrection" required>
                        	<option value="true">🔓 Accès à la correction autorisé</option>
                            <option value="false" selected>🔒 Accès à la correction révoqué</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="createRegistration">
                    <input type="hidden" name="form_id" value="createRegistrationForm">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('createRegistrationForm')) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">✚ Créer l’inscription</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<?php 
	
	// Génération des modales utilisateurs
	$getAllUsers = getAllUsers();
	foreach($getAllUsers as $getUser){
		if ($getUser['id'] != secure($_SESSION['user']['id'])){
            $updateUserForm = 'updateUserForm'.$getUser['id'];
            $updateUserPasswordForm = 'updateUserPasswordForm'.$getUser['id'];
            $purgeUserForm = 'purgeUserForm'.$getUser['id'];
            $deleteUserForm = 'deleteUserForm'.$getUser['id'];

?>
<!-- Modale de mises à jour de l'utilisateur -->
<div class="modal fade" id="userUpdateModal" aria-labelledby="userUpdateLabel" tabindex="-1" data-modalGroup="userGroup" data-modalBranch="3" data-modalLevel="2" data-modalRequestId="<?= secure($getUser['id']) ?>">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 text-primary-emphasis" id="userUpdateLabel"><em>✏️ Modifier l'utilisateur : </br><?= secure($getUser['firstName']) ?> <?= secure($getUser['lastName']) ?> (<?= secure($getUser['email']) ?>)</em></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="?script=adminDashboard" method="POST">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="inputFirstName_userUpdateModal<?= secure($getUser['id']) ?>"><font color="red">*</font> Prénom</label>
                            <input type="text" class="form-control" id="inputFirstName_userUpdateModal<?= secure($getUser['id']) ?>" name="firstName" value="<?= secure($getUser['firstName']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="inputLastName_userUpdateModal<?= secure($getUser['id']) ?>"><font color="red">*</font> Nom</label>
                            <input type="text" class="form-control" id="inputLastName_userUpdateModal<?= secure($getUser['id']) ?>" name="lastName" value="<?= secure($getUser['lastName']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="inputEmail_userUpdateModal<?= secure($getUser['id']) ?>"><font color="red">*</font> Adresse email</label>
                        <input type="email" class="form-control" id="inputEmail_userUpdateModal<?= secure($getUser['id']) ?>" name="email" value="<?= secure($getUser['email']) ?>" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="selectIsActive_userUpdateModal<?= secure($getUser['id']) ?>"><font color="red">*</font> Compte activé</label>
                            <select class="form-select" id="selectIsActive_userUpdateModal<?= secure($getUser['id']) ?>" name="isActive">
                                <option value="true"<?php if (secure($getUser['isActive']) == 'true'){ echo ' selected';} ?>>Oui</option>
                                <option value="false"<?php if (secure($getUser['isActive']) == 'false'){ echo ' selected';} ?>>Non</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="selectRole_userUpdateModal<?= secure($getUser['id']) ?>"><font color="red">*</font> Type de compte</label>
                            <select class="form-select" id="selectRole_userUpdateModal<?= secure($getUser['id']) ?>" name="role">
                                <option value="Administrator"<?php if (secure($getUser['role']) == 'Administrator'){ echo ' selected';} ?>>Administrateur</option>
                                <option value="Proofreader"<?php if (secure($getUser['role']) == 'Proofreader'){ echo ' selected';} ?>>Correcteur</option>
                                <option value="Candidate"<?php if (secure($getUser['role']) == 'Candidate'){ echo ' selected';} ?>>Candidat</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="inputCreatedAt_userUpdateModal<?= secure($getUser['id']) ?>">Date de création</label>
                            <input type="text" class="form-control" id="inputCreatedAt_userUpdateModal<?= secure($getUser['id']) ?>" value="<?= secure(formatDateFr($getUser['createdAt'])) ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="inputUpdatedAt_userUpdateModal<?= secure($getUser['id']) ?>">Dernière mise à jour</label>
                            <input type="text" class="form-control" id="inputUpdatedAt_userUpdateModal<?= secure($getUser['id']) ?>" value="<?= secure(formatDateFr($getUser['updatedAt'])) ?>" readonly disabled>
                        </div>
                    </div>
                    <div class="row mb-4 justify-content-center">
                        <div class="col-md-3">
                            <button type="button" class="btn btn-secondary w-100" data-modalGroup="userGroup" data-modalBranch="3" data-requestedModalLevel="3" data-modalRequestId="<?= secure($getUser['id']) ?>">
                                🔒 Modifier le mot de passe
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="updateUser">
                    <input type="hidden" name="form_id" value="<?= secure($updateUserForm) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($updateUserForm)) ?>">
                    <input type="hidden" name="id" value="<?= secure($getUser['id']) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            💾 Sauvegarder les modifications
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Modale de mises à jour du mot de passe de l'utilisateur -->
<div class="modal fade" id="userPasswordUpdateModal" aria-labelledby="userPasswordUpdateLabel" tabindex="-1" data-modalGroup="userGroup" data-modalBranch="3" data-modalLevel="3" data-modalRequestId="<?= secure($getUser['id']) ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 text-primary-emphasis" id="userPasswordUpdateLabel"><em>🔐 Modifier le mot de passe de l'utilisateur : </br><?= secure($getUser['firstName']) ?> <?= secure($getUser['lastName']) ?> (<?= secure($getUser['email']) ?>)</em></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="?script=adminDashboard" method="POST">
                <div class="modal-body">
                	<div class="mb-3">
					  	<label for="inputPasswordSuggestion_userPasswordUpdateModal<?= secure($getUser['id']) ?>" class="form-label">Suggestion de mot de passe sécurisé : </label>
					  	<div class="input-group">
					  		<input type="text" class="form-control" for="inputPasswordSuggestion_userPasswordUpdateModal<?= secure($getUser['id']) ?>" value="<?= generatePassword($suggestedPassword['Length'], $suggestedPassword['Lowercase'], $suggestedPassword['Uppercase'], $suggestedPassword['Digit'], $suggestedPassword['Special'], $suggestedPassword['Ambiguous']); ?>" data-password data-passwordGenerate="inputPasswordSuggestion" data-passwordGenerateUrl="?script=adminDashboard&traitement=generatePassword" readonly disabled>
					    	<button type="button" class="btn btn-outline-secondary" data-copy title="Copier le mot de passe">📋 Copier</button>
					    	<button type="button" class="btn btn-outline-secondary" data-refresh-password title="Changer le mot de passe">♻️ Changer</button>
					  	</div>
					</div>
                    <div class="mb-3">
                        <label class="form-label" for="inputNewPassword_userPasswordUpdateModal<?= secure($getUser['id']) ?>"><font color="red">*</font> Nouveau mot de passe</label>
                        <input type="password" class="form-control" id="inputNewPassword_userPasswordUpdateModal<?= secure($getUser['id']) ?>" name="newPassword" required>
                        <?php 

				  			// Affichage de la notice pour le mot de passe
				  			if (!empty($passwordRequired)){
				  				$passwordNotice = passwordNotice($passwordRequired);
							    echo '<div class="form-text">'.$passwordNotice.'</div>';
				  			}

				  		?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="inputConfirmNewPassword_userPasswordUpdateModal<?= secure($getUser['id']) ?>"><font color="red">*</font> Confirmer le nouveau mot de passe</label>
                        <input type="password" class="form-control" id="inputConfirmNewPassword_userPasswordUpdateModal<?= secure($getUser['id']) ?>" name="confirmNewPassword" required>
                        <?php 

				  			// Affichage de la notice pour le mot de passe
				  			if (!empty($passwordRequired)){
				  				$passwordNotice = passwordNotice($passwordRequired);
							    echo '<div class="form-text">'.$passwordNotice.'</div>';
				  			}

				  		?>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="updateUserPassword">
                    <input type="hidden" name="id" value="<?= secure($getUser['id']) ?>">
                    <input type="hidden" name="form_id" value="<?= secure($updateUserPasswordForm) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($updateUserPasswordForm)) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            🔑 Changer le mot de passe
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Modale de suppression des données d'inscriptions -->
<div class="modal fade" id="modalForPurgingRegistrationData" aria-labelledby="labelForPurgingRegistrationData" tabindex="-1" data-modalGroup="userGroup" data-modalBranch="4" data-modalLevel="2" data-modalRequestId="<?= secure($getUser['id']) ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 text-warning-emphasis" id="labelForPurgingRegistrationData"><em>🗑️ Nettoyage du compte : </br><?= secure($getUser['firstName']) ?> <?= secure($getUser['lastName']) ?> (<?= secure($getUser['email']) ?>)</em></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=adminDashboard">
                <div class="modal-body">
                    <ul class="list-unstyled">
                        <li>Êtes-vous sûr de vouloir purger les données d'inscription de l'utilisateur :</li>
                        <ul>
                            <li><strong><?= secure($getUser['firstName']) ?> <?= secure($getUser['lastName']) ?> (<?= secure($getUser['email']) ?>)</strong></li>
                        </ul>
                    </ul>
                    <div class="alert alert-warning py-3 px-4 mb-0 border border-danger-subtle rounded-3 mt-4">
                        <h6 class="mb-2 text-danger-emphasis">
                            🗑️ Suppression définitive
                        </h6>
                        <p class="mb-2">
                            Cette action est <strong>irréversible</strong>. Êtes-vous certain de vouloir supprimer toutes les inscriptions et demandes d'inscriptions de cet(te) utilisateur / utilisatrice ?
                        </p>
                        <p class="mb-0 text-muted fst-italic">
                            Toutes les données associées seront définitivement perdues.
                        </p>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="purgeUser">
                    <input type="hidden" name="id" value="<?= secure($getUser['id']) ?>">
                    <input type="hidden" name="form_id" value="<?= secure($purgeUserForm) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($purgeUserForm)) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-warning text-white">
                            🧹 Purger les données d'inscriptions
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Modale de suppression de l'utilisateur -->
<div class="modal fade" id="userDeletionModal" aria-labelledby="userDeletionLabel" tabindex="-1" data-modalGroup="userGroup" data-modalBranch="5" data-modalLevel="2" data-modalRequestId="<?= secure($getUser['id']) ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 text-danger-emphasis" id="userDeletionLabel"><em>🗑️ Suppression de l'utilisateur : </br><?= secure($getUser['firstName']) ?> <?= secure($getUser['lastName']) ?> (<?= secure($getUser['email']) ?>)</em></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=adminDashboard">
                <div class="modal-body">
                    <ul class="list-unstyled">
                        <li>Êtes-vous sûr de vouloir supprimer l'utilisateur :</li>
                        <ul>
                            <li><strong><?= secure($getUser['firstName']) ?> <?= secure($getUser['lastName']) ?> (<?= secure($getUser['email']) ?>)</strong></li>
                        </ul>
                    </ul>
                    <div class="alert alert-warning py-3 px-4 mb-0 border border-danger-subtle rounded-3 mt-4">
                        <h6 class="mb-2 text-danger-emphasis">
                            🗑️ Suppression définitive
                        </h6>
                        <p class="mb-2">
                            Cette action est <strong>irréversible</strong>. Êtes-vous certain de vouloir supprimer cet utilisateur ?
                        </p>
                        <p class="mb-0 text-muted fst-italic">
                            Toutes les données associées seront définitivement perdues.
                        </p>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="deleteUser">
                    <input type="hidden" name="id" value="<?= secure($getUser['id']) ?>">
                    <input type="hidden" name="form_id" value="<?= secure($deleteUserForm) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($deleteUserForm)) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-danger">
                            🗑️ Supprimer définitivement l'utilisateur
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<?php
		}
	}

	// Génération des modales d'examens
	$getExamsList = getExamList();
	foreach($getExamsList as $getExam){
        $deleteExamForm = 'deleteExam'.$getExam['id'];
		
?>
<!-- Modale de suppression de l'examen -->
<div class="modal fade" id="removalOfTheExamModal" aria-labelledby="removalOfTheExamLabel" tabindex="-1" data-modalGroup="examGroup" data-modalBranch="3" data-modalLevel="2" data-modalRequestId="<?= secure($getExam['id']) ?>">
  	<div class="modal-dialog modal-lg">
        <form action="?script=adminDashboard" method="POST">
        	<div class="modal-content">
          		<div class="modal-header">
                    <h5 class="modal-title fs-5 text-danger-emphasis" id="removalOfTheExamLabel">
                        <em>🗑️ Suppression de l'examen</em>
                    </h5>
            		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          		</div>
          		<div class="modal-body">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-auto">
                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Identifiant de l'examen :</em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= secure($getExam['id']) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Nom de l'examen :</em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= secure($getExam['name']) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Template de l'examen :</em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= secure($getExam['template']) ?></em>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-warning py-3 px-4 mb-0 border border-danger-subtle rounded-3 mt-4">
                        <h6 class="mb-2 text-danger-emphasis">
                            🗑️ Suppression définitive
                        </h6>
                        <p class="mb-2">
                            Cette action est <strong>irréversible</strong>. Êtes-vous certain de vouloir supprimer cet examen ?
                        </p>
                        <p class="mb-0 text-muted fst-italic">
                            Toutes les données associées seront définitivement perdues.
                        </p>
                    </div>
          		</div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="deleteExam" />
                    <input type="hidden" name="id" value="<?= secure($getExam['id']) ?>" />
                    <input type="hidden" name="form_id" value="<?= secure($deleteExamForm) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($deleteExamForm)) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-danger">🗑️ Supprimer l'examen</button>
                    </div>
                </div>
        	</div>
        </form>
  	</div>
</div>
<?php
	}
	
	// Génération des modales d'inscriptions
	$getAllRegistrations = getAllRegistrations();
	foreach($getAllRegistrations as $getRegistration){
		$UserById = getUserById(secure($getRegistration['user_id']));
		$updateRegistration = 'updateRegistration'.$getRegistration['id'];
        $deleteRegistration = 'deleteRegistration'.$getRegistration['id'];

?>
<!-- Modale de mise à jour de l'inscription -->
<div class="modal fade" id="registrationUpdateModal" aria-labelledby="registrationUpdateLabel" tabindex="-1" data-modalGroup="registrationGroup" data-modalBranch="3" data-modalLevel="2" data-modalRequestId="<?= secure($getRegistration['id']) ?>">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="?script=adminDashboard" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="registrationUpdateLabel">🔄 Modification de l'inscription du candidat : <?= $UserById['firstName'].' '.$UserById['lastName'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="inputCandidat_registrationUpdateModal<?= secure($getRegistration['id']) ?>">Candidat</label>
                        <input type="text" class="form-control" label="inputCandidat_registrationUpdateModal<?= secure($getRegistration['id']) ?>" value="<?= $UserById['firstName'].' '.$UserById['lastName'] ?>" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="inputExamen_registrationUpdateModal<?= secure($getRegistration['id']) ?>">Examen</label>
                        <input type="text" class="form-control" label="inputExamen_registrationUpdateModal<?= secure($getRegistration['id']) ?>" value="<?= $getRegistration['exam_id'] ?>" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="selectCanSeeCorrection_registrationUpdateModal<?= secure($getRegistration['id']) ?>">Accès à la correction</label>
                        <select class="form-select" name="canSeeCorrection" id="selectCanSeeCorrection_registrationUpdateModal<?= secure($getRegistration['id']) ?>" required>
                            <option value="false"<?php if ($getRegistration['canSeeCorrection'] == 'false'){ echo ' selected'; } ?>>🔒 Accès à la correction révoqué</option>
                            <option value="true"<?php if ($getRegistration['canSeeCorrection'] == 'true'){ echo ' selected'; } ?>>🔓 Accès à la correction autorisé</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="updateRegistration" />
                    <input type="hidden" name="id" value="<?= $getRegistration['id'] ?>" />
                    <input type="hidden" name="form_id" value="<?= secure($updateRegistration) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($updateRegistration)) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary w-100">💾 Enregistrer les modifications</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Modale de suppression de l'inscription -->
<div class="modal fade" id="deletionOfRegistrationModal" aria-labelledby="deletionOfRegistrationLabel" tabindex="-1" data-modalGroup="registrationGroup" data-modalBranch="4" data-modalLevel="2" data-modalRequestId="<?= secure($getRegistration['id']) ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="?script=adminDashboard" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title text-danger-emphasis" id="deletionOfRegistrationLabel"><em>🗑️ Suppression de l'inscription du candidat : </br><?= $UserById['firstName'].' '.$UserById['lastName'].' ('.$UserById['email'].')' ?></em></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Candidat</label>
                        <input type="text" class="form-control" value="<?= $UserById['firstName'].' '.$UserById['lastName'] ?>" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Examen</label>
                        <input type="text" class="form-control" value="ID <?= $getRegistration['exam_id'] ?>" readonly disabled>
                    </div>
                    <div class="alert alert-warning py-3 px-4 mb-0 border border-danger-subtle rounded-3 mt-4">
                        <h6 class="mb-2 text-danger-emphasis">
                            🗑️ Suppression définitive
                        </h6>
                        <p class="mb-2">
                            Cette action est <strong>irréversible</strong>. Êtes-vous certain de vouloir supprimer cette inscription ?
                        </p>
                        <p class="mb-0 text-muted fst-italic">
                            Toutes les données associées seront définitivement perdues.
                        </p>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="deleteRegistration" />
                    <input type="hidden" name="id" value="<?= $getRegistration['id'] ?>" />
                    <input type="hidden" name="form_id" value="<?= secure($deleteRegistration) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($deleteRegistration)) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-danger w-100">🗑️ Supprimer définitivement</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
	}

    // Récupération des demandes d'inscription
    $userRequests = getRegistrationRequests();
    foreach ($userRequests as $userRequest){
        $viewUserRequest = 'viewUserRequest'.$userRequest['id'];
?>
<!-- Modale d'affichage de demande d'inscription -->
<div class="modal fade" id="displayOfRegistrationRequestsModal" aria-labelledby="displayOfRegistrationRequestsLabel" tabindex="-1" data-modalGroup="groupOfRegistrationRequests" data-modalBranch="2" data-modalLevel="3" data-modalRequestId="<?= secure($userRequest['id']) ?>">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form action="?script=adminDashboard" method="POST">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="">📄 Détail de la demande</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <fieldset class="border rounded p-3 mb-3">
                        <legend class="w-100 px-2">
                            <div class="d-flex justify-content-between align-items-start flex-column flex-sm-row">
                                <div class="position-relative">
                                    <div class="fw-semibold">
                                        <?php 
                                            if (!empty($userRequest['source_type'])){
                                                if (secure($userRequest['source_type']) == 'exam'){
                                                    echo '📂 Examen';
                                                }elseif(secure($userRequest['source_type']) == 'template'){
                                                    echo '📐 Template';
                                                }
                                            }
                                        ?>
                                    </div>
                                    <div class="small text-muted ps-4" style="font-size: 0.75rem; margin-top: -0.25rem;">
                                        — <?php if (!empty(secure($userRequest['source_id']))){ echo secure($userRequest['source_id']); } ?>
                                    </div>
                                </div>
                                <div class="pt-1">
                                    <?php 
                                        if (!empty($userRequest['status'])){
                                            if(secure($userRequest['status']) == 'pending'){
                                                echo '<span class="badge bg-secondary small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">⏳ En cours</span>';
                                            }elseif(secure($userRequest['status']) == 'approved'){
                                                echo '<span class="badge bg-success small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">✅ Approuvé</span>';
                                            }elseif(secure($userRequest['status']) == 'rejected'){
                                                echo '<span class="badge bg-danger small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">❌ Refusé</span>';
                                            }
                                        }
                                    ?>
                                </div>
                            </div>
                        </legend>
                        <div class="row mb-3">
                            <div class="col-6">
                                <?php 
                                    if (!empty(secure($_SESSION['user']['id']))){
                                        $getUserById = getUserById(secure($_SESSION['user']['id']));
                                        $adminUserName = $getUserById['firstName'].' '.$getUserById['lastName'];
                                    }else{
                                        $adminUserName = 'Aucun administrateur disponible ! ';
                                    }   
                                ?>
                                <label for="adminName" class="form-label">👤 Administrateur décisionnaire</label>
                                <input type="text" class="form-control" value="<?= $adminUserName ?>" readonly disabled>
                            </div>
                            <div class="col-6">
                                <label for="correctionVisible<?= $userRequest['id'] ?>" class="form-label">📖 Accès à la correction</label>
                                <select class="form-select" id="correctionVisible<?= $userRequest['id'] ?>" disabled>
                                    <option value="true"<?php if (!empty(secure($userRequest['canSeeCorrection']))){ if (secure($userRequest['canSeeCorrection']) == 'true'){ echo ' selected'; } } ?>>🔓 Accès à la correction autorisé   </option>
                                    <option value="false"<?php if (!empty(secure($userRequest['canSeeCorrection']))){ if (secure($userRequest['canSeeCorrection']) == 'false'){ echo ' selected'; } } ?>>🔒 Accès à la correction révoqué</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="adminMessage<?= $userRequest['id'] ?>" class="form-label">✍️ Justification de la décision</label>
                                <textarea class="form-control" id="adminMessage<?= $userRequest['id'] ?>" rows="6" name="adminReason" required></textarea>
                            </div>
                            <div class="col">
                                <?php 
                                    if (!empty(secure($userRequest['candidateMessage']))){
                                        $candidateMessage = secure($userRequest['candidateMessage']);
                                    }else{
                                        $candidateMessage = 'Une erreur s\'est produite lors de la récupération de la motivation de la demande d\'inscription !';
                                    }
                                ?>
                                <label for="candidateMessage<?= $userRequest['id'] ?>" class="form-label">✍️ Motivation de la demande</label>
                                <textarea class="form-control" id="candidateMessage<?= $userRequest['id'] ?>" rows="6" readonly disabled><?= secure($candidateMessage) ?></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">📅 Création de la demande d'inscription</label>
                                <input type="text" class="form-control" id="createdAt<?= $userRequest['id'] ?>" value="<?php if (!empty(secure($userRequest['created_at']))){ echo formatDateFr(secure($userRequest['created_at'])); } ?>" readonly disabled />
                            </div>
                            <div class="col">
                                <label class="form-label">📅 Dernière modification de la demande d'inscription</label>
                                <input type="text" class="form-control" id="updatedAt<?= $userRequest['id'] ?>" value="<?php if (!empty(secure($userRequest['updated_at']))){ echo formatDateFr(secure($userRequest['updated_at'])); } ?>" readonly disabled />
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="viewUserRequest" />
                    <input type="hidden" name="id" value="<?= $userRequest['id'] ?>" />
                    <input type="hidden" name="form_id" value="<?= secure($viewUserRequest) ?>">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken($viewUserRequest)) ?>">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success" name="action" value="approve">
                            ✅ Valider la demande
                        </button>
                        <button type="submit" class="btn btn-danger" name="action" value="reject">
                            ❌ Refuser la demande
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php 
    }
?>
<!-- Modale de configuration de la plate-forme d'examen -->
<div class="modal fade" id="displayCurrentConfigurationModal" aria-labelledby="displayCurrentConfigurationLabel" tabindex="-1" data-modalGroup="configurationGroup" data-modalBranch="1" data-modalLevel="1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title" id="displayCurrentConfigurationLabel">⚙️ Configuration système</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <!-- 📌 Info globale -->
                <div class="alert alert-info text-center">
                    Toutes les configurations ci-dessous sont définies dans le fichier <strong><code>index.php</code></strong>.
                </div>
                <!-- CSRF -->
                <h5 class="mt-3 border-bottom pb-2 text-center">🔐 Jetons CSRF</h5>
                <p>Définit combien de temps un jeton CSRF reste valide après sa génération.</p>
                <ul class="list-group mb-2">
                    <li class="list-group-item">⏳ <strong>Durée de vie</strong> : <?= (CSRF_TOKEN_LIFETIME % 60 === 0) ? (CSRF_TOKEN_LIFETIME / 60).' minute(s)' : CSRF_TOKEN_LIFETIME.' seconde(s)'; ?></li>
                </ul>
                <blockquote class="blockquote">
                    <small>Modifier <code>CSRF_TOKEN_LIFETIME</code> pour ajuster la durée de validité des jetons.</small>
                </blockquote>
                <!-- Protection des comptes -->
                <h5 class="mt-4 border-bottom pb-2 text-center">🛡️ Protection des comptes</h5>
                <p>Paramètres liés à la sécurité des modifications de profil utilisateur.</p>
                <ul class="list-group mb-2">
                    <li class="list-group-item">
                        🕒 <strong>Délai de grâce session</strong> : <?= $protectAccountModule['sessionGracePeriodMinutes'] ?> minute(s)<br>
                        <small>Délai pendant lequel un utilisateur peut modifier son profil sans devoir revalider son mot de passe.</small><br>
                        <blockquote class="blockquote">
                            <small>Clé : <code>'sessionGracePeriodMinutes'</code></small>
                        </blockquote>
                    </li>
                    <li class="list-group-item">
                        ⏱️ <strong>Hysteresis délai de grâce</strong> : <?= $protectAccountModule['sessionGracePeriodHysteresisMinutes'] ?> minute(s)<br>
                        <small>Temps tampon ajouté au délai de grâce pour éviter les blocages si la requête arrive juste après expiration.</small><br>
                        <blockquote class="blockquote">
                            <small>Clé : <code>'sessionGracePeriodHysteresisMinutes'</code></small>
                        </blockquote>
                    </li>
                    <li class="list-group-item">
                        🔓 <strong>Tentatives max déverrouillage mot de passe</strong> : <?= $protectAccountModule['maxFailedAttemptsForPasswordUnlock'] ?><br>
                        <small>Nombre d’échecs autorisés pour changer son mot de passe avant que cette action soit désactivée.</small><br>
                        <blockquote class="blockquote">
                        <small>Clé : <code>'maxFailedAttemptsForPasswordUnlock'</code></small>
                        </blockquote>
                    </li>
                    <li class="list-group-item">
                        🔁 <strong>Réinitialiser après succès (mot de passe)</strong> : <?= $protectAccountModule['resetFailedAttemptsForPasswordUnlockOnSuccess'] ? '✔️ Oui' : '❌ Non' ?><br>
                        <small>Remet à zéro le compteur d’échecs du changement de mot de passe après une réussite.</small><br>
                        <blockquote class="blockquote">
                        <small>Clé : <code>'resetFailedAttemptsForPasswordUnlockOnSuccess'</code></small>
                        </blockquote>
                    </li>
                    <li class="list-group-item">
                        🔐 <strong>Tentatives max accès sensible</strong> : <?= $protectAccountModule['maxFailedAttemptsForSensitiveAccessUnlock'] ?><br>
                        <small>Nombre d’échecs autorisés pour modifier nom, prénom ou email avant que tout le profil soit verrouillé (nom, prénom, email et mot de passe).</small><br>
                        <blockquote class="blockquote">
                        <small>Clé : <code>'maxFailedAttemptsForSensitiveAccessUnlock'</code></small>
                        </blockquote>
                    </li>
                    <li class="list-group-item">
                        🔁 <strong>Réinitialiser après succès (accès sensible)</strong> : <?= $protectAccountModule['resetFailedAttemptsForSensitiveAccessUnlockOnSuccess'] ? '✔️ Oui' : '❌ Non' ?><br>
                        <small>Remet à zéro le compteur d’échecs pour les modifications sensibles après une réussite.</small><br>
                        <blockquote class="blockquote">
                            <small>Clé : <code>'resetFailedAttemptsForSensitiveAccessUnlockOnSuccess'</code></small>
                        </blockquote>
                    </li>
                </ul>
                <!-- Exigence des mots de passe -->
                <h5 class="mt-4 border-bottom pb-2 text-center">🔑 Exigences des mots de passe</h5>
                <p>Règles minimales pour qu’un mot de passe soit accepté lors de la création ou modification.</p>
                <ul class="list-group mb-2">
                    <li class="list-group-item">📏 Longueur minimale : <strong><?= $passwordRequired['Length'] ?> caractères</strong><br><blockquote><small>Clé : <code>'Length'</code></small></blockquote></li>
                    <li class="list-group-item">🔡 Minuscules (a-z) : <strong><?= $passwordRequired['Lowercase'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Lowercase'</code></small></blockquote></li>
                    <li class="list-group-item">🔠 Majuscules (A-Z) : <strong><?= $passwordRequired['Uppercase'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Uppercase'</code></small></blockquote></li>
                    <li class="list-group-item">🔢 Chiffres (0-9) : <strong><?= $passwordRequired['Digit'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Digit'</code></small></blockquote></li>
                    <li class="list-group-item">💲 Spéciaux (!@#$...) : <strong><?= $passwordRequired['Special'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Special'</code></small></blockquote></li>
                    <li class="list-group-item">🔀 Ambigus ({}[]()/\<>~) : <strong><?= $passwordRequired['Ambiguous'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Ambiguous'</code></small></blockquote></li>
                </ul>
                <blockquote class="blockquote">
                    <small>Modifier le tableau <code>$passwordRequired</code> pour ajuster les règles de validation.</small>
                </blockquote>
                <!-- Suggestion de mot de passe -->
                <h5 class="mt-4 border-bottom pb-2 text-center">💡 Suggestion de mot de passe</h5>
                <p>Critères utilisés pour générer automatiquement un mot de passe fort proposé à l’utilisateur.</p>
                <ul class="list-group mb-2">
                    <li class="list-group-item">📏 Longueur suggérée : <strong><?= $suggestedPassword['Length'] ?> caractères</strong><br><blockquote><small>Clé : <code>'Length'</code></small></blockquote></li>
                    <li class="list-group-item">🔡 Minuscules : <strong><?= $suggestedPassword['Lowercase'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Lowercase'</code></small></blockquote></li>
                    <li class="list-group-item">🔠 Majuscules : <strong><?= $suggestedPassword['Uppercase'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Uppercase'</code></small></blockquote></li>
                    <li class="list-group-item">🔢 Chiffres : <strong><?= $suggestedPassword['Digit'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Digit'</code></small></blockquote></li>
                    <li class="list-group-item">💲 Spéciaux : <strong><?= $suggestedPassword['Special'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Special'</code></small></blockquote></li>
                    <li class="list-group-item">🔀 Ambigus : <strong><?= $suggestedPassword['Ambiguous'] ? '✔️' : '❌' ?></strong><br><blockquote><small>Clé : <code>'Ambiguous'</code></small></blockquote></li>
                </ul>
                <blockquote class="blockquote">
                    <small>Modifier le tableau <code>$suggestedPassword</code> pour ajuster les critères de génération.</small>
                </blockquote>
                <!-- Affichage des tableaux -->
                <h5 class="mt-4 border-bottom pb-2 text-center">📊 Affichage des tableaux</h5>
                <p>Définit le nombre de lignes à restituer dans les vues de logs et d’inscriptions actives.</p>
                <ul class="list-group mb-2">
                    <li class="list-group-item">
                        📁 <strong>Logs système</strong> : <strong><?= $logDisplayConfig['maxLogRows'] ?></strong> ligne(s) affichée(s)<br>
                        <small>Nombre de lignes à afficher dans le tableau des logs.</small><br>
                        <blockquote class="blockquote">
                            <small>Clé : <code>'maxLogRows'</code></small>
                        </blockquote>
                    </li>
                    <li class="list-group-item">
                        🧑‍🎓 <strong>Inscriptions actives</strong> : <strong><?= $logDisplayConfig['maxActiveRegistrations'] ?></strong> ligne(s) affichée(s)<br>
                        <small>Nombre de lignes à afficher dans le tableau des inscriptions actives.</small><br>
                        <blockquote class="blockquote">
                            <small>Clé : <code>'maxActiveRegistrations'</code></small>
                        </blockquote>
                    </li>
                </ul>
                <blockquote class="blockquote">
                    <small>Modifier le tableau <code>$logDisplayConfig</code> pour ajuster les limites d’affichage.</small>
                </blockquote>
            </div>
            <div class="modal-footer justify-content-end flex-wrap">
                <div>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                        ❌ Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script pour charger les exemens restant en fonction du select -->
<script>
    // Initialise la logique de filtrage des examens disponibles selon l’utilisateur sélectionné
    document.addEventListener('DOMContentLoaded', function () {
        const registrations = <?= json_encode(getAllRegistrations()) ?>; // toutes les inscriptions existantes
        const allExams = <?= json_encode(getExamList()) ?>; // tous les examens disponibles
        const examSelect = document.getElementById('selectExamId'); // menu déroulant des examens
        const userSelect = document.getElementById('selectUserId'); // menu déroulant des utilisateurs
        if (!userSelect || !examSelect) return; // stoppe si les éléments ne sont pas présents
        // Met à jour la liste des examens non encore assignés à l’utilisateur sélectionné
        userSelect.addEventListener('change', () => {
            const selectedUserId = userSelect.value;
            examSelect.innerHTML = '<option value="" disabled selected>Choisir un examen</option>';
            const userExamIds = registrations
                .filter(reg => reg.user_id === selectedUserId)
                .map(reg => reg.exam_id);
            allExams.forEach(exam => {
                if (!userExamIds.includes(exam.id)) {
                    const option = document.createElement('option');
                    option.value = exam.id;
                    option.textContent = `(${exam.id})`;
                    examSelect.appendChild(option);
                }
            });
        });
    });
</script>

<!-- Script pour le modal d'examen -->
<script>
    const existingTemplateNamesSource = <?= json_encode(array_values(array_filter(scandir(EXAM_DIR_PATH), function($item) {
        return is_dir(EXAM_DIR_PATH . '/' . $item) && $item !== '.' && $item !== '..';
    }))); ?>;
</script>
<script src="assets/js/function.createExamModal.js"></script>

<!-- Script pour le fonctionnement du bloque de suggesstion de mot de passe -->
<script src="assets/js/function.generatePassword.js"></script>