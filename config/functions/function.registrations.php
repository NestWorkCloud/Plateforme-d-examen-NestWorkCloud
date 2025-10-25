<?php 

	/**
	 * 🧮 Compte le nombre total d’inscriptions enregistrées
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Ignore l’en-tête et les lignes vides
	 * - Retourne le nombre d’inscriptions réelles (lignes - 1)
	 * - Permet de suivre l’activité des utilisateurs sur les examens 📊
	 */
	function countAllRegistrations(): int {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return 0;
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return 0;
	    }
	    return count($lines) - 1;
	}

	/**
	 * 🔢 Compte le nombre d’inscriptions valides liées à un utilisateur donné
	 *
	 * Fonction utilisée pour déterminer combien d’examens sont associés à un identifiant utilisateur,
	 * en vérifiant également que chaque examen référencé existe bien dans le fichier des examens.
	 *
	 * 🔍 Étapes de traitement :
	 * - Vérifie l’existence du fichier `REGI_FILE_PATH`
	 * - Ignore l’en-tête et les lignes vides
	 * - Parcourt chaque ligne du fichier d’inscription
	 * - Filtre les lignes dont l’ID utilisateur (colonne 2) correspond à `$userId`
	 * - Pour chaque correspondance :
	 *   - Vérifie que l’examen référencé (`exam_id`) existe via `examExists($exam_id)`
	 *   - Incrémente le compteur uniquement si l’examen est valide
	 *
	 * 🎯 Retour :
	 * - Un entier représentant le nombre d’inscriptions valides pour cet utilisateur
	 */
	function countUserRegistrations(string $userId): int {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return 0;
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return 0;
	    }
	    $count = 0;
	    foreach (array_slice($lines, 1) as $line) {
	        $parts = str_getcsv($line, ';', '"', '\\');
	        if (count($parts) < 5) {
	            logAction('⚠️ parseError', "Ligne corrompue ignorée dans REGI_FILE_PATH", 'system');
	            continue;
	        }
	        if (trim($parts[1]) === trim($userId)) {
	            $examId = secure($parts[2]);
	            // ✅ Vérification d'existence de l'examen
	            if (!examExists($examId)) {
	                logAction('⚠️ examMissing', "Examen introuvable pour l'ID : $examId", 'system');
	                continue;
	            }
	            $count++;
	        }
	    }
	    return $count;
	}

	/**
	 * 🔍 Récupère une inscription spécifique via son identifiant
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Parcourt chaque ligne du fichier CSV (en ignorant l’en-tête)
	 * - Compare l’ID de chaque ligne avec `$id` fourni
	 * - Si correspondance trouvée → retourne les données de l’inscription :
	 *   - `id`, `user_id`, `exam_id`, `date`, `canSeeCorrection`
	 * - Sinon → retourne `null`
	 * - Permet d’accéder rapidement aux détails d’une inscription ciblée 🎯
	 */
	function getRegistrationById(string $id): ?array {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return null;
	    }
	    $handle = fopen($filePath, 'r');
	    $firstLine = true;
	    while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	        if ($firstLine) {
	            $firstLine = false;
	            continue;
	        }
	        if (trim($line[0]) === trim($id)) {
	            fclose($handle);
	            return [
	                'id' => $line[0],
	                'user_id' => $line[1],
	                'exam_id' => $line[2],
	                'date' => $line[3],
	                'canSeeCorrection' => $line[4]
	            ];
	        }
	    }
	    fclose($handle);
	    return null;
	}

	/**
	 * 📋 Récupère toutes les inscriptions enregistrées (avec option de limite)
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Ignore l’en-tête et les lignes vides
	 * - Inverse l’ordre des lignes pour afficher les plus récentes en premier 🔄
	 * - Si `$limit` est défini → ne garde que les `$limit` premières lignes
	 * - Associe chaque ligne aux clés de l’en-tête (`id`, `user_id`, `exam_id`, `date`, `canSeeCorrection`)
	 * - Ignore les lignes corrompues et journalise les erreurs ⚠️
	 * - Retourne un tableau complet des inscriptions prêtes à l’affichage 📦
	 */
	function getAllRegistrations(?int $limit = null): array {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return [];
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return [];
	    }
	    $header = str_getcsv($lines[0], ';', '"', '\\');
	    $dataLines = array_slice($lines, 1); // Ignore l’en-tête
	    $dataLines = array_reverse($dataLines);
	    if ($limit !== null) {
	        $dataLines = array_slice($dataLines, 0, $limit);
	    }
	    $registrations = [];
	    foreach ($dataLines as $line) {
	        $values = str_getcsv($line, ';', '"', '\\');
	        if (count($values) === count($header)) {
	            $registrations[] = array_combine($header, $values);
	        } else {
	            logAction('⚠️ parseError', "Ligne ignorée dans REGI_FILE_PATH : nombre de champs incorrect", 'system');
	        }
	    }
	    return $registrations;
	}

	/**
	 * 🎓 Récupère tous les examens associés à un utilisateur donné
	 *
	 * Fonction utilisée pour afficher ou traiter les examens liés à un identifiant utilisateur.
	 *
	 * 🔍 Étapes de traitement :
	 * - Vérifie l’existence du fichier `REGI_FILE_PATH`
	 * - Ignore l’en-tête et les lignes vides
	 * - Parcourt chaque ligne du fichier d’inscription
	 * - Filtre les lignes dont l’ID utilisateur correspond à `$userId`
	 * - Pour chaque correspondance :
	 *   - Vérifie que l’examen référencé existe via `examExists($exam_id)`
	 *   - Extrait les champs suivants :
	 *     - `exam_id` : identifiant unique de l’examen
	 *     - `date` : date d’inscription
	 *     - `canSeeCorrection` : converti en booléen (`true` ou `false`)
	 * - Enregistre les lignes valides dans un tableau associatif
	 *
	 * 📋 Retour :
	 * - Un tableau des examens valides liés à l’utilisateur
	 * - Chaque entrée est prête pour affichage ou traitement ultérieur
	 */
	function getUserExams(string $userId): array {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return [];
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return [];
	    }
	    $userExams = [];
	    foreach (array_slice($lines, 1) as $line) {
	        $parts = str_getcsv($line, ';', '"', '\\');
	        if (count($parts) < 5) {
	            logAction('⚠️ parseError', "Ligne corrompue ignorée dans REGI_FILE_PATH", 'system');
	            continue;
	        }
	        if (trim($parts[1]) === trim($userId)) {
	            $examId = secure($parts[2]);
	            // ✅ Vérification d'existence
	            if (!examExists($examId)) {
	                logAction('⚠️ examMissing', "Examen introuvable pour l'ID : $examId", 'system');
	                continue;
	            }
	            $userExams[] = [
	                'exam_id' => $examId,
	                'date' => secure($parts[3]),
	                'canSeeCorrection' => strtolower(trim($parts[4])) === 'true'
	            ];
	        }
	    }
	    return $userExams;
	}

	/**
	 * 🧾 Inscrit un utilisateur à un examen donné (si pas déjà inscrit)
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Parcourt les lignes pour :
	 *   - Détecter une inscription déjà existante (même user + même exam) ❌
	 *   - Calculer le prochain ID disponible (auto-incrément)
	 * - Si l’inscription est nouvelle :
	 *   - Crée une ligne avec : `id`, `userId`, `examId`, `date`, `canSeeCorrection`
	 *   - Ajoute la ligne au fichier CSV avec séparateur `;`
	 *   - Journalise l’action via logAction() :
	 *     - Action : "register"
	 *     - Détails : lien entre utilisateur et examen
	 *     - Utilisateur : ID en session ou "system"
	 * - Retourne `true` si l’inscription est réussie, sinon `false`
	 */
	function addExamToUser(string $userId, string $examId, bool $canSeeCorrection = false): bool {
	    $filePath = REGI_FILE_PATH;
	    $now = date('Y-m-d H:i:s');
	    $id = 1;
	    if (file_exists($filePath)) {
	        $handle = fopen($filePath, 'r');
	        $firstLine = true;
	        while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
	            if ($firstLine) {
	                $firstLine = false;
	                continue;
	            }
	            if (trim($line[1]) === trim($userId) && trim($line[2]) === trim($examId)) {
	                fclose($handle);
	                return false; /** Inscription déjà présente */
	            }
	            $id = max($id, (int)$line[0] + 1);
	        }
	        fclose($handle);
	    }
	    $newRegistration = [
	        $id,
	        $userId,
	        $examId,
	        $now,
	        $canSeeCorrection ? 'true' : 'false'
	    ];
	    $handle = fopen($filePath, 'a');
	    if ($handle === false) {
	        return false;
	    }
	    fputcsv($handle, $newRegistration, ';', '"', '\\');
	    fclose($handle);
	    $logUserId = $_SESSION['user']['id'] ?? 'system';
	    logAction('register', "Inscription de l'utilisateur ID {$userId} à l'examen ID {$examId}", $logUserId);
	    return true;
	}

	/**
	 * ✏️ Met à jour les droits de correction d’une inscription utilisateur à un examen
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Ignore l’en-tête et les lignes vides
	 * - Parcourt chaque ligne pour trouver la correspondance `userId` + `examId`
	 * - Si trouvée :
	 *   - Met à jour la valeur `canSeeCorrection` (true/false)
	 *   - Réécrit le fichier avec les nouvelles données
	 *   - Journalise l’action via logAction() :
	 *     - Action : "register"
	 *     - Détails : mise à jour de l’inscription
	 *     - Utilisateur : ID en session ou "system"
	 * - Retourne `true` si la mise à jour a eu lieu, sinon `false` 🔄
	 */
	function updateRegistration(string $userId, string $examId, bool $canSeeCorrection): bool {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return false;
	    }
	    $header = $lines[0];
	    $newLines = [$header];
	    $updated = false;
	    foreach (array_slice($lines, 1) as $line) {
	        $parts = str_getcsv($line, ';', '"', '\\');
	        if (count($parts) < 5) {
	            logAction('⚠️ parseError', "Ligne corrompue ignorée dans REGI_FILE_PATH", 'system');
	            continue;
	        }
	        if (trim($parts[1]) === trim($userId) && trim($parts[2]) === trim($examId)) {
	            $parts[4] = $canSeeCorrection ? 'true' : 'false';
	            $updated = true;
	        }
	        $newLines[] = implode(';', $parts);
	    }
	    if ($updated) {
	        file_put_contents($filePath, implode("\n", $newLines) . "\n");
	        $logUserId = $_SESSION['user']['id'] ?? 'system';
	        logAction('register', "Mise à jour de l’inscription de l'utilisateur ID {$userId} à l'examen ID {$examId} (canSeeCorrection = " . ($canSeeCorrection ? 'true' : 'false') . ")", $logUserId);
	    }
	    return $updated;
	}

	/**
	 * ❌ Supprime l’inscription d’un utilisateur à un examen donné
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Ignore l’en-tête et les lignes vides
	 * - Parcourt chaque ligne pour détecter la correspondance `userId` + `examId`
	 * - Si trouvée :
	 *   - Exclut la ligne du nouveau tableau
	 *   - Réécrit le fichier avec les lignes restantes
	 *   - Journalise l’action via logAction() :
	 *     - Action : "register"
	 *     - Détails : suppression de l’inscription
	 *     - Utilisateur : ID en session ou "system"
	 * - Retourne `true` si une inscription a été supprimée, sinon `false`
	 */
	function removeExamFromUser(string $userId, string $examId): bool {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return false;
	    }
	    $header = $lines[0];
	    $newLines = [$header];
	    $found = false;
	    foreach (array_slice($lines, 1) as $line) {
	        $parts = str_getcsv($line, ';', '"', '\\');
	        if (count($parts) < 5) {
	            logAction('⚠️ parseError', "Ligne corrompue ignorée dans REGI_FILE_PATH", 'system');
	            continue;
	        }
	        if (trim($parts[1]) === trim($userId) && trim($parts[2]) === trim($examId)) {
	            $found = true;
	            continue; // On ignore cette ligne pour la supprimer
	        }
	        $newLines[] = implode(';', $parts);
	    }
	    if ($found) {
	        file_put_contents($filePath, implode("\n", $newLines) . "\n");
	        $logUserId = $_SESSION['user']['id'] ?? 'system';
	        logAction('register', "Suppression de l’inscription de l'utilisateur ID {$userId} à l'examen ID {$examId}", $logUserId);
	    }
	    return $found;
	}

	/**
	 * 🔎 Vérifie si un utilisateur est inscrit à un examen donné
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Ignore l’en-tête et les lignes vides
	 * - Parcourt chaque ligne pour trouver une correspondance `userId` + `examId`
	 * - Si trouvée :
	 *   - Retourne `registered = true`
	 *   - Analyse le champ `canSeeCorrection` et le convertit en booléen
	 * - Sinon → retourne `registered = false` et `canSeeCorrection = false`
	 * - Permet de savoir si un utilisateur est lié à un examen et s’il peut voir la correction 🎯
	 */
	function isUserRegistered(string $userId, string $examId): array {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return ['registered' => false, 'canSeeCorrection' => false];
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return ['registered' => false, 'canSeeCorrection' => false];
	    }
	    foreach (array_slice($lines, 1) as $line) {
	        $parts = str_getcsv($line, ';', '"', '\\');
	        if (count($parts) < 5) {
	            logAction('⚠️ parseError', "Ligne corrompue ignorée dans REGI_FILE_PATH", 'system');
	            continue;
	        }
	        if (trim($parts[1]) === trim($userId) && trim($parts[2]) === trim($examId)) {
	            $canSee = strtolower(trim($parts[4])) === 'true';
	            return [
	                'registered' => true,
	                'canSeeCorrection' => $canSee
	            ];
	        }
	    }
	    return ['registered' => false, 'canSeeCorrection' => false];
	}

	/**
	 * 🧼 Supprime les inscriptions liées à des examens inexistants
	 * 
	 * - Vérifie l’existence du fichier REGI_FILE_PATH
	 * - Ignore l’en-tête et les lignes vides
	 * - Parcourt chaque ligne et conserve uniquement celles dont l’examen existe via examExists()
	 * - Réécrit le fichier avec les lignes valides uniquement
	 * - Journalise l’action via logAction() :
	 *   - Action : "cleanRegistrations"
	 *   - Détails : purge des inscriptions invalides
	 *   - Utilisateur : ID en session ou "system"
	 * - Permet de maintenir la base des inscriptions propre et cohérente 🧹📋
	 */
	function cleanInvalidRegistrations(): void {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return;
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return;
	    }
	    $header = $lines[0];
	    $validLines = [$header];
	    foreach (array_slice($lines, 1) as $line) {
	        $parts = str_getcsv($line, ';', '"', '\\');
	        if (count($parts) < 3) {
	            logAction('⚠️ parseError', "Ligne corrompue ignorée dans REGI_FILE_PATH", 'system');
	            continue;
	        }
	        $examId = trim($parts[2]);
	        if (examExists($examId)) {
	            $validLines[] = implode(';', $parts);
	        }
	    }
	    file_put_contents($filePath, implode("\n", $validLines) . "\n");
	    $logUserId = $_SESSION['user']['id'] ?? 'system';
	    logAction('cleanRegistrations', 'Nettoyage des inscriptions invalides', $logUserId);
	}

	/**
	 * 🧹 Supprime toutes les inscriptions liées à un utilisateur donné
	 * 
	 * - Retourne true uniquement si l’utilisateur n’a plus aucune inscription après traitement
	 * - Retourne false en cas d’erreur technique ou si des inscriptions persistent
	 */
	function deleteAllRegistrationsForUser(string $userId): bool {
	    $filePath = REGI_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return true; // Rien à purger, mais pas une erreur
	    }
	    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	    if (count($lines) <= 1) {
	        return true; // Fichier vide ou sans données
	    }
	    $header = $lines[0];
	    $newLines = [$header];
	    $deletedCount = 0;
	    foreach (array_slice($lines, 1) as $line) {
	        $parts = str_getcsv($line, ';', '"', '\\');
	        if (count($parts) < 5) {
	            logAction('⚠️ parseError', "Ligne corrompue ignorée dans REGI_FILE_PATH", 'system');
	            continue;
	        }
	        if (trim($parts[1]) === trim($userId)) {
	            $deletedCount++;
	            continue; // Supprime cette ligne
	        }
	        $newLines[] = implode(';', $parts);
	    }
	    file_put_contents($filePath, implode("\n", $newLines) . "\n");
	    if ($deletedCount > 0) {
	        $logUserId = $_SESSION['user']['id'] ?? 'system';
	        logAction('cleaningTheInscriptions', "🧹 Suppression de {$deletedCount} inscription(s) pour l'utilisateur ID {$userId}", $logUserId);
	    }
	    // 🔍 Vérifie qu’il ne reste plus aucune inscription
	    return countUserRegistrations($userId) === 0;
	}

?>