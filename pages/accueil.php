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
?>


<?php 
    
    // Vérification du nombre d'examens
    if ( ($userRole == 'Administrator') OR ($userRole == 'Proofreader') ){
        $countExams = countExams();
    }elseif($userRole == 'Candidate'){
        $countExams = countUserRegistrations($userId);
    }else{
        $countExams = 0;
    }

    // Affichage du tableau des examens
    if ($countExams >= 1){
?>
<!-- Tableau des examens -->
<div class="container-fluid mt-4" data-container>
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
        <h5 class="mb-0"><em>🎓 Examens disponibles</em></h5>
        <?php 
            if ($userRole == 'Administrator'){
        ?>
        <button class="btn btn-secondary" data-modalGroup="examGroup" data-modalBranch="1" data-requestedModalLevel="1">
            <i class="fa-solid fa-plus"></i> Créer un nouvel examen
        </button>
        <?php
            }elseif($userRole == 'Candidate'){
        ?>
        <button class="btn btn-secondary" data-modalGroup="requestGroup" data-modalBranch="1" data-requestedModalLevel="1">
            📋 Consulter les demandes d'inscriptions
        </button>
        <?php
            }
        ?>
    </div>
    <div class="table-responsive pt-1">
        <table id="accueilTable" class="table table-bordered align-middle text-nowrap table-sm" data-datatable="true" data-emptyrow="📭 Il n’y a actuellement aucun examen enregistré.">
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
                    if (($userRole == 'Proofreader') OR ($userRole == 'Administrator')){
                        $examList = getExamList();

                    // Récupération de la liste d'inscription
                    }elseif($userRole == 'Candidate'){
                        $examList = getUserExams($userId);
                    }

                    // Récupération des examens
                    foreach($examList as $examUnit){

                        // Récupération des information sur l'examen
                        if($userRole == 'Candidate'){
                            $examUnitOld = $examUnit;
                            $examUnit = getExamByID($examUnit['exam_id']);

                        }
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
                                         <?php 
                                            if ($userRole == 'Candidate'){
                                                if (!empty(secure($examUnitOld['date']))){
                                        ?>
                                        <div class="d-flex align-items-baseline gap-3">
                                            <div class="flex-shrink-0 text-end" style="min-width: 140px;">
                                                <em>Date d'inscription :</em>
                                            </div>
                                            <div class="flex-grow-1 text-start text-break">
                                                <em><?= formatDateFr(secure($examUnitOld['date'])) ?></em>
                                            </div>
                                        </div>
                                        <?php 
                                                }
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center gap-3 flex-nowrap">
                            <div class="d-flex flex-column gap-1">
                                <a href="?section=sujetNewExamen&examID=<?= secure($examUnit['id']) ?>&examMode=examTopic" target="_examen_<?= secure($examUnit['id']) ?>" class="btn btn-link text-decoration-none text-primary"><em>📄 Consulter le sujet</em></a>
                                <?php
                                    if ( in_array($userRole, ['Administrator', 'Proofreader'], true) OR (($userRole == 'Candidate') && (isset($examUnitOld)) && ($examUnitOld['canSeeCorrection'] === true)) ){
                                ?>
                                <a href="?section=sujetNewExamen&examID=<?= secure($examUnit['id']) ?>&examMode=examAnswerKey" target="_corrig_<?= secure($examUnit['id']) ?>" class="btn btn-link text-decoration-none text-success"><em>🧾 Consulter le corrigé</em></a>
                                <?php
                                    }
                                ?>
                            </div>
                            <div class="d-flex align-items-center">
                                <?php 
                                    if ($userRole == 'Administrator'){
                                ?>
                                <button type="button" class="btn btn-link text-decoration-none text-danger" data-modalGroup="examGroup" data-modalBranch="1" data-requestedModalLevel="2" data-modalRequestId="<?= secure($examUnit['id']) ?>">
                                    <em>🗑️ Supprimer l'examen</em>
                                </button>
                                <?php
                                    }elseif($userRole == 'Candidate'){
                                ?>
                                <button type="button" class="btn btn-link text-decoration-none text-danger" data-modalGroup="examGroup" data-modalBranch="5" data-requestedModalLevel="2" data-modalRequestId="<?= secure($examUnit['id']) ?>">
                                    <em>🗑️ Supprimer l'inscription</em>
                                </button>
                                <?php
                                    }
                                ?>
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
<?php

    // Affichage des cadres d'informations
    }else{
?>
<!-- Cadres -->
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
        <h5 class="mb-0"><em>🎓 Examens disponibles</em></h5>
    </div>
    <?php 
        
        // Définition des cadres d'informations
        $informationFramesArray = array(
            'Administrator' => array(
                'color' => 'warning',
                'emoji' => '📭',
                'title' => 'Aucun examen disponible !',
                'paragraph' => 'Il n’y a actuellement aucun examen enregistré.',
                'buttonAttributs' => 'data-modalGroup="examGroup" data-modalBranch="1" data-requestedModalLevel="1"',
                'buttonTitle' => '<i class="fa-solid fa-plus"></i> Créer un nouvel examen'
            ),
            'Proofreader' => array(
                'color' => 'secondary',
                'emoji' => '📭',
                'title' => 'Aucun examen disponible !',
                'paragraph' => 'Il n’y a actuellement aucun examen enregistré.</br>Veuillez contacter un administrateur pour en créer un.',
                'buttonAttributs' => '',
                'buttonTitle' => ''
            ),
            'Candidate' => array(
                'color' => 'info',
                'emoji' => '📭',
                'title' => 'Aucun examen disponible !',
                'paragraph' => 'Vous n’êtes inscrit à aucun examen valide pour le moment.',
                'buttonAttributs' => 'data-modalGroup="requestGroup" data-modalBranch="1" data-requestedModalLevel="1"',
                'buttonTitle' => '📋 Consulter les demandes d\'inscriptions'
            )
        );

        // Conception du cadre d'information
        if (!empty($userRole)){
            if (in_array($userRole, ['Administrator', 'Proofreader', 'Candidate'], true)){
    ?>
    <div class="no-print mb-4">
        <div class="alert alert-<?= secure($informationFramesArray[$userRole]['color']) ?> text-center my-4" role="alert">
            <p><em><?= secure($informationFramesArray[$userRole]['emoji']) ?> <strong><?= secure($informationFramesArray[$userRole]['title']) ?></strong></br>
            <?= secure($informationFramesArray[$userRole]['paragraph']) ?></em></p>
            <?php 
                if ( (!empty(secure($informationFramesArray[$userRole]['buttonAttributs']))) AND (!empty(secure($informationFramesArray[$userRole]['buttonTitle']))) ){
            ?>
            <button class="btn btn-secondary" <?= secure($informationFramesArray[$userRole]['buttonAttributs']) ?>>
                <?= secure($informationFramesArray[$userRole]['buttonTitle']) ?>
            </button>
            <?php 
                }
            ?>
        </div>
    </div>
    <?php
            }
        }
    ?>
</div>
<?php
    }

?>

<!-- Suivie des demandes d'inscriptions -->
<?php
    if ($userRole == 'Candidate'){
?>
<div class="modal fade" id="trackingOfRegistrationRequestsModal" aria-labelledby="trackingOfRegistrationRequestsLabel" tabindex="-1" data-modalGroup="requestGroup" data-modalBranch="1" data-modalLevel="1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="trackingOfRegistrationRequestsLabel">📨 Suivie des demandes d'inscriptions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=accueil">
                <div class="modal-body">
                    <div class="table-responsive p-1">
                    	<table id="managementOfRegistrationRequestsTable" class="table table-striped table-bordered table-hover align-middle text-nowrap table-sm" data-datatable="true" data-emptyrow="📭 Aucune demande d'inscription pour le moment.">
    				      	<thead>
    				        	<tr>
                                    <th class="text-center">Type</th>
                                    <th class="text-center">Sources</th>
                                    <th class="text-center">Status</th>
    				          		<th class="text-center">Action(s)</th>
    				        	</tr>
    				      	</thead>
    				      	<tbody>
                                <?php 

                                    // Récupération des demandes d'inscriptions
                                    $getRegistrationRequests = getRegistrationRequests($userId, 'all');

                                    foreach($getRegistrationRequests as $getRegistrationRequest){
                                ?>
    				        	<tr>
    				          		<td class="text-center">
                                        <?php 
                                            if (secure($getRegistrationRequest['source_type']) == 'exam'){
                                                echo '<span class="badge bg-primary">🎓 Examen</span>';
                                            }elseif(secure($getRegistrationRequest['source_type']) == 'template'){
                                                echo '<span class="badge bg-secondary">📐 Template</span>';
                                            }
                                        ?>
                                    </td>
    				          		<td class="text-center"><?= secure($getRegistrationRequest['source_id']) ?></td>
                                    <td class="text-center">
                                        <?php 
                                            if(secure($getRegistrationRequest['status']) == 'pending'){
                                                echo '<span class="badge bg-secondary small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">⏳ En cours</span>';
                                            }elseif(secure($getRegistrationRequest['status']) == 'approved'){
                                                echo '<span class="badge bg-success small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">✅ Approuvé</span>';
                                            }elseif(secure($getRegistrationRequest['status']) == 'rejected'){
                                                echo '<span class="badge bg-danger small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">❌ Refusé</span>';
                                            }
                                        ?> 
                                    </td>
    				          		<td class="text-center">
                                        <button type="button" class="btn btn-link text-decoration-none text-primary" data-modalGroup="requestGroup" data-modalBranch="3" data-requestedModalLevel="2" data-modalRequestId="<?= secure($getRegistrationRequest['id']) ?>">
                                            👁️ Consulter
                                        </button> 
                                        <button type="button" class="btn btn-link text-decoration-none text-danger" data-modalGroup="requestGroup" data-modalBranch="4" data-requestedModalLevel="2" data-modalRequestId="<?= secure($getRegistrationRequest['id']) ?>">
                                            🗑️ Suppression
                                        </button> 
                                    </td>
    				        	</tr>
                                <?php 
                                    }
                                ?>
    				      	</tbody>
    				      	<tfoot>
    				      		<tr>
    				      			<td colspan="4">
    				      				<button type="button" class="btn btn-secondary w-100" data-modalGroup="requestGroup" data-modalBranch="2" data-requestedModalLevel="2">
    								        <i class="fa-solid fa-plus"></i> Demander une nouvelle inscription
    								    </button>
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
            </form>
        </div>
    </div>
</div>
<?php
    }
?>

<!-- Affichage d'une demande d'inscription -->
<?php
    if ($userRole == 'Candidate'){
        // Récupération des demandes d'inscriptions
        $getRegistrationRequests = getRegistrationRequests($userId, 'all');

        foreach($getRegistrationRequests as $getRegistrationRequest){
?>
<div class="modal fade" id="postingARegistrationRequestModal" aria-labelledby="postingARegistrationRequestLabel" tabindex="-1" data-modalGroup="requestGroup" data-modalBranch="3" data-modalLevel="2" data-modalRequestId="<?= secure($getRegistrationRequest['id']) ?>">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="postingARegistrationRequestLabel">📨 Détail sur la demande d'inscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=accueil">
                <div class="modal-body">
                    <fieldset class="border rounded p-3 mb-3">
                        <legend class="w-100 px-2">
                            <div class="d-flex justify-content-between align-items-start flex-column flex-sm-row">
                                <div class="position-relative">
                                    <div class="fw-semibold">
                                        <?php 
                                            if (!empty($getRegistrationRequest['source_type'])){
                                                if (secure($getRegistrationRequest['source_type']) == 'exam'){
                                                    echo '📂 Examen';
                                                }elseif(secure($getRegistrationRequest['source_type']) == 'template'){
                                                    echo '📐 Template';
                                                }
                                            }
                                        ?>
                                    </div>
                                    <div class="small text-muted ps-4" style="font-size: 0.75rem; margin-top: -0.25rem;">
                                        — <?php if (!empty(secure($getRegistrationRequest['source_id']))){ echo secure($getRegistrationRequest['source_id']); } ?>
                                    </div>
                                </div>
                                <div class="pt-1">
                                    <?php 
                                        if (!empty($getRegistrationRequest['status'])){
                                            if(secure($getRegistrationRequest['status']) == 'pending'){
                                                echo '<span class="badge bg-secondary small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">⏳ En cours</span>';
                                            }elseif(secure($getRegistrationRequest['status']) == 'approved'){
                                                echo '<span class="badge bg-success small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">✅ Approuvé</span>';
                                            }elseif(secure($getRegistrationRequest['status']) == 'rejected'){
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
                                    if (!empty(secure($getRegistrationRequest['admin_id']))){
                                        $getUserById = getUserById(secure($getRegistrationRequest['admin_id']));
                                        $adminUserName = $getUserById['firstName'].' '.$getUserById['lastName'];
                                    }else{
                                        $adminUserName = 'Aucun administrateur disponible ! ';
                                    }   
                                ?>
                                <label for="adminName" class="form-label">👤 Administrateur décisionnaire</label>
                                <input type="text" class="form-control" value="<?= $adminUserName ?>" readonly disabled>
                            </div>
                            <div class="col-6">
                                <label for="correctionVisible" class="form-label">📖 Accès à la correction</label>
                                <select class="form-select" id="correctionVisible" disabled>
                                    <option value="true"<?php if (!empty(secure($getRegistrationRequest['canSeeCorrection']))){ if (secure($getRegistrationRequest['canSeeCorrection']) == 'true'){ echo ' selected'; } } ?>>🔓 Accès à la correction autorisé   </option>
                                    <option value="false"<?php if (!empty(secure($getRegistrationRequest['canSeeCorrection']))){ if (secure($getRegistrationRequest['canSeeCorrection']) == 'false'){ echo ' selected'; } } ?>>🔒 Accès à la correction révoqué</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <?php 
                                    if (!empty(secure($getRegistrationRequest['adminMessage']))){
                                        $adminMessage = secure($getRegistrationRequest['adminMessage']);
                                    }else{
                                        $adminMessage = 'La demande d\'inscription n\'a pas encore été traitée !';
                                    }   
                                ?>
                                <label for="adminMessage" class="form-label">✍️ Justification de la décision</label>
                                <textarea class="form-control" id="adminMessage" rows="6" readonly disabled><?= secure($adminMessage) ?></textarea>
                            </div>
                            <div class="col">
                                <?php 
                                    if (!empty(secure($getRegistrationRequest['candidateMessage']))){
                                        $candidateMessage = secure($getRegistrationRequest['candidateMessage']);
                                    }else{
                                        $candidateMessage = 'Une erreur s\'est produite lors de la récupération de la motivation de la demande d\'inscription !';
                                    }
                                ?>
                                <label for="candidateMessage" class="form-label">✍️ Motivation de la demande</label>
                                <textarea class="form-control" id="candidateMessage" rows="6" readonly disabled><?= secure($candidateMessage) ?></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">📅 Création de la demande d'inscription</label>
                                <input type="text" class="form-control" id="createdAt" value="<?php if (!empty(secure($getRegistrationRequest['created_at']))){ echo formatDateFr(secure($getRegistrationRequest['created_at'])); } ?>" readonly disabled />
                            </div>
                            <div class="col">
                                <label class="form-label">📅 Dernière modification de la demande d'inscription</label>
                                <input type="text" class="form-control" id="updatedAt" value="<?php if (!empty(secure($getRegistrationRequest['updated_at']))){ echo formatDateFr(secure($getRegistrationRequest['updated_at'])); } ?>" readonly disabled />
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <div class="ms-auto d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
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
?>

<!-- Création d'un examen -->
<?php
    if ($userRole == 'Administrator'){

        // Génération d'un identifiant d'examen
        $generateExamId = generateExamId();
?>
<div class="modal fade" id="creatingAReviewModal" aria-labelledby="creatingAReviewLabel" tabindex="-1" data-modalGroup="examGroup" data-modalBranch="1" data-modalLevel="1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="creatingAReviewLabel">🎓 Formulaire de création d’examens</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=accueil">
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

                        <div class="table-responsive p-1">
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
                    <input type="hidden" name="traitement" value="createExame">
                    <input type="hidden" name="generatingAnExamID" data-examGenerate="nameSecureInput" value="<?= $generateExamId ?>">
                    <input type="hidden" name="form_id" value="creatingAReviewForm">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('creatingAReviewForm')) ?>">
                    <div class="ms-auto d-flex gap-2">
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                        <button type="submit" class="btn btn-primary" data-templateMode="button">
                            <i class="fa-solid fa-plus"></i> Créer l'examen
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

<!-- Formulaire d'inscription -->
<?php
    if ($userRole == 'Candidate'){
?>
<div class="modal fade" id="creatingARegistrationRequestModal" aria-labelledby="creatingARegistrationRequestLabel" tabindex="-1" data-modalGroup="requestGroup" data-modalBranch="2" data-modalLevel="2">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="creatingARegistrationRequestLabel"><em>📝 Formulaire d’inscription</em></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=accueil">
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="mb-0"><em>📂 Sélection du support</em></h5>
                        </div>
                        <select class="form-select" id="sourceSelector">
                            <option value="exam">🎓 Examens</option>
                            <option value="template">📐 Templates</option>
                        </select>
                    </div>
                    <div id="examBlock" class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="mb-0"><em>🎓 Examens disponibles</em></h5>
                        </div>
                        <div class="table-responsive p-1">
                            <table id="creatingARegistrationRequestExamTable" class="table table-bordered align-middle text-nowrap table-sm" data-datatable="true" data-emptyrow="📭 Aucun examen n'est éligible pour une inscription">
                                <thead>
                                    <tr>
                                        <th class="text-center">📋 Détails de l'examen</th>
                                        <th class="text-center">📅 Date de parution</th>
                                        <th class="text-center">🎯 Sélection</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                        // Récupération des examens
                                        $examList = getExamList();

                                        // Récupération des examens
                                        foreach($examList as $examUnit){
                                            $hasExistingExamRequest = hasExistingExamRequest($userId, secure($examUnit['id']));
                                            if (!$hasExistingExamRequest){

                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <div class="container-fluid">
                                                <div class="row justify-content-center">
                                                    <div class="col-auto">
                                                        <div class="d-flex flex-column gap-2">
                                                            <div class="d-flex align-items-baseline gap-3">
                                                                <div class="flex-shrink-0 text-end" style="min-width: 140px;">
                                                                    <em>Identifiant de l'examen :</em>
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
                                        <td class="text-center"><em><?= formatDateFr(secure($examUnit['timestamp'])) ?></em></td>
                                        <td class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" id="selectedSourceExamRegistrationForm" name="selectedSource" value="<?= secure($examUnit['id']) ?>" onclick="document.getElementById('sourceTypeRegistrationRequest').value='exam'">
                                                <label class="form-check-label" for="selectedSourceExam">
                                                    <em>Sélectionner</em>
                                                </label>
                                            </div>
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
                    <div id="templateBlock" style="display:none;" class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="mb-0"><em>🎓 Template d'examens disponibles</em></h5>
                        </div>
                        <div class="table-responsive p-1">
                            <table id="creatingARegistrationRequestTemplateTable" class="table table-striped table-bordered table-hover align-middle text-nowrap" data-datatable="true" data-emptyrow="📭 Aucun template n'est éligible pour une inscription">
                                <thead>
                                    <tr>
                                        <th class="text-center">📋 Détails du template</th>
                                        <th class="text-center">📅 Date de modification</th>
                                        <th class="text-center">🎯 Sélection</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 

                                        // Vérifie que le répertoire existe
                                        if (is_dir(EXAM_DIR_PATH)) {
                                            // Ouvre le répertoire
                                            $dirHandle = opendir(EXAM_DIR_PATH);

                                            // Parcours des éléments
                                            while (($dirName = readdir($dirHandle)) !== false) {
                                                $fullPath = EXAM_DIR_PATH . '/' . $dirName;

                                                // Ignore les fichiers et les entrées spéciales
                                                if ($dirName === '.' || $dirName === '..' || !is_dir($fullPath)) {
                                                    continue;
                                                }
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-grid gap-1" style="grid-template-columns: auto 1fr;">
                                                <div class="text-end"><em>Nom du template :</em></div>
                                                <div class="text-start text-break"><em><?= secure($dirName) ?></em></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-grid gap-1" style="grid-template-columns: auto 1fr;">
                                                <div class="text-end"><em>Date de création :</em></div>
                                                <div class="text-start text-break"><em><?= formatDateFr(filectime(secure($fullPath))) ?></em></div>
                                                <div class="text-end"><em>Dernière modification :</em></div>
                                                <div class="text-start text-break"><em><?= formatDateFr(filemtime(secure($fullPath))) ?></em></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" id="selectedSourceTemplateRegistrationForm" name="selectedSource" value="<?= secure($dirName) ?>" onclick="document.getElementById('sourceTypeRegistrationRequest').value='template'">
                                                <label class="form-check-label" for="selectedSourceTemplate">
                                                    <em>Sélectionner</em>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php 
                                            }
                                            closedir($dirHandle);
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="mb-3 mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="mb-0"><em>📎 Sélection du contenu à recevoir</em></h5>
                        </div>
                        <select class="form-select" id="canSeeCorrectionRegistrationForm" name="canSeeCorrection" required>
                            <option value="false">📄 Sujet seul</option>
                            <option value="true">📄 Sujet & 🧾 Corrigé</option>
                        </select>
                    </div>
                    <div class="mb-3 mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="mb-0"><em>🎓 Quels sont les attentes ou besoins à l’origine de cette demande ?</em></h5>
                        </div>
                        <textarea class="form-control" id ="candidateMessageRegistrationForm" name="candidateMessage" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="createRegistrationRequest" />
                    <input type="hidden" name="sourceType" id="sourceTypeRegistrationRequest" value="" />
                    <input type="hidden" name="form_id" value="creatingARegistrationRequestForm">
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('creatingARegistrationRequestForm')) ?>" />
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-returnToParentModal="true">
                            ⬅️ Retour
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary" id="submitRequestForm">
                            📨 Soumettre le formulaire d'inscription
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

<!-- Suppression d'un examen -->
<?php

    if ($userRole == 'Administrator'){

        // Récupération des examens
        if (($userRole == 'Proofreader') OR ($userRole == 'Administrator')){
            $examList = getExamList($userId);

        // Récupération de la liste d'inscription
        }elseif($userRole == 'Candidate'){
            $examList = getUserExams($userId);
        }

        // Récupération des examens
        foreach($examList as $examUnit){

            // Récupération des information sur l'examen
            if($userRole == 'Candidate'){
                $examUnitOld = $examUnit;
                $examUnit = getExamByID($examUnit['exam_id']);

            }

?>
<div class="modal fade" id="deletingAReviewModal" aria-labelledby="deletingAReviewLabel" tabindex="-1" data-modalGroup="examGroup" data-modalBranch="1" data-modalLevel="2" data-modalRequestId="<?= secure($examUnit['id']) ?>">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 text-danger-emphasis" id="deletingExamLabel">
                    <em>🗑️ Suppression de l'examen</em>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=accueil">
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
                                            <em><?= secure($examUnit['id']) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Nom de l'examen :</em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= secure($examUnit['name']) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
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
                <div class="modal-footer flex-wrap justify-content-end w-100">
                    <input type="hidden" name="traitement" value="deleteExamen" />
                    <input type="hidden" name="id" value="<?= secure($examUnit['id']) ?>" />
                    <input type="hidden" name="form_id" value="deletingAReviewForm" />
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('deletingAReviewForm')) ?>" />
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="btn btn-outline-danger col-auto" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                        <button type="submit" class="btn btn-danger col-auto">
                            🗑️ Supprimer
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
?>

<!-- Suppression d'une demande d'inscription -->
<?php

    if ($userRole == 'Candidate'){
        // Récupération des demandes d'inscriptions
        $getRegistrationRequests = getRegistrationRequests($userId, 'all');

        foreach($getRegistrationRequests as $getRegistrationRequest){
?>
<div class="modal fade" id="deletingARegistrationRequestModal" aria-labelledby="deletingARegistrationRequestLabel" tabindex="-1" data-modalGroup="requestGroup" data-modalBranch="4" data-modalLevel="2" data-modalRequestId="<?= $getRegistrationRequest['id'] ?>">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 text-danger-emphasis" id="deletingARegistrationRequestLabel">🗑️ Suppression de la demande d'inscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=accueil">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-auto">
                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>
                                                Identifiant de
                                                <?php
                                                    if (!empty(secure($getRegistrationRequest['source_type']))){
                                                        if (secure($getRegistrationRequest['source_type']) == 'exam'){
                                                            echo 'l\'examen';
                                                        }elseif(secure($getRegistrationRequest['source_type']) == 'template'){
                                                            echo 'du template';
                                                        }
                                                    }
                                                ?> :
                                            </em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= secure($getRegistrationRequest['source_id']) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Statuts de la demande d'inscription : </em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em>
                                                <?php 
                                                    if (!empty($getRegistrationRequest['status'])){
                                                        if(secure($getRegistrationRequest['status']) == 'pending'){
                                                            echo '<span class="badge bg-secondary small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">⏳ En cours</span>';
                                                        }elseif(secure($getRegistrationRequest['status']) == 'approved'){
                                                            echo '<span class="badge bg-success small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">✅ Approuvé</span>';
                                                        }elseif(secure($getRegistrationRequest['status']) == 'rejected'){
                                                            echo '<span class="badge bg-danger small" style="font-size: 0.7rem; padding: 0.3em 0.5em;">❌ Refusé</span>';
                                                        }
                                                    }
                                                ?>
                                            </em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Accès au corrigé : </em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em>
                                                <?php 
                                                    if (!empty(secure($getRegistrationRequest['canSeeCorrection']))){
                                                        if (secure($getRegistrationRequest['canSeeCorrection']) == 'true'){
                                                            echo '🔓 Accès à la correction autorisé';
                                                        }elseif(secure($getRegistrationRequest['canSeeCorrection']) == 'false'){
                                                            echo '🔒 Accès à la correction révoqué';
                                                        }
                                                    }
                                                ?> 
                                            </em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Création de la demande d'inscription : </em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= formatDateFr(secure($getRegistrationRequest['created_at'])) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Dernière modification de la demande d'inscription :</em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= formatDateFr(secure($getRegistrationRequest['updated_at'])) ?></em>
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
                            Cette action est <strong>irréversible</strong>. Êtes-vous certain de vouloir supprimer cette demande d'inscription ?
                        </p>
                        <p class="mb-0 text-muted fst-italic">
                            Toutes les données associées seront définitivement perdues.
                        </p>
                        <p class="mb-0 text-muted fst-italic mt-4">
                            <strong>ℹ️ À noter :</strong> la suppression de la <em>demande</em> n'annule pas l'<em>inscription</em> elle-même.
                        </p>
                    </div>
                </div>
                <div class="modal-footer justify-content-between flex-wrap">
                    <input type="hidden" name="traitement" value="deleteRegistrationRequest" />
                    <input type="hidden" name="requestId" value="<?= $getRegistrationRequest['id'] ?>" />
                    <input type="hidden" name="form_id" value="deletingARegistrationRequestForm" />
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('deletingARegistrationRequestForm')) ?>" />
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
                            🗑️ Supprimer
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
?>

<!-- Suppression d'une inscription -->
<?php

    if ($userRole == 'Candidate'){
        // Récupération des demandes d'inscriptions
        $getUserExams = getUserExams($userId);

        foreach($getUserExams as $getUserExam){
?>
<div class="modal fade" id="deletingARegistrationModal" aria-labelledby="deletingARegistrationLabel" tabindex="-1" data-modalGroup="examGroup" data-modalBranch="5" data-modalLevel="2" data-modalRequestId="<?= $getUserExam['exam_id'] ?>">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 text-danger-emphasis" id="deletingARegistrationLabel">🗑️ Suppression de l'inscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="?script=accueil">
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
                                            <em><?= secure($getUserExam['exam_id']) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Date d'inscription :</em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em><?= formatDateFr(secure($getUserExam['date'])) ?></em>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline gap-3">
                                        <div class="flex-shrink-0 text-end fw-bold" style="min-width: 140px;">
                                            <em>Accès au corrigé : </em>
                                        </div>
                                        <div class="flex-grow-1 text-start text-break">
                                            <em>
                                                <?php 
                                                    if (secure($getUserExam['canSeeCorrection'])){
                                                        echo '🔒 Accès à la correction autorisé';
                                                    }else{
                                                        echo '🔓 Accès à la correction révoqué';
                                                    }
                                                ?> 
                                            </em>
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
                            Cette action est <strong>irréversible</strong>. Êtes-vous certain de vouloir supprimer cette inscription ?
                        </p>
                        <p class="mb-0 text-muted fst-italic">
                            Toutes les données associées seront définitivement perdues.
                        </p>
                    </div>
                </div>
                <div class="modal-footer flex-wrap justify-content-end w-100">
                    <input type="hidden" name="traitement" value="deleteRegistration" />
                    <input type="hidden" name="registrationId" value="<?= $getUserExam['exam_id'] ?>" />
                    <input type="hidden" name="form_id" value="deleteRegistrationForm" />
                    <input type="hidden" name="csrf_token" value="<?= secure(getCsrfToken('deleteRegistrationForm')) ?>" />
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="btn btn-outline-danger col-auto" data-bs-dismiss="modal" aria-label="Fermer">
                            ❌ Fermer
                        </button>
                        <button type="submit" class="btn btn-danger col-auto">
                            🗑️ Supprimer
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
?>
<?php
    if ($userRole == 'Administrator'){
?>
<!-- Script pour le modal d'examen -->
<script>
    const existingTemplateNamesSource = <?= json_encode(array_values(array_filter(scandir(EXAM_DIR_PATH), function($item) {
        return is_dir(EXAM_DIR_PATH . '/' . $item) && $item !== '.' && $item !== '..';
    }))); ?>;
</script>
<script src="assets/js/function.createExamModal.js"></script>
<?php 
    }

    if ($userRole == 'Candidate'){
?>
<!-- Script pour le modal de formulaire d'inscription -->
<script src="assets/js/function.createRegisterModal.js"></script>
<?php 
    }
?>