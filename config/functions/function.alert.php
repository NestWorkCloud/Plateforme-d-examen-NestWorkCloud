<?php

	/**
	 * 🚨 Définit une alerte visuelle à afficher à l’utilisateur
	 * 
	 * - Démarre la session si nécessaire 🛎️
	 * - Enregistre dans $_SESSION['alert'] les éléments de l’alerte :
	 *   - type : style visuel (ex. success, danger, warning…)
	 *   - strong : texte mis en évidence (souvent en gras)
	 *   - message : contenu principal de l’alerte
	 * - Utilisé pour afficher un retour utilisateur après une action (formulaire, redirection…)
	 */
	function setAlert($type, $strong, $message) {
	    if (session_status() !== PHP_SESSION_ACTIVE) {
	        session_start();
	    }
	    $_SESSION['alert'] = [
	        'type' => $type,
	        'strong' => $strong,
	        'message' => $message
	    ];
	}

?>