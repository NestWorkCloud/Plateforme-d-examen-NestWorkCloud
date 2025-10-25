<?php
    
    // Récupération des informations
    if ( (!empty($_POST['email'])) && (!empty($_POST['password'])) ){

        // ⚙️ Traitement CSRF
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formId = $_POST['form_id'] ?? 'default_form';
            $status = validateCsrfToken($formId, $_POST['csrf_token'] ?? '');
            if ($status === 'expired') {
                destroyCsrfToken($formId);
                setAlert('warning', 'Token CSRF', '⏳ Le token CSRF a expiré. Rechargez la page.');
                header('Location:?section='.$defaultPages['login']);
                exit();
            }elseif($status === 'invalid') {
                logCsrfFailure($_SERVER['REMOTE_ADDR']);
                destroyCsrfToken($formId);
                setAlert('danger', 'Token CSRF', '🚫 Token CSRF falsifié. Requête bloquée.');
                header('Location:?section='.$defaultPages['login']);
                exit();
            }else{
                destroyCsrfToken($formId);
            }
        }else{
            setAlert('danger', 'Token CSRF', '🚫 Requête non autorisée ou token CSRF absent.');
            logCsrfFailure($_SERVER['REMOTE_ADDR'], 'Méthode non POST ou token manquant');
            header('Location:?section='.$defaultPages['login']);
            exit();
        }

        // Sécurisation de la saisie
        $email = secure($_POST['email']);
        $password = secure($_POST['password']);

        // Vérification de l'adrese mail
        if (!secure($_POST['email'], 'email')){
            setAlert('warning', 'Connection', 'Couple identifiant mot de passe incorrect !');
            header('Location:?section='.$defaultPages['login'].'&email=' . urlencode($_POST['email']));
            exit();
        }

        // Vérification de l'activation du compte
        if (!isUserActive($email)){
            setAlert('warning', 'Connection', 'Le compte est désactivé !');
            header('Location:?section='.$defaultPages['login'].'&email=' . urlencode($email));
            exit();
        }

        // Vérification des identifiants
        $user = verifyUserLogin($email, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            $_SESSION['login_datetime'] = (new DateTime())->format('Y-m-d H:i:s');
            setAlert('success', 'Bienvenue', htmlspecialchars($user['firstName'].' '.$user['lastName']) . ' !');
            if ( (!empty($_SESSION['redirect_after_login']['url']) && ($_SESSION['redirect_after_login']['expires'] >= time())) ){
                $redirect = $_SESSION['redirect_after_login']['url'];
                parse_str(parse_url($redirect, PHP_URL_QUERY), $params);
                $section = $params['section'] ?? null;
                if (!empty($section) && in_array($section, $pages)) {
                    unset($_SESSION['redirect_after_login']);
                    header('Location:' . $redirect);
                    exit();
                } else {
                    unset($_SESSION['redirect_after_login']);
                    header('Location:?section=' . $defaultPages['home']);
                    exit();
                }
            }else{
                if (!empty($_SESSION['redirect_after_login'])){
                    unset($_SESSION['redirect_after_login']);
                }
                header('Location:?section='.$defaultPages['home']);
                exit();
            }
            
        }else{
            setAlert('warning', 'Connection', 'Couple identifiant mot de passe incorrect !');
            header('Location:?section='.$defaultPages['login'].'&email=' . urlencode($email));
            exit();
        }

    }else{
        setAlert('danger', 'Connection', 'Veuillez saisir votre adresse mail et votre mot de passe !');
        header('Location:?section='.$defaultPages['login']);
        exit();
    }

    // Que fais-tu encore ici ?
    header('Location:?section='.$defaultPages['login']);
    exit();

?>