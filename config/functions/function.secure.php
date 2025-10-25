<?php

    /**
     * 🛡️ Fonction universelle de sécurisation parano-friendly
     * 
     * Gère tous les cas de nettoyage, encodage, validation et typage.
     * Auto-détecte le contexte :
     * - Si on est en mode affichage (HTML) → encode
     * - Si on est en traitement serveur → nettoie
     * 
     * Modes disponibles :
     * - 'auto'    → détection automatique (par défaut)
     * - 'input'   → nettoyage XSS + trim
     * - 'output'  → encodage HTML
     * - 'email'   → validation email
     * - 'int'     → conversion en entier
     * - 'float'   → conversion en float
     * - 'bool'    → conversion en booléen
     * - 'raw'     → brut sans traitement
     */
    function secure($value, $mode = 'auto') {
        // 🧩 Traitement récursif si tableau
        if (is_array($value)) {
            return array_map(fn($v) => secure($v, $mode), $value);
        }

        // 🧙‍♂️ Auto-détection du contexte
        if ($mode === 'auto') {
            $mode = (php_sapi_name() === 'cli' || defined('STDIN')) ? 'raw' : 'output';
        }

        switch ($mode) {
            case 'input':
                return trim(strip_tags($value));
            case 'output':
            return html_entity_decode(
                htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );
            case 'email':
                return filter_var($value, FILTER_VALIDATE_EMAIL) ?: null;
            case 'int':
                return filter_var($value, FILTER_VALIDATE_INT) ?: 0;
            case 'float':
                return filter_var($value, FILTER_VALIDATE_FLOAT) ?: 0.0;
            case 'bool':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;
            case 'raw':
                return $value;
            default:
                return $value;
        }
    }

    /**
     * 🛡️ Vérifie, crée ou supprime les fichiers .htaccess selon une configuration explicite
     * 
     * - Chaque entrée du tableau contient :
     *   - label : identifiant logique du fichier .htaccess
     *   - path : chemin absolu du fichier
     *   - enabled : true → vérifie et régénère ; false → supprime si présent
     *   - blockDirs : array de dossiers à bloquer via RewriteRule
     *   - blockTypes : array d’extensions à bloquer via FilesMatch
     *   - noIndex : true → ajoute Options -Indexes
     * - Génère dynamiquement le contenu attendu
     * - Journalise chaque action via logAction()
     *   - Action : "systemInit"
     *   - Utilisateur : toujours "system"
     *   - Message : clair et sans emoji
     */
    function verifyHtaccessSet(array $config): void {
        foreach ($config as $entry) {
            $path = $entry['path'];
            $label = $entry['label'];
            $enabled = $entry['enabled'];
            $dirs = $entry['blockDirs'] ?? [];
            $types = $entry['blockTypes'] ?? [];
            $noIndex = $entry['noIndex'] ?? false;
            $logUserId = 'system';
            // 🧠 Génère dynamiquement le contenu attendu
            $lines = [];
            if (!empty($dirs)) {
                $lines[] = 'RewriteEngine On';
                foreach ($dirs as $dir) {
                    $lines[] = "RewriteRule ^" . trim($dir, '/') . "(/.*)?$ - [F,L]";
                }
            }
            if (!empty($types)) {
                foreach ($types as $ext) {
                    $lines[] = <<<HTA
    <FilesMatch "\.{$ext}$">
        Order allow,deny
        Deny from all
    </FilesMatch>
    HTA;
                }
            }
            if ($noIndex) {
                $lines[] = 'Options -Indexes';
            }
            $expected = implode("\n", $lines);
            if ($enabled) {
                if (!file_exists($path)) {
                    file_put_contents($path, $expected . "\n");
                    logAction('systemInit', "Le fichier .htaccess {$label} a correctement été créé", $logUserId);
                } else {
                    $actual = trim(file_get_contents($path));
                    if (trim($expected) !== $actual) {
                        file_put_contents($path, $expected . "\n");
                        logAction('systemInit', "Le fichier .htaccess {$label} a correctement été régénéré", $logUserId);
                    }
                }
            } else {
                if (file_exists($path)) {
                    unlink($path);
                    logAction('systemInit', "Le fichier .htaccess {$label} a correctement été supprimé", $logUserId);
                }
            }
        }
    }