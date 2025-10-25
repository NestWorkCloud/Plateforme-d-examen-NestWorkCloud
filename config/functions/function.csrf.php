<?php

    /**
     * 🔐 CSRF Protection — Sécurisation des formulaires
     * 
     * Ce module protège les formulaires contre les attaques de type Cross-Site Request Forgery.
     * Il génère un token unique, le vérifie à la soumission, et le détruit après usage.
     * Un token consommé est un token à oublier immédiatement 💥
     */

    /**
     * 🚪 Démarre la session si elle n’est pas déjà active
     * - Nécessaire pour stocker les tokens CSRF
     */
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    /** ⏳ Durée de vie du token en secondes */
    if (!defined('CSRF_TOKEN_LIFETIME')){
        define('CSRF_TOKEN_LIFETIME', 600);
    }

    /**
     * 🧬 Génère un token CSRF unique et sécurisé pour un formulaire spécifique
     * - Stocke le token brut, son hash, et l'heure de création dans $_SESSION['csrf_tokens'][$formId]
     * - Retourne le token brut à insérer dans le formulaire identifié par $formId
     */
    function generateCsrfToken(string $formId) {
    $rawToken = bin2hex(random_bytes(32));
        $_SESSION['csrf_tokens'][$formId] = [
            'raw' => $rawToken,
            'hash' => password_hash($rawToken, PASSWORD_ARGON2ID),
            'time' => time()
        ];
        return $rawToken;
    }


    /**
     * 🔁 Récupère le token CSRF actuel pour un formulaire spécifique
     * - Si aucun token ou expiré → en génère un nouveau
     * - Sinon, retourne le token brut stocké pour $formId
     */
    function getCsrfToken(string $formId) {
        if (!isset($_SESSION['csrf_tokens'][$formId]['raw'], $_SESSION['csrf_tokens'][$formId]['time']) ||
            (time() - $_SESSION['csrf_tokens'][$formId]['time']) > CSRF_TOKEN_LIFETIME) {
            return generateCsrfToken($formId);
        }
        return $_SESSION['csrf_tokens'][$formId]['raw'];
    }


    /**
     * ✅ Vérifie la validité du token CSRF pour un formulaire spécifique
     * - Retourne 'valid', 'expired' ou 'invalid'
     */
    function validateCsrfToken(string $formId, string $token) {
        if (!isset($_SESSION['csrf_tokens'][$formId]['hash'], $_SESSION['csrf_tokens'][$formId]['time'])) {
            return 'invalid';
        }
        $expired = (time() - $_SESSION['csrf_tokens'][$formId]['time']) > CSRF_TOKEN_LIFETIME;
        if ($expired) {
            return 'expired';
        }
        return password_verify($token, $_SESSION['csrf_tokens'][$formId]['hash']) ? 'valid' : 'invalid';
    }


    /**
     * 💥 Supprime le token CSRF d’un formulaire spécifique après utilisation
     * - Empêche toute réutilisation (replay)
     */
    function destroyCsrfToken(string $formId) {
        unset($_SESSION['csrf_tokens'][$formId]);
    }

    /**
     * 🛡️ Vérifie le token CSRF d’un formulaire spécifique et interrompt le traitement en cas d’échec
     * - Gère les cas de token expiré ⏳ ou falsifié 🚫
     * - Détruit le token après vérification
     * - Affiche un message clair et stoppe le script si le token est invalide
     */
    function checkCsrfOrDie(string $formId, string $token) {
        $status = validateCsrfToken($formId, $token);
        if ($status === 'expired') {
            destroyCsrfToken($formId);
            die("⏳ Le token CSRF pour « $formId » a expiré. Veuillez recharger la page et réessayer.");
        }
        if ($status === 'invalid') {
            destroyCsrfToken($formId);
            die("🚫 Le token CSRF pour « $formId » est invalide ou falsifié. Requête bloquée.");
        }
        // ✅ Token valide → on continue
    }

    /**
     * 📛 Enregistre une tentative CSRF échouée dans le fichier de logs
     * - Utilise logAction() avec l’action "csrf_failure"
     * - Inclut l’adresse IP et éventuellement l’ID utilisateur
     */
    function logCsrfFailure(string $ipAddress, $userId = 'system'): bool {
        $details = "Tentative CSRF échouée depuis l’IP : $ipAddress";
        return logAction('csrf_failure', $details, $userId);
    }

?>
