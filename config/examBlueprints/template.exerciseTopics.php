<?php

    /**
     * 🧱 Fichier d’examen — structure verrouillée
     * 
     * Ce fichier est exécuté dans le cadre d’un exercice technique.
     * Il contient les protections d’accès, les chargements dynamiques, et les repères d’injection.
     * 
     * ⚠️ Ne pas modifier les blocs situés avant le bandeau "Zone de création de l’exercice"
     * Toute modification ici peut compromettre la sécurité, la traçabilité ou la logique d’évaluation.
     * 
     */

    // Démarrage sécurisé de la session
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Chargement conditionnel des fonctions (uniquement en cas de violation)
    if (file_exists('../../../config/function.php')) {
        require_once('../../../config/function.php');
    }

    // Configuration de la redirection en cas d’accès non autorisé
    $headerLocation = '../../../?section=accueil';

    // Contrôle de l’identité utilisateur
    if (empty($_SESSION['user']['role']) || empty($_SESSION['user']['id'])) {
        setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à accéder à cet examen !');
        header('Location:' . $headerLocation);
        exit();
    }

    // Récupération des informations utilisateur
    $userRole = secure($_SESSION['user']['role']);
    $userId = secure($_SESSION['user']['id']);

    // Récupération des informations de l'examen
    $examID = secure($_GET['examID']);
    $examMode = secure($_GET['examMode']);
    $section = secure($_GET['section']);

    // Récupération des données de l’examen
    $examArray = getExamByID($examID);
    $examTemplate = $examArray['template'];

    // Appel de la fonction de protection d’accès
    protectExamAccess($userRole, $userId, $examID, $examMode, $section, $headerLocation);

    // Inclusion dynamique du fichier de code associé à l’exercice
    $targetPath = __DIR__ . '/../exerciseCodes/' . basename(__FILE__);
    if (file_exists($targetPath)) {
        require_once($targetPath);
    } else {
        logAction('file_include_failure', "Impossible d’inclure le fichier de code $targetPath de l'exercice", 'system');
    }

    // Affichage conditionné selon le mode d’examen
    if (!empty($_GET['examMode'])) {

?>

<!-- 🧪 Zone de création de l’exercice — début -->
<!-- 
    À partir d’ici, les créateurs peuvent écrire librement le contenu de l’exercice.
    Ce bloc est affiché uniquement en mode sujet ou corrigé.
    ⚠️ Ne pas modifier les blocs externes à cette zone.
-->

<?php if ($_GET['examMode'] == 'examTopic') { ?>

<!-- 📘 Bloc sujet — affiché uniquement en mode "examTopic" -->
<!-- Écrire ici le contenu du sujet destiné au candidat -->

<?php } elseif ($_GET['examMode'] == 'examAnswerKey') { ?>

<!-- 📕 Bloc corrigé — affiché uniquement en mode "examAnswerKey" -->
<!-- Écrire ici le corrigé ou les explications destinées au candidat -->

<?php } ?>

<!-- 🧪 Zone de création de l’exercice — fin -->
<!-- 
    Fin de la zone modifiable par les créateurs.
    Toute logique insérée après ce bandeau sera visible dans tous les modes.
-->

<?php
    }

    /**
     * 📤 Fin du script — zone publique
     * 
     * À partir d’ici, tout ce qui est écrit sera visible pour tous les utilisateurs,
     * qu’ils soient en mode sujet ou en mode corrigé.
     * 
     * ⚠️ Ne pas insérer de contenu sensible ou d’instructions internes après ce point.
     * Utiliser cette zone uniquement pour les éléments partagés ou neutres.
     */

?>
