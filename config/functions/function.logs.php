<?php
	
	/**
	 * 📓 Initialise le fichier de logs du système si nécessaire
	 * 
	 * - Vérifie que le dossier DATA_DIR_PATH existe, sinon le crée 🗂️
	 * - Si le fichier LOGS_FILE_PATH existe déjà → retourne `true`
	 * - Sinon :
	 *   - Crée le fichier et écrit l’en-tête CSV : `timestamp`, `user`, `action`, `target`
	 *   - Journalise l’action via logAction() 🛠️
	 *   - Retourne `true` si tout s’est bien passé, sinon `false` ❌
	 * - Permet de garantir un suivi des actions système dès le démarrage 🔍
	 */
	function initializeLogsFile(): bool {
	    if (!is_dir(DATA_DIR_PATH)) {
	        if (!mkdir(DATA_DIR_PATH, 0755, true)) {
	            return false;
	        }
	    }
	    if (file_exists(LOGS_FILE_PATH)) {
	        return true;
	    }
	    $handle = fopen(LOGS_FILE_PATH, 'w');
	    if ($handle === false) {
	        return false;
	    }
	    $headers = ['timestamp', 'user', 'action', 'target'];
	    fputcsv($handle, $headers, ',', '"', '\\');
	    fclose($handle);
	    logAction('systemInit', "Journal système initialisé", 'system');
	    return true;
	}

	/**
	 * 🪵 Enregistre une action dans le fichier de logs du système
	 * 
	 * - Vérifie que le fichier LOGS_FILE_PATH existe, sinon le crée via initializeLogsFile() 🧱
	 * - Génère un timestamp au format `YYYY-MM-DD HH:MM:SS`
	 * - Ouvre le fichier en mode ajout (`a`) et écrit une ligne CSV :
	 *   - `timestamp`, `userId`, `action`, `details`
	 * - Retourne `true` si l’écriture réussit, sinon `false` ❌
	 * - Permet de tracer toutes les opérations importantes du système 🔍
	 */
	function logAction(string $action, string $details, $userId = 'system'): bool {
	    if (!file_exists(LOGS_FILE_PATH)) {
	        if (!initializeLogsFile()) {
	            return false;
	        }
	    }
	    $timestamp = date('Y-m-d H:i:s');
	    $handle = fopen(LOGS_FILE_PATH, 'a');
	    if ($handle === false) {
	        return false;
	    }
	    $row = [$timestamp, $userId, $action, $details];
	    fputcsv($handle, $row, ',', '"', '\\');
	    fclose($handle);
	    return true;
	}

	/**
	 * 🧹 Réinitialise complètement le fichier de logs du système
	 * 
	 * - Supprime le fichier LOGS_FILE_PATH s’il existe 🗑️
	 * - Réinitialise le fichier via initializeLogsFile() :
	 *   - Recréation avec en-tête CSV : `timestamp`, `user`, `action`, `target`
	 * - Journalise l’opération avec logAction() :
	 *   - Action : "purgeLogs"
	 *   - Détails : confirmation de la purge
	 *   - Utilisateur : ID en session ou "system" par défaut
	 * - Retourne `true` si la purge est réussie, sinon `false` ❌
	 */
	function purgeLogs(): bool {
	    if (file_exists(LOGS_FILE_PATH)) {
	        if (!unlink(LOGS_FILE_PATH)) {
	            return false;
	        }
	    }
	    $success = initializeLogsFile();
	    if ($success) {
	        $logUserId = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : 'system';
	        logAction('purgeLogs', "Fichier de logs purgé", $logUserId);
	    }
	    return $success;
	}

	/**
	 * 📜 Récupère les dernières entrées du fichier de logs
	 * 
	 * - Vérifie l’existence du fichier LOGS_FILE_PATH
	 * - Ignore l’en-tête et les lignes vides
	 * - Récupère les `$limit` dernières lignes de données (par défaut : 10)
	 * - Associe chaque ligne aux clés de l’en-tête (`timestamp`, `user`, `action`, `target`)
	 * - Retourne les logs dans l’ordre chronologique inverse (du plus récent au plus ancien) 🔄
	 * - Permet d’afficher un historique rapide des dernières actions du système 🕵️‍♂️
	 */
	function getLastLogs(int $limit = 10): array {
	    $filePath = LOGS_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return [];
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return [];
	    }
	    $header = str_getcsv($lines[0], ',', '"', '\\');
	    $dataLines = array_slice($lines, 1);
	    $lastLines = array_slice($dataLines, -$limit);
	    $logs = [];
	    foreach ($lastLines as $line) {
	        $values = str_getcsv($line, ',', '"', '\\');
	        $logs[] = array_combine($header, $values);
	    }
	    return array_reverse($logs);
	}

?>