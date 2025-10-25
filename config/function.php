<?php

    /**
     * ============================================================
     * 📦 Fichier principal : fonction.php
     * ============================================================
     * Ce fichier centralise tous les appels aux fonctions du projet
     * en les important depuis leurs modules respectifs.
     * Il agit comme un point d'entrée unique pour les fonctions
     * utilisées dans les pages PHP (accueil, examen, corrigé, etc.).
     *
     * 🔐 Fonctions CSRF :
     * - Gestion des tokens de sécurité pour les formulaires
     *
     * 📁 Fonctions liées aux fichiers :
     * - Création et vérification du fichier CSV
     * - Formatage des dates
     *
     * 🛡️ Fonctions de sécurité :
     * - Nettoyage et validation des entrées utilisateur
     *
     * 👥 Fonctions liées aux utilisateurs :
     * - Lecture, ajout, modification et suppression d'utilisateurs
     * - Vérification des rôles et des accès
     *
     * 🚨 Fonctions d'alerte :
     * - Création et affichage d'alertes normalisées via la session
     * - Gestion des types (success, warning, danger) et des messages
     *
     * 📄 Fonctions liées aux examens :
     * - Lecture, création, suppression et vérification d'examens
     * - Génération d'identifiants uniques
     *
     * 📄 Fonctions liées aux inscriptions :
     * - Gestion des inscriptions aux examens
     * - Attribution et retrait d’examens aux utilisateurs
     *
     * 📄 Fonctions liées aux demandes d'inscription :
     * - Création, lecture, suppression et filtrage des demandes
     * - Vérification des doublons et comptage des requêtes
     *
     * 🧾 Fonctions liées aux logs :
     * - Initialisation du fichier de logs avec en-tête CSV
     * - Enregistrement des actions système ou utilisateur
     * - Purge complète du fichier de logs
     *
     * 📌 Remarques :
     * - Chaque module est isolé dans /config/functions/ pour plus de clarté
     * - Les fonctions critiques sont protégées par des vérifications internes
     * - Ce fichier doit être inclus dans toutes les pages métier
     *
     * Auteur : Alexis GOMY
     * Date de dernière mise à jour : 05/10/2025
     */

    /**
     * 📁 Déclaration du dossier racine du site
     * 
     * - Définit le point de départ absolu du projet
     * - Sert de base pour construire tous les chemins relatifs
     * - Correspond au dossier parent de /config
     */
    define('ROOT_DIR_PATH', realpath(__DIR__ . '/..'));

    /** Déclaration du dossier config */
    define('CONFIG_DIR_PATH', ROOT_DIR_PATH . '/config');

    /** 📁 Dossier contenant les fichiers d’examen générés ou importés */
    define('EXAM_DIR_PATH', CONFIG_DIR_PATH . '/exams');

    /**
     * 📂 Dossier des fichiers de base de données CSV
     * 
     * - Contient les fichiers persistants liés aux utilisateurs, inscriptions, examens, logs, etc.
     * - Utilisé comme point central pour accéder aux données applicatives
     * - Tous les fichiers sont au format CSV, lisibles et modifiables côté serveur
     */
    define('DATA_DIR_PATH', ROOT_DIR_PATH . '/config/databases');
    define('EXAM_FILE_PATH', DATA_DIR_PATH . '/config.db.examens.csv');
    define('LOGS_FILE_PATH', DATA_DIR_PATH . '/config.db.logs.csv');
    define('REGI_FILE_PATH', DATA_DIR_PATH . '/config.db.registrations.csv');
    define('REQU_FILE_PATH', DATA_DIR_PATH . '/config.db.requestRegistration.csv');
    define('USER_FILE_PATH', DATA_DIR_PATH . '/config.db.users.csv');

    /**
     * 📁 Dossier des fichiers de bootstrap pour les templates d’examen
     * 
     * - Contient les structures de base utilisées pour générer des examens dynamiques
     * - Sert de point de départ pour les sujets, les codes d’exercices et les bases de données d’examen
     * - Tous les fichiers sont au format PHP, conçus pour être inclus et modifiés côté serveur
     */
    define('TEMPLATE_DIR_PATH', ROOT_DIR_PATH . '/config/examBlueprints');
    define('PATH_TO_TEMPLATE_TOPICS', TEMPLATE_DIR_PATH . '/template.exerciseTopics.php');
    define('PATH_TO_TEMPLATE_CODES', TEMPLATE_DIR_PATH . '/template.exerciseCodes.php');
    define('PATH_TO_TEMPLATE_DB', TEMPLATE_DIR_PATH . '/template.db.exam.php');

    /** 🔐 Fonctions CSRF */
    require_once(__DIR__ . '/functions/function.csrf.php');
    /** 
     * function generateCsrfToken() { ... }
     * function validateCsrfToken($token) { ... }
     * function destroyCsrfToken() { ... }
     * function getCsrfToken() { ... }
     * */

    /** 📁 Fonctions liées aux fichiers */
    require_once(__DIR__ . '/functions/function.files.php');
    /** 
     * function function checkInstallationStatus() { ... }
     * function ensureExamCsvExists() { ... }
     * function ensureRequestCsvExists() { ... }
     * function ensureRegistrationCsvExists() { ... }
     * function ensureLogsCsvExists(){ ... }
     * function ensureExamDirectory(){ ... }
     * function getCurrentTimestamp() { ... }
     * function formatDateFr() { ... }
     * */

    /** 🛡️ Fonctions de sécurité */
    require_once(__DIR__ . '/functions/function.secure.php');
    /** 
     * function secure($value, $type = 'string') { ... }
     * function verifyHtaccessSet() { ... }
     * */

    /** 👥 Fonctions liées aux utilisateurs */
    require_once(__DIR__ . '/functions/function.users.php');
    /** 
     * function countUsers() { ... }
     * function getAllUsers() { ... }
     * function getUserById() { ... }
     * function getUserByEmail() { ... }
     * function isUserActive() { ... }
     * function isEmailTaken() { ... }
     * function generatePassword() { ... }
     * function passwordNotice() { ... }
     * function isPasswordComplex() { ... }
     * function hashPassword() { ... }
     * function createUser() { ... }
     * function updateUser() { ... }
     * function updateUserPassword() { ... }
     * function deleteUser() { ... }
     * function verifyUserLogin() { ... }
     * function logoutUser() { ... }
     * */

    /** 🚨 Fonctions d'alerte */
    require_once(__DIR__ . '/functions/function.alert.php');
    /** 
     * function setAlert() { ... }
     * */

    /** 📄 Fonctions liées aux examens */
    require_once(__DIR__ . '/functions/function.examen.php');
    /** 
     * function createExamTemplate() { ... }
     * function examModelExists() { ... }
     * function countExams() { ... }
     * function getExamList() { ... }
     * function getExamByID() { ... }
     * function examExists($id) { ... }
     * function generateExamId() { ... }
     * function addExamToCsv($id) { ... }
     * function deleteExamFromCsv($id) { ... }
     * */

    /** 📄 Fonctions liées aux inscription */
    require_once(__DIR__ . '/functions/function.registrations.php');
    /** 
     * function countAllRegistrations() { ... }
     * function countUserRegistrations() { ... }
     * function getRegistrationById() { ... }
     * function getAllRegistrations() { ... }
     * function getUserExams() { ... }
     * function addExamToUser() { ... }
     * function updateRegistration() { ... }
     * function removeExamFromUser() { ... }
     * function isUserRegistered() { ... }
     * function cleanInvalidRegistrations() { ... }
     * function deleteAllRegistrationsForUser { ... }
     * */

    /** 📄 Fonctions liées aux demandes d'inscription */
    require_once(__DIR__ . '/functions/function.requestRegistration.php');
    /** 
     * function countRegistrationRequests() { ... }
     * function getRegistrationRequestById() { ... }
     * function hasExistingExamRequest() { ... }
     * function addRequestRegistration() { ... }
     * function updateRequestRegistration() { ... }
     * function getRegistrationRequests() { ... }
     * function deleteRegistrationRequest() { ... }
     * function deleteAllRequestsForUser() { ... }
     * */

     /** 📄 Fonctions liées aux logs */
    require_once(__DIR__ . '/functions/function.logs.php');
    /** 
     * function initializeLogsFile() { ... }
     * function logAction() { ... }
     * function purgeLogs() { ... }
     * function getLastLogs() { ... }
     * */

?>