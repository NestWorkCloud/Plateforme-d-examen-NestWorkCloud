<?php

	/**
	 * 👥 Compte le nombre total d’utilisateurs enregistrés
	 * 
	 * - Récupère tous les utilisateurs via `getAllUsers()`
	 * - Retourne le nombre d’éléments dans le tableau obtenu
	 * - Permet d’obtenir une vue rapide de la population active du système 📊
	 */
	function countUsers(): int {
	    $users = getAllUsers();
	    return count($users);
	}

	/**
	 * 🧑‍💻 Récupère tous les utilisateurs enregistrés dans le système
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Ouvre le fichier CSV et lit l’en-tête pour définir les clés
	 * - Parcourt chaque ligne et associe les valeurs aux clés via array_combine()
	 * - Retourne un tableau contenant tous les utilisateurs sous forme associative 📦
	 * - Permet d’accéder à la base complète des comptes utilisateurs du système 👥
	 */
	function getAllUsers(): array {
	    $filePath = USER_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return [];
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return [];
	    }
	    $users = [];
	    $headers = fgetcsv($handle, 0, ',', '"', '\\');
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        $users[] = array_combine($headers, $line);
	    }
	    fclose($handle);
	    return $users;
	}

	/**
	 * 🧑‍🔍 Récupère les informations d’un utilisateur via son identifiant
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Ouvre le fichier CSV et lit l’en-tête pour définir les clés
	 * - Parcourt chaque ligne à la recherche d’un ID correspondant à `$id`
	 * - Si trouvé → retourne les données sous forme associative via array_combine()
	 * - Sinon → retourne `null`
	 * - Permet d’accéder rapidement au profil d’un utilisateur ciblé 🎯
	 */
	function getUserById(int $id): ?array {
	    $filePath = USER_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return null;
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return null;
	    }
	    $headers = fgetcsv($handle, 0, ',', '"', '\\');
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        if ((int)$line[0] === $id) {
	            fclose($handle);
	            return array_combine($headers, $line);
	        }
	    }
	    fclose($handle);
	    return null;
	}

	/**
	 * 📧 Récupère les informations d’un utilisateur via son adresse email
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Ouvre le fichier CSV et lit l’en-tête pour repérer l’index de la colonne `email`
	 * - Parcourt chaque ligne et compare l’email (en minuscules, sans espaces) avec `$email`
	 * - Si correspondance trouvée → retourne les données sous forme associative via array_combine()
	 * - Sinon → retourne `null`
	 * - Permet d’identifier un utilisateur à partir de son adresse email, utile pour l’authentification ou la recherche 🔍
	 */
	function getUserByEmail(string $email): ?array {
	    $filePath = USER_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return null;
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return null;
	    }
	    $headers = fgetcsv($handle, 0, ',', '"', '\\');
	    $emailIndex = array_search('email', $headers);
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        $lineEmail = strtolower(trim($line[$emailIndex]));
	        if ($lineEmail === strtolower(trim($email))) {
	            fclose($handle);
	            return array_combine($headers, $line);
	        }
	    }
	    fclose($handle);
	    return null;
	}

	/**
	 * ✅ Vérifie si un utilisateur est actif dans le système
	 * 
	 * - Accepte un identifiant numérique (`id`) ou textuel (`email`)
	 * - Utilise `getUserById()` ou `getUserByEmail()` selon le format
	 * - Si l’utilisateur est trouvé :
	 *   - Analyse le champ `isActive` (insensible à la casse et aux espaces)
	 *   - Retourne `true` si actif, sinon `false`
	 * - Sinon → retourne `false`
	 * - Permet de filtrer les comptes actifs pour les opérations sensibles ou les accès 🔐
	 */
	function isUserActive($identifier): bool {
	    if (is_numeric($identifier)) {
	        $user = getUserById((int)$identifier);
	    } else {
	        $user = getUserByEmail(trim(strtolower($identifier)));
	    }
	    if ($user === null) {
	        return false;
	    }
	    return strtolower(trim($user['isActive'])) === 'true';
	}

	/**
	 * 📛 Vérifie si une adresse email est déjà utilisée par un autre utilisateur
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Ouvre le fichier CSV et lit l’en-tête pour repérer les index `email` et `id`
	 * - Parcourt chaque ligne :
	 *   - Compare l’email (normalisé en minuscules, sans espaces)
	 *   - Ignore l’utilisateur dont l’ID correspond à `$excludeUserId` (utile en cas de mise à jour)
	 * - Si une correspondance est trouvée → retourne `true`
	 * - Sinon → retourne `false`
	 * - Permet d’éviter les doublons lors de la création ou modification de comptes utilisateur 🚫📧
	 */
	function isEmailTaken(string $email, ?int $excludeUserId = null): bool {
	    $filePath = USER_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $email = strtolower(trim($email));
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return false;
	    }
	    $headers = fgetcsv($handle, 0, ',', '"', '\\');
	    $emailIndex = array_search('email', $headers);
	    $idIndex = array_search('id', $headers);
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        $lineEmail = strtolower(trim($line[$emailIndex]));
	        $lineId = (int)$line[$idIndex];
	        if ($lineEmail === $email && $lineId !== $excludeUserId) {
	            fclose($handle);
	            return true;
	        }
	    }
	    fclose($handle);
	    return false;
	}

	/**
	 * 🔐 Génère un mot de passe sécurisé et personnalisable
	 * 
	 * - Paramètres :
	 *   - `$Length` : longueur du mot de passe (par défaut : 12)
	 *   - `$useLowercase`, `$useUppercase`, `$useDigit`, `$useSpecial` : inclusion des types de caractères
	 *   - `$useAmbiguous` : ajoute les caractères ambigus (`o`, `O`, `l`, `I`, `0`, `1`) si activé
	 * - Construit un pool de caractères selon les options choisies
	 * - Si aucun type n’est sélectionné → retourne une chaîne vide ❌
	 * - Génère un mot de passe aléatoire en piochant dans le pool avec `random_int()` 🔄
	 * - Retourne le mot de passe final sous forme de chaîne
	 * - Utile pour les créations de comptes, réinitialisations ou tests de robustesse 🔒
	 */
	function generatePassword(int $Length = 12,bool $useLowercase = true, bool $useUppercase = true, bool $useDigit = true, bool $useSpecial = true, bool $useAmbiguous = false): string {
	    $lowercase = 'abcdefghjkmnpqrstuvwxyz';
	    $uppercase = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
	    $numbers   = '23456789';
	    $symbols   = '!@#$%^&*()-_=+[]{}<>?/';
	    if ($useAmbiguous) {
	        $lowercase .= 'ol';
	        $uppercase .= 'OI';
	        $numbers   .= '01';
	    }
	    $pool = '';
	    if ($useLowercase) $pool .= $lowercase;
	    if ($useUppercase) $pool .= $uppercase;
	    if ($useDigit)   $pool .= $numbers;
	    if ($useSpecial)   $pool .= $symbols;
	    if ($pool === ''){
	    	return '';
	    }
	    $password = '';
	    $maxIndex = strlen($pool) - 1;
	    for ($i = 0; $i < $Length; $i++) {
	        $password .= $pool[random_int(0, $maxIndex)];
	    }
	    return $password;
	}

	/**
	 * 📢 Génère une phrase descriptive des exigences du mot de passe
	 * 
	 * - Reprend les critères définis dans `$passwordRequired` :
	 *   - `Length`, `Lowercase`, `Uppercase`, `Digit`, `Special`, `Ambiguous`
	 * - Construit dynamiquement une phrase en français listant les contraintes activées
	 * - Ajoute des virgules entre les éléments, puis remplace la dernière par "et" pour une phrase fluide ✨
	 * - Retourne une chaîne lisible à afficher à l’utilisateur pour l’informer des règles de sécurité 🔐
	 */
	function passwordNotice(array $passwordRequired){
		$password = 'Le mot de passe doit contenir au moins '.secure($passwordRequired['Length']).' caractères';
		if (secure($passwordRequired['Lowercase']) == true){
			$password .= ', une minuscule';
		}
		if (secure($passwordRequired['Uppercase']) == true){
			$password .= ', une majuscule';
		}
		if (secure($passwordRequired['Digit']) == true){
			$password .= ', un chiffre';
		}
		if (secure($passwordRequired['Special']) == true){
			$password .= ', un caractère spécial';
		}
		if (secure($passwordRequired['Ambiguous']) == true){
			$password .= ', un caractère ambigu';
		}
		$passwordParts = explode(",", $password);
		if (count($passwordParts) > 2) {
	        $lastPart = array_pop($passwordParts);
	        $password = implode(',', $passwordParts) . ' et' . $lastPart;
	    } else {
	        $password = implode(',', $passwordParts);
	    }
	    return $password;
	}

	/**
	 * 🧠 Vérifie si un mot de passe respecte les critères de complexité définis
	 * 
	 * - Paramètres :
	 *   - `$minLength` : longueur minimale requise
	 *   - `$requireUppercase`, `$requireLowercase`, `$requireDigit`, `$requireSpecial` : types de caractères obligatoires
	 *   - `$rejectAmbiguous` : exclut les caractères ambigus (`0`, `O`, `o`, `I`, `l`, `1`) si activé
	 * - Utilise des expressions régulières pour valider chaque critère
	 * - Retourne `true` si tous les critères sont respectés, sinon `false` ❌
	 * - Permet de renforcer la sécurité des mots de passe dans le système 🔐
	 */
	function isPasswordComplex($password, $minLength = 8, $requireUppercase = true, $requireLowercase = true, $requireDigit = true, $requireSpecial = true, $rejectAmbiguous = false) {
	    if (strlen($password) < $minLength) return false;
	    if ($requireUppercase && !preg_match('/[A-Z]/', $password)) return false;
	    if ($requireLowercase && !preg_match('/[a-z]/', $password)) return false;
	    if ($requireDigit && !preg_match('/[0-9]/', $password)) return false;
	    if ($requireSpecial && !preg_match('/[\W_]/', $password)) return false;
	    if ($rejectAmbiguous && preg_match('/[0OoIl1]/', $password)) return false;
	    return true;
	}

	/**
	 * 🔒 Génère un hash sécurisé pour un mot de passe utilisateur
	 * 
	 * - Utilise l’algorithme `PASSWORD_ARGON2ID` (robuste et moderne)
	 * - Retourne une chaîne de hash prête à être stockée en base ou en fichier
	 * - Permet de protéger les mots de passe contre les attaques par force brute ou rainbow tables 🛡️
	 */
	function hashPassword(string $password): string {
	    return password_hash($password, PASSWORD_ARGON2ID);
	}

	/**
	 * 👤 Crée un nouvel utilisateur dans le système
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Parcourt les lignes pour :
	 *   - Détecter un email déjà utilisé (évite les doublons) ❌
	 *   - Calculer le prochain ID disponible (auto-incrément)
	 * - Hash le mot de passe via `hashPassword()` 🔐
	 * - Prépare une nouvelle ligne utilisateur avec :
	 *   - `id`, `firstName`, `lastName`, `email`, `hashedPassword`, `role`, `isActive`, `createdAt`, `updatedAt`
	 * - Ajoute la ligne au fichier CSV
	 * - Journalise l’action via `logAction()` :
	 *   - Action : "createUser"
	 *   - Détails : création du compte
	 *   - Utilisateur : ID en session ou "system"
	 * - Retourne `true` si la création est réussie, sinon `false`
	 */
	function createUser(string $firstName, string $lastName, string $email, string $password, string $role, bool $isActive): bool {
	    $filePath = USER_FILE_PATH;
	    $now = date('Y-m-d H:i:s');
	    $id = 1;
	    if (file_exists($filePath)) {
	        $handle = fopen($filePath, 'r');
	        $firstLine = true;
	        while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	            if ($firstLine) {
	                $firstLine = false;
	                continue;
	            }
	            if (strtolower(trim($line[3])) === strtolower(trim($email))) {
	                fclose($handle);
	                return false; /** Email déjà utilisé */
	            }
	            $id = max($id, (int)$line[0] + 1);
	        }
	        fclose($handle);
	    }
	    $hashedPassword = hashPassword($password);
	    $newUser = [
	        $id,
	        $firstName,
	        $lastName,
	        $email,
	        $hashedPassword,
	        $role,
	        $isActive ? 'true' : 'false',
	        $now,
	        $now
	    ];
	    $handle = fopen($filePath, 'a');
	    if ($handle === false) {
	        return false;
	    }
	    fputcsv($handle, $newUser, ',', '"', '\\');
	    fclose($handle);
	    $logUserId = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : 'system';
	    logAction('createUser', "Création de l'utilisateur ID {$id}", $logUserId);
	    return true;
	}

	/**
	 * ✏️ Met à jour les informations d’un utilisateur existant
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Récupère les infos du demandeur via `getUserById()` pour déterminer ses droits
	 *   - Si administrateur → peut modifier tous les champs
	 *   - Sinon → limité à `firstName`, `lastName`, `email`, `password`
	 * - Charge toutes les lignes du fichier CSV
	 * - Vérifie que l’email proposé n’est pas déjà pris (hors utilisateur cible)
	 * - Parcourt les lignes pour trouver l’utilisateur à modifier
	 *   - Met à jour les champs autorisés
	 *   - Hash le mot de passe si présent
	 *   - Met à jour le champ `updatedAt`
	 * - Réécrit le fichier avec les données modifiées
	 * - Journalise l’action via `logAction()` :
	 *   - Action : "updateUser"
	 *   - Détails : modification du compte
	 *   - Utilisateur : ID du demandeur
	 * - Retourne `true` si la mise à jour a eu lieu, sinon `false`
	 */
	function updateUser(int $targetUserId, array $newData, int $requesterId): bool {
	    $filePath = USER_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $requester = getUserById($requesterId);
	    if ($requester === null) {
	        return false;
	    }
	    $role = $requester['role'];
	    $isAdmin = ($role === 'Administrator');
	    $allowedFields = $isAdmin
	        ? null
	        : ['firstName', 'lastName', 'email', 'password'];
	    $rows = [];
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return false;
	    }
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        $rows[] = $line;
	    }
	    fclose($handle);
	    $headers = $rows[0];
	    $updated = false;
	    if (isset($newData['email'])) {
	        $newEmail = strtolower(trim($newData['email']));
	        if (isEmailTaken($newEmail, $targetUserId)) {
	            return false;
	        }
	    }
	    for ($i = 1; $i < count($rows); $i++) {
	        if ((int)$rows[$i][0] === $targetUserId) {
	            foreach ($newData as $key => $value) {
	                $index = array_search($key, $headers);
	                if ($index === false) {
	                    continue;
	                }
	                if ($allowedFields !== null && !in_array($key, $allowedFields)) {
	                    continue;
	                }
	                if ($key === 'password') {
	                    $value = hashPassword($value);
	                }
	                $rows[$i][$index] = $value;
	            }
	            $updatedAtIndex = array_search('updatedAt', $headers);
	            if ($updatedAtIndex !== false) {
	                $rows[$i][$updatedAtIndex] = date('Y-m-d H:i:s');
	            }
	            $updated = true;
	            break;
	        }
	    }
	    if (!$updated) {
	        return false;
	    }
	    $handle = fopen($filePath, 'w');
	    if ($handle === false) {
	        return false;
	    }
	    foreach ($rows as $row) {
	        fputcsv($handle, $row, ',', '"', '\\');
	    }
	    fclose($handle);
    	logAction('updateUser', "Modification de l'utilisateur ID {$targetUserId}", $requesterId);
	    return true;
	}

	/**
	 * 🔑 Met à jour le mot de passe d’un utilisateur après vérification
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Ouvre le fichier CSV et lit l’en-tête
	 * - Parcourt chaque ligne pour trouver l’utilisateur correspondant à `$userId`
	 *   - Vérifie que le mot de passe actuel est correct via `password_verify()`
	 *   - Si valide → remplace par le nouveau mot de passe hashé via `hashPassword()`
	 * - Réécrit le fichier avec les données mises à jour
	 * - Journalise l’action via `logAction()` :
	 *   - Action : "password_update"
	 *   - Détails : mise à jour du mot de passe
	 *   - Utilisateur : ID concerné
	 * - Retourne `true` si la mise à jour a réussi, sinon `false`
	 * - Sécurise la modification du mot de passe avec vérification préalable 🔐
	 */
	function updateUserPassword(string $userId, string $currentPassword, string $newPassword): bool {
	    $filePath = USER_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $rows = [];
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return false;
	    }
	    $headers = fgetcsv($handle, 0, ',', '"', '\\');
	    $passwordVerified = false;
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        $user = array_combine($headers, $line);
	        if ($user['id'] === $userId) {
	            if (!password_verify($currentPassword, $user['password'])) {
	                fclose($handle);
	                return false;
	            }
	            $user['password'] = hashPassword($newPassword);
	            $passwordVerified = true;
	        }
	        $rows[] = $user;
	    }
	    fclose($handle);
	    if (!$passwordVerified) {
	        return false;
	    }
	    $handle = fopen($filePath, 'w');
	    if ($handle === false) {
	        return false;
	    }
	    fputcsv($handle, $headers, ',', '"', '\\');
	    foreach ($rows as $row) {
	        fputcsv($handle, $row, ',', '"', '\\');
	    }
	    fclose($handle);
	    logAction('password_update', "Mot de passe mis à jour pour l'utilisateur ID $userId", $userId);
	    return true;
	}

	/**
	 * 🗑️ Supprime un utilisateur du système (action réservée aux administrateurs)
	 * 
	 * - Vérifie que le demandeur existe et possède le rôle `Administrator` 🔐
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Charge toutes les lignes du fichier CSV
	 * - Parcourt les lignes pour exclure celle correspondant à `$targetUserId`
	 * - Si l’utilisateur est trouvé → le retire et réécrit le fichier sans lui
	 * - Journalise l’action via `logAction()` :
	 *   - Action : "deleteUser"
	 *   - Détails : suppression du compte
	 *   - Utilisateur : ID du demandeur
	 * - Retourne `true` si la suppression a eu lieu, sinon `false`
	 * - Permet de gérer les comptes avec autorité et traçabilité 🧑‍⚖️📁
	 */
	function deleteUser(int $targetUserId, int $requesterId): bool {
	    $filePath = USER_FILE_PATH;
	    $requester = getUserById($requesterId);
	    if ($requester === null || $requester['role'] !== 'Administrator') {
	        return false;
	    }
	    if (!file_exists($filePath)) {
	        return false;
	    }
	    $rows = [];
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return false;
	    }
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        $rows[] = $line;
	    }
	    fclose($handle);
	    $headers = $rows[0];
	    $newRows = [$headers];
	    $deleted = false;
	    for ($i = 1; $i < count($rows); $i++) {
	        if ((int)$rows[$i][0] === $targetUserId) {
	            $deleted = true;
	            continue;
	        }
	        $newRows[] = $rows[$i];
	    }
	    if (!$deleted) {
	        return false;
	    }
	    $handle = fopen($filePath, 'w');
	    if ($handle === false) {
	        return false;
	    }
	    foreach ($newRows as $row) {
	        fputcsv($handle, $row, ',', '"', '\\');
	    }
	    fclose($handle);
    	logAction('deleteUser', "Suppression de l'utilisateur ID {$targetUserId}", $requesterId);
    	// Nettoyage
    	deleteAllRegistrationsForUser($targetUserId);
    	deleteAllRequestsForUser($targetUserId);
	    return true;
	}

	/**
	 * 🔐 Vérifie les identifiants de connexion d’un utilisateur
	 * 
	 * - Vérifie l’existence du fichier USER_FILE_PATH
	 * - Ouvre le fichier CSV et lit l’en-tête
	 * - Parcourt chaque ligne à la recherche d’un utilisateur :
	 *   - Email correspondant (normalisé)
	 *   - Compte actif (`isActive = true`)
	 * - Si trouvé :
	 *   - Vérifie le mot de passe via `password_verify()`
	 *   - Si valide → journalise la connexion via `logAction()` et retourne les données utilisateur
	 *   - Sinon → retourne `null`
	 * - Si aucun utilisateur ne correspond → retourne `null`
	 * - Permet de sécuriser l’accès au système avec vérification complète des identifiants 🔐🧑‍💻
	 */
	function verifyUserLogin(string $email, string $password): ?array {
	    $filePath = USER_FILE_PATH;
	    if (!file_exists($filePath)) {
	        return null;
	    }
	    $handle = fopen($filePath, 'r');
	    if ($handle === false) {
	        return null;
	    }
	    $headers = fgetcsv($handle, 0, ',', '"', '\\');
	    while (($line = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
	        $user = array_combine($headers, $line);
	        if (
	            strtolower(trim($user['email'])) === strtolower(trim($email)) &&
	            strtolower(trim($user['isActive'])) === 'true'
	        ) {
	            $storedHash = trim($user['password']);
	            if (password_verify($password, $storedHash)) {
	                fclose($handle);
	                logAction('login', "Connexion réussie pour l'utilisateur ID {$user['id']}", $user['id']);
	                return $user;
	            } else {
	                fclose($handle);
	                return null;
	            }
	        }
	    }
	    fclose($handle);
	    return null;
	}

	/**
	 * 🚪 Déconnecte proprement l’utilisateur du système
	 * 
	 * - Vérifie si la session est active, sinon la démarre
	 * - Récupère l’ID utilisateur (ou "anonymous" si non défini)
	 * - Journalise l’action via `logAction()` :
	 *   - Action : "logout"
	 *   - Détails : déconnexion
	 *   - Utilisateur : ID ou "anonymous"
	 * - Vide la session et la détruit complètement
	 * - Redirige vers la page de connexion
	 * - Permet de sécuriser la sortie du système avec traçabilité et nettoyage complet 🔒🚪
	 */
	function logoutUser(): void {
	    if (session_status() !== PHP_SESSION_ACTIVE) {
	        session_start();
	    }
	    $userId = $_SESSION['user']['id'] ?? 'anonymous';
	    logAction('logout', 'Déconnexion de l’utilisateur', $userId);
	    $_SESSION = [];
	    session_destroy();
	    header('Location:?section=login');
	    exit;
	}

?>