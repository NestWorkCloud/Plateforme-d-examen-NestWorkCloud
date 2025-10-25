<?php

    // Récupération des informations
    if ( !empty($_POST['firstName']) && !empty($_POST['lastName']) && !empty($_POST['email']) && !empty($_POST['password']) ){

        // ⚙️ Traitement CSRF
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formId = $_POST['form_id'] ?? 'default_form';
            $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
            if ($status === 'expired') {
                destroyCsrfToken($formId);
                setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
                header('Location:?section='.$defaultPages['setup']);
                exit();
            }elseif($status === 'invalid') {
                logCsrfFailure($_SERVER['REMOTE_ADDR']);
                destroyCsrfToken($formId);
                setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
                header('Location:?section='.$defaultPages['setup']);
                exit();
            }else{
                destroyCsrfToken($formId);
            }
        }else{
            setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
            logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
            header('Location:?section='.$defaultPages['setup']);
            exit();
        }

        // Sécurisation de la saisie
        $firstName = ucfirst(strtolower(secure($_POST['firstName'])));
        $lastName = ucfirst(strtolower(secure($_POST['lastName'])));
        $email = strtolower(secure($_POST['email']));
        $password = secure($_POST['password']);
        $confirmPassword = secure($_POST['confirmPassword']);

        // Vérification de l'adrese mail
        if (!secure($_POST['email'], 'email')){
            setAlert('warning', 'Installation', 'Veuillez saisir une adresse email correcte !');
            header('Location:?section='.$defaultPages['setup'].'&firstName='.urlencode($firstName).'&lastName='.urlencode($lastName).'&email='.urlencode($_POST['email']));
            exit();
        }

        // Vérification de la concordance des mots de passe
        if ($password != $confirmPassword){
            setAlert('warning', 'Installation', 'Les mots de passe fournis ne sont pas strictement les mêmes !');
            header('Location:?section='.$defaultPages['setup'].'&firstName='.urlencode($firstName).'&lastName='.urlencode($lastName).'&email='.urlencode($email));
            exit();
        }

        // Vérification de la complexité du mot de passe
        if (!isPasswordComplex($password, $passwordRequired['Length'], $passwordRequired['Uppercase'], $passwordRequired['Lowercase'], $passwordRequired['Digit'], $passwordRequired['Special'], $passwordRequired['Ambiguous'])) {
            setAlert('warning', 'Installation', 'Le mot de passe fourni ne respecte pas les exigences de sécurité !');
            header('Location:?section='.$defaultPages['setup'].'&firstName='.urlencode($firstName).'&lastName='.urlencode($lastName).'&email='.urlencode($email));
            exit();
        }

        // Création du compte administrateur
        $createUser = createUser($firstName, $lastName, $email, $password, 'Administrator', true);

        if ($createUser) {
            setAlert('success', 'Installation', 'Le compte administrateur a été créé.');
            header('Location:?section='.$defaultPages['login'].'&email='.urlencode($email));
            exit();
        } else {
            setAlert('danger', 'Erreur interne', 'Une erreur est survenue lors de l\'installation de la plate-forme');
            header('Location:?section='.$defaultPages['setup']);
            exit();
        }

    }else{
        setAlert('danger', 'Installation', 'Veuillez saisir les champs \'Prénom\', \'Nom\', \'Adresse mail\' et \'Mot de passe\' !');
        header('Location:?section='.$defaultPages['setup']);
        exit();
    }

    // Que fais-tu encore ici ?
    header('Location:?section='.$defaultPages['setup']);
    exit();

?>