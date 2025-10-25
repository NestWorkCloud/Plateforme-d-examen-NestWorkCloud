<?php

    /**
     * 🧪 Génère la structure complète d’un examen vierge à partir d’un modèle pédagogique
     *
     * Fonction centrale pour initialiser un nouveau template d’examen dans `EXAM_DIR_PATH`.
     * Elle vérifie les doublons, prépare les dossiers, injecte les fichiers modèles et structure la hiérarchie pédagogique.
     *
     * 🔧 Étapes de génération :
     * - Vérifie que le dossier racine des examens existe (`ensureExamDirectory`)
     * - Refuse la création si un modèle portant le même nom existe déjà (`examTemplateExists`)
     * - Crée un dossier principal nommé selon `$examName`
     * - Initialise deux sous-dossiers : `exerciseCodes` (logique) et `exerciseTopics` (contenu)
     * - Charge le fichier `template.db.exam.php` qui définit la structure pédagogique :
     *   - Organisation hiérarchique : Parties → Catégories → Exercices
     *   - Chaque **partie** contient : nom, objectif, barème, durée (`durationOfTheTest`)
     *   - Chaque **catégorie** contient : nom, objectif, barème
     *   - Chaque **exercice** contient : nom, objectif, barème
     * - Génère dynamiquement les fichiers d’exercices dans chaque sous-dossier :
     *   - Nom des fichiers : `partXCategoryYExerciseZ.php`
     *   - Contenu injecté depuis :
     *     - `template.exerciseTopics.php` pour les fichiers HTML
     *     - `template.exerciseCodes.php` pour les fichiers PHP
     * - Crée un fichier `db.exam.php` contenant la structure pédagogique complète
     *
     * 🔁 Retour :
     * - `true` si tous les fichiers ont été créés avec succès
     * - `false` en cas d’erreur à n’importe quelle étape (dossier, lecture, écriture, structure invalide)
     *
     * 🎯 Objectif : produire un squelette d’examen prêt à être enrichi, évalué et versionné
     */
    function createExamTemplate(string $examName): bool {

        // Vérifie et prépare le répertoire racine des examens
        ensureExamDirectory();

        // Vérifie si un modèle avec ce nom existe déjà
        if (examTemplateExists($examName)) {
            return false; // Empêche la création en cas de doublon
        }

        // Détermine le chemin complet du dossier d’examen à créer
        $examPath = EXAM_DIR_PATH . '/' . $examName;

        // Crée les sous-dossiers nécessaires à la structure de l’examen
        $subDirs = ['exerciseCodes', 'exerciseTopics'];
        foreach ($subDirs as $dir) {
            $fullPath = $examPath . '/' . $dir;
            if (!is_dir($fullPath) && !mkdir($fullPath, 0755, true)) {
                return false; // Échec de la création d’un sous-dossier
            }
        }

        // Charge la structure pédagogique depuis le fichier modèle
        // Ce fichier doit définir une variable $exercises contenant la hiérarchie : parties → catégories → exercices
        require PATH_TO_TEMPLATE_DB;
        if (!isset($exercises) || !is_array($exercises)) {
            return false;
        }

        // Prépare la liste des fichiers à générer pour chaque type (topics et codes)
        $filesToCreate = [
            'exerciseTopics' => [],
            'exerciseCodes' => []
        ];

        // Parcourt la structure pédagogique pour générer les noms de fichiers
        foreach ($exercises as $partIndex => $part) {
            foreach ($part['categories'] as $catIndex => $category) {
                foreach ($category['exercises'] as $exIndex => $exercise) {
                    $fileName = "part{$partIndex}Category{$catIndex}Exercise{$exIndex}.php";
                    $filesToCreate['exerciseTopics'][] = $fileName;
                    $filesToCreate['exerciseCodes'][] = $fileName;
                }
            }
        }

        // Génère les fichiers d’exercices dans les sous-dossiers correspondants
        foreach ($filesToCreate as $dir => $files) {
            foreach ($files as $fileName) {
                $filePath = $examPath . '/' . $dir . '/' . $fileName;

                // Récupère le contenu du fichier modèle selon le type
                $templatePath = ($dir === 'exerciseTopics') ? PATH_TO_TEMPLATE_TOPICS : PATH_TO_TEMPLATE_CODES;
                $content = file_get_contents($templatePath);

                // Vérifie que le contenu est bien récupéré et que le fichier peut être écrit
                if ($content === false || file_put_contents($filePath, $content) === false) {
                    return false; // Échec de lecture ou d’écriture du fichier d’exercice
                }
            }
        }

        // Génère le fichier de structure pédagogique final dans le dossier principal
        $dbContent = file_get_contents(PATH_TO_TEMPLATE_DB);
        if ($dbContent === false || file_put_contents($examPath . '/db.exam.php', $dbContent) === false) {
            return false; // Échec de lecture ou d’écriture du fichier db.exam.php
        }

        // Tous les fichiers ont été créés avec succès
        return true;
    }

    /**
     * 🔍 Vérifie l’existence d’un modèle d’examen dans le répertoire prévu
     * 
     * - Normalise le nom fourni (suppression des tirets, espaces, underscores + minuscule)
     * - Vérifie que EXAM_DIR_PATH est défini et accessible 📁
     * - Parcourt les dossiers présents et les normalise également
     * - Retourne `true` si un dossier correspond au nom donné, sinon `false`
     * - Utile pour éviter les doublons avant la création d’un nouvel examen 🧠
     */
    function examTemplateExists(string $name): bool {
        $normalizedName = strtolower(str_replace(['-', '_', ' '], '', $name));
        if (!defined('EXAM_DIR_PATH') || !is_dir(EXAM_DIR_PATH)) {
            return false;
        }
        $folders = array_filter(scandir(EXAM_DIR_PATH), function ($folder) {
            return $folder !== '.' && $folder !== '..' && is_dir(EXAM_DIR_PATH . '/' . $folder);
        });
        foreach ($folders as $folder) {
            $normalizedFolder = strtolower(str_replace(['-', '_', ' '], '', $folder));
            if ($normalizedFolder === $normalizedName) {
                return true;
            }
        }
        return false;
    }

    /**
     * 🚫 Vérifie qu’un modèle d’examen n’existe pas encore
     * 
     * - Utilise examTemplateExists() pour tester la présence du dossier
     * - Retourne `true` si aucun modèle correspondant n’est trouvé
     * - Inverse logique utile pour les validations avant création 📦
     */
    function examTemplateNotExists(string $name): bool {
        return examTemplateExists($name) === false;
    }

    /**
     * 🔢 Compte le nombre total d’examens enregistrés
     * 
     * - Récupère la liste via getExamList()
     * - Retourne le nombre d’éléments présents dans le tableau
     * - Permet d’afficher des statistiques ou de gérer des quotas 📊
     */
    function countExams(): int {
        $examens = getExamList();
        return count($examens);
    }

    /**
     * 📄 Récupère la liste des examens depuis le fichier source
     * 
     * - Lit le fichier défini par EXAM_FILE_PATH ligne par ligne
     * - Ignore l’en-tête (ligne 0) et les lignes incomplètes
     * - Pour chaque ligne valide :
     *   - Sépare les données par `;`
     *   - Sécurise chaque champ (id, timestamp, nom, template)
     * - Retourne un tableau associatif contenant tous les examens
     * - Utile pour affichage, recherche ou traitement des examens 🧾
     */
    function getExamList(): array { 
        $file = EXAM_FILE_PATH;
        $examens = [];
        if (!file_exists($file)) {
            return $examens;
        }
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $index => $line) {
            if ($index === 0) {
                continue;
            }
            $parts = explode(';', $line);
            if (count($parts) < 4) {
                logAction('⚠️ parseError', "Ligne d’examen ignorée : nombre de champs insuffisant", 'system');
                continue;
            }
            $examens[] = [
                'id' => secure($parts[0]),
                'timestamp' => secure($parts[1]),
                'name' => secure($parts[2]),
                'template' => secure($parts[3])
            ];
        }
        return $examens;
    }

    /**
     * 🧭 Recherche un examen spécifique par son identifiant unique
     * 
     * - Lit le fichier défini par EXAM_FILE_PATH ligne par ligne
     * - Ignore l’en-tête et les lignes incomplètes
     * - Compare chaque ID avec celui fourni ($examID)
     * - Si correspondance trouvée → retourne les données sécurisées de l’examen :
     *   - id, timestamp, nom, template
     * - Sinon → retourne `null`
     * - Permet d’accéder rapidement aux détails d’un examen ciblé 🎯
     */
    function getExamByID($examID) {
        $file = EXAM_FILE_PATH;
        if (!file_exists($file)) {
            return null;
        }
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $index => $line) {
            if ($index === 0) {
                continue; // Ignore l’en-tête
            }
            $parts = explode(';', $line);
            if (count($parts) < 4) {
                logAction('⚠️ parseError', "Ligne d'examen incomplète ignorée", 'system');
                continue;
            }
            if ((string)trim($parts[0]) === (string)$examID) {
                return [
                    'id' => secure($parts[0]),
                    'timestamp' => secure($parts[1]),
                    'name' => secure($parts[2]),
                    'template' => secure($parts[3])
                ];
            }
        }
        return null;
    }

    /**
     * 🧾 Vérifie si un examen existe dans le fichier source
     * 
     * - Lit le fichier défini par EXAM_FILE_PATH ligne par ligne
     * - Ignore l’en-tête et les lignes incomplètes
     * - Compare chaque identifiant avec celui fourni ($id), après sécurisation 🔐
     * - Retourne `true` si une correspondance est trouvée, sinon `false`
     * - Utile pour valider l’unicité d’un examen ou contrôler son accès 🎓
     */
    function examExists($id) {
        $file = EXAM_FILE_PATH;
        if (!file_exists($file)) {
            return false;
        }
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $index => $line) {
            if ($index === 0) {
                continue;
            }
            $parts = explode(';', $line);
            if (count($parts) < 2) {
                continue;
            }
            if (secure($parts[0]) === secure($id)) {
                return true;
            }
        }
        return false;
    }

    /**
     * 🧬 Génère un identifiant unique pour un nouvel examen
     * 
     * - Crée un ID aléatoire sécurisé (32 caractères hexadécimaux) via random_bytes()
     * - Vérifie que l’ID n’existe pas déjà avec examExists() 🔁
     * - Boucle jusqu’à obtenir un identifiant totalement inédit
     * - Retourne l’ID prêt à être utilisé pour l’enregistrement d’un nouvel examen 🆕
     */
    function generateExamId() {
        do {
            $id = bin2hex(random_bytes(16));
        } while (examExists($id));
        return $id;
    }

    /**
     * 📝 Ajoute un nouvel examen dans le fichier CSV de référence
     *
     * Fonction utilisée pour enregistrer un examen dans le système, en évitant les doublons.
     *
     * 🔍 Étapes de traitement :
     * - Vérifie si l’ID existe déjà via `examExists($id)`
     *   - Si oui : ne fait rien et retourne `true`
     * - Génère un timestamp via `getCurrentTimestamp()`
     * - Formate la ligne CSV au format : `id;timestamp;nom;template`
     * - Tente d’ajouter la ligne au fichier défini par `EXAM_FILE_PATH`
     *   - Si l’écriture échoue : journalise une erreur et retourne `false`
     * - Si l’ajout réussit :
     *   - Journalise l’action via `logAction()` :
     *     - Action : `"addExam"`
     *     - Détails : ID de l’examen ajouté
     *     - Utilisateur : ID en session ou `"system"` par défaut
     *
     * ✅ Retour :
     * - `true` si l’examen existe déjà ou a été ajouté avec succès
     * - `false` en cas d’échec d’écriture dans le fichier
     */
    function addExamToCsv(string $id, string $name, string $template): bool {
        if (examExists($id)) {
            return true; // ✅ Examen déjà présent
        }
        $timestamp = getCurrentTimestamp();
        $line = "$id;$timestamp;$name;$template\n";
        $csvPath = EXAM_FILE_PATH;
        // Tentative d’écriture
        $result = file_put_contents($csvPath, $line, FILE_APPEND);
        if ($result === false) {
            logAction('❌ writeError', "Échec lors de l'ajout de l'examen ID {$id}", 'system');
            return false; // ❌ Échec d’écriture
        }
        $logUserId = $_SESSION['user']['id'] ?? 'system';
        logAction('addExam', "Ajout de l'examen ID {$id}", $logUserId);
        return true; // ✅ Créé avec succès
    }

    /**
     * 🗑️ Supprime un examen du fichier CSV de référence
     * 
     * - Vérifie que l’examen existe via examExists() ✅
     * - Lit le fichier EXAM_FILE_PATH ligne par ligne
     * - Conserve l’en-tête et toutes les lignes sauf celle correspondant à $idToDelete
     * - Réécrit le fichier avec les lignes restantes ✂️
     * - Journalise l’action avec logAction() :
     *   - Action : "deleteExam"
     *   - Détails : ID de l’examen supprimé
     *   - Utilisateur : ID en session ou "system" par défaut
     * - Permet de retirer proprement un examen du système sans altérer les autres 📉
     */
    function deleteExamFromCsv($idToDelete): void {
        if (!examExists($idToDelete)) {
            return;
        }
        $file = EXAM_FILE_PATH;
        if (!file_exists($file)) {
            return;
        }
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $newLines = [];
        foreach ($lines as $index => $line) {
            if ($index === 0) {
                $newLines[] = $line;
                continue;
            }
            $parts = explode(';', $line);
            if (count($parts) < 4) {
                logAction('⚠️ parseError', "Ligne d’examen ignorée : nombre de champs insuffisant", 'system');
                continue;
            }
            if (secure($parts[0]) !== secure($idToDelete)) {
                $newLines[] = implode(';', $parts);
            }
        }
        file_put_contents($file, implode("\n", $newLines) . "\n");
        $logUserId = $_SESSION['user']['id'] ?? 'system';
        logAction('deleteExam', "Suppression de l'examen ID {$idToDelete}", $logUserId);
    }

    /**
     * 🔐 protectExamAccess — Sécurisation de l’accès aux sujets et corrigés d’examen
     * 
     * Cette fonction contrôle l’accès à un examen en fonction :
     * - du rôle utilisateur (Candidate, Administrator, Proofreader)
     * - du mode d’accès (examTopic ou examAnswerKey)
     * - de l’identifiant d’examen et de la section attendue
     * 
     * Elle vérifie les paramètres critiques, bloque toute tentative d’intrusion,
     * et interrompt le traitement en cas d’accès non autorisé.
     * 
     * Chaque refus d’accès est enregistré via logAction() avec l’action `exam_access_denied` 📛
     * Toute modification de cette fonction peut compromettre la sécurité du sujet ou entraîner une fuite du corrigé 🚫
     */
    function protectExamAccess($userRole, $userId, $examID, $examMode, $section, $headerLocation) {
        // 🧱 Vérification des paramètres GET critiques
        if (
            $section !== 'sujetNewExamen' ||
            !in_array($examMode, ['examTopic', 'examAnswerKey']) ||
            empty($examID)
        ) {
            logAction('exam_access_denied', "Intrusion détectée : paramètres GET invalides", $userId);
            setAlert('danger', 'Examen', 'Protection contre les intrusions déclenchée !');
            header('Location:' . $headerLocation);
            exit();
        }
        // 📦 Bloc Sujet — accès au contenu de l’examen
        if ($examMode === 'examTopic') {
            if ($userRole === 'Candidate') {
                $isUserRegistered = isUserRegistered($userId, $examID);
                if (empty($isUserRegistered['registered'])) {
                    logAction('exam_access_denied', "Candidat non inscrit à l’examen $examID", $userId);
                    setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à accéder à cet examen !');
                    header('Location:' . $headerLocation);
                    exit();
                }
            } elseif (!in_array($userRole, ['Administrator', 'Proofreader'])) {
                logAction('exam_access_denied', "Rôle non autorisé pour accéder au sujet : $userRole", $userId);
                setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à accéder à cet examen !');
                header('Location:' . $headerLocation);
                exit();
            }
        }
        // 🧾 Bloc Corrigé — accès à la correction de l’examen
        if ($examMode === 'examAnswerKey') {
            if ($userRole === 'Candidate') {
                $isUserRegistered = isUserRegistered($userId, $examID);
                if (empty($isUserRegistered['canSeeCorrection'])) {
                    logAction('exam_access_denied', "Candidat interdit de voir le corrigé de l’examen $examID", $userId);
                    setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à voir le corrigé de cet examen !');
                    header('Location:' . $headerLocation);
                    exit();
                }
            } elseif (!in_array($userRole, ['Administrator', 'Proofreader'])) {
                logAction('exam_access_denied', "Rôle non autorisé pour voir le corrigé : $userRole", $userId);
                setAlert('danger', 'Examen', 'Vous n’êtes pas autorisé à voir le corrigé de cet examen !');
                header('Location:' . $headerLocation);
                exit();
            }
        }
    }

?>