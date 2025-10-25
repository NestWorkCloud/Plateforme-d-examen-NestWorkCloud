<?php

	/**
	 * 📊 Compte les demandes d'inscription selon l'utilisateur et le statut
	 * 
	 * - Si $userId est fourni, filtre les demandes de cet utilisateur
	 * - Le paramètre $filter contrôle les statuts à inclure :
	 *   - 'all' → toutes les demandes
	 *   - 'active' → uniquement 'pending'
	 *   - 'closed' → uniquement 'approved' et 'rejected'
	 * 
	 * @param string|null $userId ID de l'utilisateur (optionnel)
	 * @param string $filter Type de filtrage : 'all', 'active', 'closed'
	 * @return int Nombre de demandes correspondantes
	 */
	function countRegistrationRequests(?string $userId = null, string $filter = 'all'): int {
	    $requests = getRegistrationRequests($userId);
	    $count = 0;
	    foreach ($requests as $request) {
	        $status = strtolower(trim($request['status']));
	        switch ($filter) {
	            case 'active':
	                if ($status === 'pending') {
	                    $count++;
	                }
	                break;
	            case 'closed':
	                if (in_array($status, ['approved', 'rejected'])) {
	                    $count++;
	                }
	                break;
	            case 'all':
	            default:
	                $count++;
	                break;
	        }
	    }
	    return $count;
	}

	/**
	 * 📥 Récupère une demande d'enregistrement spécifique depuis REQU_FILE_PATH
	 * 
	 * - Recherche la ligne correspondant à l'identifiant fourni
	 * - Retourne un tableau associatif représentant la demande
	 * - Si aucune correspondance, retourne null
	 * 
	 * @param string $requestId Identifiant unique de la demande
	 * @return array|null Détails de la demande ou null si introuvable
	 */
	function getRegistrationRequestById(string $requestId): ?array {
	    $filePath = REQU_FILE_PATH;
	    // 📁 Vérifie que le fichier existe
	    if (!file_exists($filePath)) {
	        return null;
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return null;
	    }
	    $firstLine = true;
	    while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	        if ($firstLine) {
	            $firstLine = false;
	            continue;
	        }
	        // 🧱 Construction de la ligne en tableau associatif
	        $request = [
	            'id' => $line[0] ?? '',
	            'user_id' => $line[1] ?? '',
	            'source_id' => $line[2] ?? '',
	            'source_type' => $line[3] ?? '',
	            'canSeeCorrection' => $line[4] ?? '',
	            'candidateMessage' => $line[5] ?? '',
	            'adminMessage' => $line[6] ?? '',
	            'admin_id' => $line[7] ?? '',
	            'status' => $line[8] ?? '',
	            'created_at' => $line[9] ?? '',
	            'updated_at' => $line[10] ?? ''
	        ];
	        // 🔍 Vérifie si l'identifiant correspond
	        if ($request['id'] === $requestId) {
	            fclose($handle);
	            return $request;
	        }
	    }
	    fclose($handle);
	    return null;
	}

	/**
	 * 🔍 Vérifie si une demande d'enregistrement en attente existe déjà pour un examen donné
	 * 
	 * @param string $userId ID du candidat
	 * @param string $examId ID de l'examen
	 * @return bool true si une demande en attente existe déjà, false sinon
	 */
	function hasExistingExamRequest(string $userId, string $examId): bool {
	    $filePath = REQU_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return false;
	    }
	    $firstLine = true;
	    while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	        if ($firstLine) {
	            $firstLine = false;
	            continue;
	        }
	        // 🧠 Vérifie si l'utilisateur a déjà demandé cet examen et que la demande est en attente
	        if (
	            trim($line[1]) === trim($userId) &&
	            trim($line[2]) === trim($examId) &&
	            trim($line[3]) === 'exam' &&
	            strtolower(trim($line[8])) === 'pending' // ✅ colonne statut
	        ) {
	            fclose($handle);
	            return true;
	        }
	    }
	    fclose($handle);
	    return false;
	}

	/**
	 * 📝 Crée une nouvelle demande d'inscription dans REQU_FILE_PATH
	 * 
	 * @param string $userId ID du candidat
	 * @param string $sourceId ID de l’examen ou du template
	 * @param string $sourceType Type de source : 'exam' ou 'template'
	 * @param bool $canSeeCorrection Accès à la correction demandé
	 * @param string $candidateMessage Message du candidat
	 * @return bool true si la demande a été ajoutée, false sinon
	 */
	function addRequestRegistration(string $userId, string $sourceId, string $sourceType, bool $canSeeCorrection = false, string $candidateMessage = ''): bool {
	    $filePath = REQU_FILE_PATH;
	    $now = date('Y-m-d H:i:s');
	    $id = 1;

	    // 📁 Lecture du fichier pour déterminer le prochain ID
	    if (file_exists($filePath)) {
	        $handle = fopen($filePath, 'r');
	        $firstLine = true;
	        while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	            if ($firstLine) {
	                $firstLine = false;
	                continue;
	            }

	            // Refus si une demande existe déjà sur cet examen
	            if (
	                $sourceType === 'exam' &&
	                trim($line[1]) === trim($userId) &&
	                trim($line[2]) === trim($sourceId) &&
	                trim($line[3]) === 'exam' &&
    				strtolower(trim($line[8])) === 'pending'
	            ){
	                fclose($handle);
	                logAction('requestDuplicateExam', "Demande déjà en attente pour examen ID {$sourceId}", $userId);
	                return false;
	            }

	            $id = max($id, (int)$line[0] + 1);
	        }
	        fclose($handle);
	    }

	    // 🧱 Construction de la nouvelle ligne
	    $newRequest = [
	        $id,
	        $userId,
	        $sourceId,
	        $sourceType,
	        $canSeeCorrection ? 'true' : 'false',
	        $candidateMessage,
	        '',         // adminMessage
	        '',         // admin_id
	        'pending',  // ⏳ Statut initial
	        $now,
	        $now
	    ];

	    // 🖊️ Écriture dans le fichier
	    $handle = fopen($filePath, 'a');
	    if ($handle === false) {
	        return false;
	    }
	    fputcsv($handle, $newRequest, ';', '"', '\\');
	    fclose($handle);

	    // 🧾 Journalisation
	    $logUserId = $_SESSION['user']['id'] ?? 'system';
	    if (strtolower($sourceType) === 'exam'){
	    	$sourceId = 'l\''.$sourceId;
	    }elseif(strtolower($sourceType) === 'template'){
	    	$sourceId = 'le '.$sourceId;
	    }
	    logAction('requestAdd', "Demande d’inscription créée pour {$sourceType} ID {$sourceId}", $logUserId);

	    return true;
	}

	/**
	 * ✏️ Met à jour une demande d'inscription existante dans REQU_FILE_PATH
	 * 
	 * - Recherche la ligne correspondant à l'identifiant fourni
	 * - Met à jour les champs transmis dans $updates
	 * - Journalise l’action
	 * 
	 * @param string $requestId Identifiant de la demande à modifier
	 * @param array $updates Tableau associatif des champs à mettre à jour (ex: ['status' => 'approved', 'adminMessage' => 'Motif'])
	 * @param string $adminId ID de l’administrateur effectuant la modification
	 * @return bool true si la mise à jour a réussi, false sinon
	 */
	function updateRequestRegistration(string $requestId, array $updates, string $adminId): bool {
	    $filePath = REQU_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $rows = [];
	    $updated = false;
	    $now = date('Y-m-d H:i:s');
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return false;
	    }
	    $firstLine = true;
	    while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	        if ($firstLine) {
	            $rows[] = $line; // Conserve l’en-tête
	            $firstLine = false;
	            continue;
	        }
	        if ((string)$line[0] === (string)$requestId) {
	            // 🧱 Mise à jour des champs
	            $line[6] = $updates['adminMessage'] ?? $line[6]; // adminMessage
	            $line[7] = $adminId;                             // admin_id
	            $line[8] = $updates['status'] ?? $line[8];       // status
	            $line[10] = $now;                                // updated_at
	            $updated = true;
	        }
	        $rows[] = $line;
	    }
	    fclose($handle);
	    if (!$updated) {
	        return false;
	    }
	    // 🖊️ Réécriture complète du fichier
	    $handle = fopen($filePath, 'w');
	    if ($handle === false) {
	        return false;
	    }
	    foreach ($rows as $row) {
	        fputcsv($handle, $row, ';', '"', '\\');
	    }
	    fclose($handle);
	    // 🧾 Journalisation
	    logAction('requestUpdate', "Demande d’inscription ID {$requestId} mise à jour", $adminId);
	    return true;
	}

	/**
	 * 📋 Récupère les demandes d'inscription selon l'utilisateur et le statut
	 * 
	 * - Si $userId est fourni, filtre les demandes de cet utilisateur
	 * - Le paramètre $filter contrôle les statuts à inclure :
	 *   - 'all' → toutes les demandes
	 *   - 'active' → uniquement 'pending'
	 *   - 'closed' → uniquement 'approved' et 'rejected'
	 * 
	 * @param string|null $userId ID de l'utilisateur (optionnel)
	 * @param string $filter Type de filtrage : 'all', 'active', 'closed'
	 * @return array Liste des demandes correspondantes
	 */
	function getRegistrationRequests(?string $userId = null, string $filter = 'all'): array {
	    $filePath = REQU_FILE_PATH;
	    $requests = [];
	    if (!file_exists($filePath)) {
	        return [];
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return [];
	    }
	    $firstLine = true;
	    while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	        if ($firstLine) {
	            $firstLine = false;
	            continue;
	        }
	        $request = [
	            'id' => $line[0] ?? '',
	            'user_id' => $line[1] ?? '',
	            'source_id' => $line[2] ?? '',
	            'source_type' => $line[3] ?? '',
	            'canSeeCorrection' => $line[4] ?? '',
	            'candidateMessage' => $line[5] ?? '',
	            'adminMessage' => $line[6] ?? '',
	            'admin_id' => $line[7] ?? '',
	            'status' => $line[8] ?? '',
	            'created_at' => $line[9] ?? '',
	            'updated_at' => $line[10] ?? ''
	        ];
	        // 🔍 Filtrage par utilisateur
	        if ($userId !== null && $request['user_id'] !== $userId) {
	            continue;
	        }
	        // 🔍 Filtrage par statut
	        $status = strtolower(trim($request['status']));
	        switch ($filter) {
	            case 'active':
	                if ($status !== 'pending') {
	                    continue 2;
	                }
	                break;
	            case 'closed':
	                if (!in_array($status, ['approved', 'rejected'])) {
	                    continue 2;
	                }
	                break;
	            case 'all':
	            default:
	                // Pas de filtrage
	                break;
	        }
	        $requests[] = $request;
	    }
	    fclose($handle);
	    return $requests;
	}

	/**
	 * 🔐 Vérifie si une demande appartient à un utilisateur donné
	 * 
	 * @param string $requestId ID de la demande
	 * @param string $userId ID de l'utilisateur
	 * @return bool true si la demande appartient à l'utilisateur, false sinon
	 */
	function requestBelongsToUser(string $requestId, string $userId): bool {
	    $filePath = REQU_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return false;
	    }
	    $firstLine = true;
	    while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	        if ($firstLine) {
	            $firstLine = false;
	            continue;
	        }
	        if (
	            trim($line[0]) === trim($requestId) &&
	            trim($line[1]) === trim($userId)
	        ) {
	            fclose($handle);
	            return true;
	        }
	    }
	    fclose($handle);
	    return false;
	}

	/**
	 * 🗑️ Supprime une demande d'enregistrement du fichier CSV
	 * 
	 * @param string $requestId ID de la demande à supprimer
	 * @return bool true si la suppression a réussi, false sinon
	 */
	function deleteRegistrationRequest(string $requestId): bool {
	    $filePath = REQU_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if ($lines === false || count($lines) < 2) {
	        return false;
	    }
	    $header = array_shift($lines);
	    $updatedLines = [$header];
	    $found = false;
	    foreach ($lines as $line) {
	        $fields = str_getcsv($line, ';', '"', '\\');
	        if (trim($fields[0]) === trim($requestId)) {
	            $found = true;
	            continue; // 🧹 Ignore la ligne à supprimer
	        }
	        $updatedLines[] = $line;
	    }
	    if (!$found) {
	        return false;
	    }
	    $result = file_put_contents($filePath, implode(PHP_EOL, $updatedLines) . PHP_EOL);
	    return $result !== false;
	}

	/**
	 * 🧹 Supprime toutes les demandes d’inscription liées à un utilisateur donné
	 * 
	 * - Retourne true uniquement si l’utilisateur n’a plus aucune demande après traitement
	 * - Retourne false en cas d’erreur technique ou si des demandes persistent
	 */
	function deleteAllRequestsForUser(string $userId): bool {
	    $filePath = REQU_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return true; // Rien à purger, mais pas une erreur
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) < 2) {
	        return true; // Fichier vide ou sans données
	    }
	    $header = array_shift($lines);
	    $updatedLines = [$header];
	    $deletedCount = 0;
	    foreach ($lines as $line) {
	        $fields = str_getcsv($line, ';', '"', '\\');
	        if (count($fields) < 3) {
	            continue;
	        }
	        if (trim($fields[1]) === trim($userId)) {
	            $deletedCount++;
	            continue; // Supprime cette ligne
	        }
	        $updatedLines[] = $line;
	    }
	    file_put_contents($filePath, implode(PHP_EOL, $updatedLines) . PHP_EOL);
	    if ($deletedCount > 0) {
	        $logUserId = $_SESSION['user']['id'] ?? 'system';
	        logAction('cleaningUpRegistrationRequests', "🧹 Suppression de {$deletedCount} demande(s) d'inscription pour l'utilisateur ID {$userId}", $logUserId);
	    }
	    // 🔍 Vérifie qu’il ne reste plus aucune demande
	    return countRegistrationRequests($userId, true) === 0;
	}

?>