// Récupération de l'url pour la génération des identifiants d'examens
const passwordSuggestionInput = document.querySelector('[data-passwordGenerate="inputPasswordSuggestion"]');
const passwordGenerateUrl = passwordSuggestionInput.getAttribute('data-passwordGenerateUrl');

document.addEventListener('click', function(e) {
    if (e.target.matches('[data-copy]')) {
        const input = e.target.closest('.input-group')?.querySelector('[data-password]');
        if (input) {
            navigator.clipboard.writeText(input.value);
        } else {
            console.warn('⚠️ Champ [data-password] introuvable pour copie');
        }
    }
    if (e.target.matches('[data-refresh-password]')) {
        const input = e.target.closest('.input-group')?.querySelector('[data-password]');
        if (input) {
            fetch(passwordGenerateUrl)
                .then(response => response.text())
                .then(password => {
                    input.value = password;
                })
                .catch(error => console.error('Erreur lors de la génération du mot de passe :', error));
        } else {
            console.warn('⚠️ Champ [data-password] introuvable pour mise à jour');
        }
    }
});