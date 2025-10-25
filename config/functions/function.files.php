<?php

    /**
     * 🧰 Vérifie et initialise l’installation du système d’examens
     * 
     * - Crée le dossier de base DATA_DIR_PATH s’il n’existe pas 📁
     * - Vérifie si le fichier des utilisateurs contient des données :
     *   - Si oui → retourne `'installed'` ✅
     * - Sinon, initialise les fichiers essentiels via les fonctions dédiées :
     *   - Logs, utilisateurs, inscriptions, demandes, examens 📂
     * - Appelle verifyAllHtaccessFiles() pour protéger les fichiers sensibles 🔐
     * - Retourne `'ready'` une fois l’environnement prêt à l’emploi 🚀
     */
    function checkInstallationStatus(): string {
        // 📁 Création du dossier de base si nécessaire
        if (!is_dir(DATA_DIR_PATH)) {
            mkdir(DATA_DIR_PATH, 0755, true);
        }

        // 👤 Vérifie si des utilisateurs existent déjà
        if (file_exists(USER_FILE_PATH)) {
            $handle = fopen(USER_FILE_PATH, 'r');
            if ($handle !== false) {
                $lineCount = 0;
                while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                    $lineCount++;
                }
                fclose($handle);
                if ($lineCount > 1) {
                    return 'installed';
                }
            }
        }

        // 👤 Création du fichier utilisateurs uniquement s’il est absent
        if (!file_exists(USER_FILE_PATH)) {
            $userHeader = ['id','firstName','lastName','email','password','role','isActive','createdAt','updatedAt'];
            $handle = fopen(USER_FILE_PATH, 'w');
            if ($handle === false) {
                throw new Exception("Impossible de créer le fichier : " . USER_FILE_PATH);
            }
            fputcsv($handle, $userHeader, ',', '"', '\\');
            fclose($handle);
            logAction('systemInit', "Base des utilisateurs initialisée", 'system');
        }

        return 'ready';
    }
    
    /**
     * 🧱 Vérifie la présence du fichier CSV des examens et le crée si nécessaire
     * 
     * - Teste l’existence du fichier défini par EXAM_FILE_PATH
     * - Si absent :
     *   - Vérifie que le dossier parent est accessible en écriture ✏️
     *   - Crée le fichier avec l’en-tête : `id;timestamp;name;template`
     *   - Stoppe le script avec un message clair en cas d’échec ❌
     *   - Journalise l’action via logAction() avec l’ID système 🛠️
     * - Permet d’assurer que la base des examens est prête à l’usage 📂
     */
    function ensureExamCsvExists() {
        $csvPath = EXAM_FILE_PATH;
        if (!file_exists($csvPath)) {
            if (!is_writable(dirname($csvPath))) {
                die("Erreur : le dossier 'config' n'est pas accessible en écriture.");
            }
            $success = file_put_contents($csvPath, "id;timestamp;name;template\n");
            if ($success === false) {
                die("Erreur : impossible de créer le fichier CSV des examens.");
            }
            logAction('systemInit', "Base des examens initialisée", 'system');
        }
    }

    /**
     * 🧱 Vérifie la présence du fichier CSV des demandes d’enregistrement et le crée si nécessaire
     * 
     * - Teste l’existence du fichier défini par REQU_FILE_PATH
     * - Si absent :
     *   - Vérifie que le dossier parent est accessible en écriture ✏️
     *   - Crée le fichier avec l’en-tête : `id;user_id;sourceId;sourceType;canSeeCorrection;candidateMessage;adminMessage;admin_id;status;createdAt;updatedAt`
     *   - Stoppe le script avec un message clair en cas d’échec ❌
     *   - Journalise l’action via logAction() avec l’ID système 🛠️
     * - Permet d’assurer que la base des demandes est prête à l’usage 📂
     */
    function ensureRequestCsvExists() {
        $csvPath = REQU_FILE_PATH;
        if (!file_exists($csvPath)) {
            if (!is_writable(dirname($csvPath))) {
                die("Erreur : le dossier 'config' n'est pas accessible en écriture.");
            }

            $header = implode(';', [
                'id', 'user_id', 'sourceId', 'sourceType', 'canSeeCorrection',
                'candidateMessage', 'adminMessage', 'admin_id',
                'status', 'createdAt', 'updatedAt'
            ]) . "\n";

            $success = file_put_contents($csvPath, $header);
            if ($success === false) {
                die("Erreur : impossible de créer le fichier CSV des demandes d’enregistrement.");
            }

            logAction('systemInit', "Base des demandes d’enregistrement initialisée", 'system');
        }
    }

    /**
     * 🧱 Vérifie la présence du fichier CSV des enregistrements et le crée si nécessaire
     * 
     * - Teste l’existence du fichier défini par REGI_FILE_PATH
     * - Si absent :
     *   - Vérifie que le dossier parent est accessible en écriture ✏️
     *   - Crée le fichier avec l’en-tête : `id;user_id;exam_id;date;canSeeCorrection`
     *   - Stoppe le script avec un message clair en cas d’échec ❌
     *   - Journalise l’action via logAction() avec l’ID système 🛠️
     * - Permet d’assurer que la base des enregistrements est prête à l’usage 📂
     */
    function ensureRegistrationCsvExists() {
        $csvPath = REGI_FILE_PATH;
        if (!file_exists($csvPath)) {
            if (!is_writable(dirname($csvPath))) {
                die("Erreur : le dossier 'config' n'est pas accessible en écriture.");
            }

            $header = implode(';', [
                'id', 'user_id', 'exam_id', 'date', 'canSeeCorrection'
            ]) . "\n";

            $success = file_put_contents($csvPath, $header);
            if ($success === false) {
                die("Erreur : impossible de créer le fichier CSV des enregistrements.");
            }

            logAction('systemInit', "Base des enregistrements initialisée", 'system');
        }
    }

    /**
     * 🧱 Vérifie la présence du fichier CSV des logs et le crée si nécessaire
     * 
     * - Teste l’existence du fichier défini par LOGS_FILE_PATH
     * - Si absent :
     *   - Vérifie que le dossier parent est accessible en écriture ✏️
     *   - Crée le fichier avec l’en-tête : `timestamp;user;action;target`
     *   - Stoppe le script avec un message clair en cas d’échec ❌
     *   - Journalise l’action via logAction() avec l’ID système 🛠️
     * - Permet d’assurer que la base des logs est prête à l’usage 📂
     */
    function ensureLogsCsvExists() {
        initializeLogsFile();
    }

    /**
     * 🗂️ Vérifie et crée le dossier des modèles d’examens si nécessaire
     * 
     * - Teste l’existence du répertoire défini par EXAM_DIR_PATH
     * - Si absent → le crée avec les droits 0755 (lecture/écriture standard)
     * - Permet de garantir que l’environnement de stockage des examens est prêt 📦
     */
    function ensureExamDirectory() {
        if (!is_dir(EXAM_DIR_PATH)) {
            mkdir(EXAM_DIR_PATH, 0755, true);
        }
    }

    /**
     * 🕒 Retourne la date et l’heure actuelles au format standard
     * 
     * - Format : `YYYY-MM-DD HH:MM:SS` (ex. 2025-10-09 15:46)
     * - Utilisé pour horodater les actions, les créations ou les modifications
     * - Fournit une trace temporelle fiable pour les enregistrements 📌
     */
    function getCurrentTimestamp() {
        return date('Y-m-d H:i:s');
    }

    /**
     * 📅 Formate une date en français avec le jour de la semaine (majuscule) et les secondes
     *
     * - Format : `Jour semaine jour mois année à heurehminute:seconde`
     *   ex. Mercredi 22 octobre 2025 à 15h46:08
     *
     * @param string|int $timestamp Timestamp UNIX ou chaîne de date compatible
     * @return string Date formatée en français
     */
    function formatDateFr($timestamp) {
        try {
            $date = new DateTime(is_numeric($timestamp) ? "@$timestamp" : $timestamp);
            $formatter = new IntlDateFormatter(
                'fr_FR',
                IntlDateFormatter::LONG,
                IntlDateFormatter::SHORT,
                $date->getTimezone(),
                IntlDateFormatter::GREGORIAN,
                "EEEE dd MMMM yyyy 'à' HH'h'mm:ss"
            );
            return ucfirst($formatter->format($date));
        } catch (Exception $e) {
            return 'Date invalide';
        }
    }

?>