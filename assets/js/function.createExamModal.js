// Définition du mode par défaut ('create' ou 'select')
let templateMode = 'create';

// Activation de la fonctionnalité de protection des templates existante
const protectionOfExistingTemplates = true;

// Peuple le tableau avec le nom des templates existant uniquement si la protection des templates existante est activée 
let existingTemplateNames = [];
if (protectionOfExistingTemplates){
    existingTemplateNames = existingTemplateNamesSource;
}else{
    existingTemplateNames = [];
}

// Fonction pour passer au mode de création si aucun template n’est existant
function autoSwitchToCreateModeIfNoTemplates() {
    // Bascule en mode création uniquement si aucun template n’est disponible (après filtrage par la protection)
    if (Array.isArray(existingTemplateNamesSource) && existingTemplateNamesSource.length === 0) {
        templateMode = 'create';
        syncCheckboxWithTemplateMode();
        updateTemplateVisibility();
        updateRadioState();
        updateCreateExamButton();
    }
}

// Déclaration des objets "Document Object Model"
const creationBlock = document.querySelector('[data-templateMode="create"]');
const selectionBlock = document.querySelector('[data-templateMode="select"]');
const checkbox = document.querySelector('[data-templateMode="checkbox"]');
const createExamButton = document.querySelector('[data-templateMode="button"]');
const templateInput = document.querySelector('[data-templateMode="input"]');
const templateInputError = document.querySelector('[data-templateMode="inputError"]');
const examIdInput = document.querySelector('[data-examGenerate="idInput"]')
const examIdButton = document.querySelector('[data-examGenerate="idButton"]')
const examNameInput = document.querySelector('[data-examGenerate="nameInput"]')
const examNameButton = document.querySelector('[data-examGenerate="nameButton"]')
const examNameSecureInput = document.querySelector('[data-examGenerate="nameSecureInput"]')

// Fonction de synchronisation de la checkbox avec le mode logique défini par templateMode ('create' ou 'select')
function syncCheckboxWithTemplateMode() {
    checkbox.checked = (templateMode === 'select');
}

// Fonction de synchronisation des blocs entre les blocs d'affichage et le mode logique défini par templateMode
function updateTemplateVisibility() {
    creationBlock.classList.toggle('d-none', templateMode !== 'create');
    selectionBlock.classList.toggle('d-none', templateMode !== 'select');

}

// Fonction du contrôle de la disponibilité des boutons radio
function updateRadioState() {
    const radios = document.querySelectorAll('[data-templateMode="radio"]');
    radios.forEach(radio => {
        radio.disabled = (templateMode === 'create');
        if (templateMode === 'create') {
            radio.checked = false;
        }
    });
}

// Fonction d'initialisation
function initTemplateMode() {
    syncCheckboxWithTemplateMode();
    updateTemplateVisibility();
    updateCreateExamButton();
}

// Initialisation
initTemplateMode();

autoSwitchToCreateModeIfNoTemplates();

// Modification de l'état du checkbox
checkbox.addEventListener('change', () => {
    templateMode = checkbox.checked ? 'select' : 'create';
    syncCheckboxWithTemplateMode();
    updateTemplateVisibility();
    updateRadioState();
    updateCreateExamButton();
});

// Fonction de mise à jour l’état du bouton "Créer l’examen" selon le mode actif et la validité des entrées
function updateCreateExamButton() {
    if (templateMode === 'select') {
        // Active le bouton uniquement si un template existant est sélectionné
        const isAnyRadioChecked = Array.from(document.querySelectorAll('[data-templateMode="radio"]')).some(radio => radio.checked);
        if (isAnyRadioChecked){
            createExamButton.disabled = false;

        // Par défaut, le bouton est actif en mode création (sauf en cas de conflit)
        }else{
            createExamButton.disabled = true;
        }
    }else{
        createExamButton.disabled = false;
    }

    // Désactive le bouton si le nom saisi correspond à un template existant
    if (templateMode === 'create') {
        const inputValue = templateInput.value.trim().toLowerCase();
        const conflict = existingTemplateNames.some(name => name.toLowerCase() === inputValue);
        createExamButton.disabled = conflict;
        return;
    }

}

// Réévalue l’état du bouton "Créer l’examen" à chaque changement de sélection de templates
document.querySelectorAll('[data-templateMode="radio"]').forEach(radio => {
    radio.addEventListener('change', () => {
        updateCreateExamButton();
    });
});

// Vérifie en temps réel si le nom saisi entre en conflit avec un template existant
// Applique la classe "is-invalid" et affiche le message d’erreur si nécessaire
templateInput.addEventListener('input', () => {
    const inputValue = templateInput.value.trim().toLowerCase();
    const conflict = existingTemplateNames.some(name => name.toLowerCase() === inputValue);
    templateInput.classList.toggle('is-invalid', conflict);
    templateInputError.style.display = conflict ? 'block' : 'none';
    updateCreateExamButton();
});

// Permets l'initialisation de la détection manuelle de la modification du nom de l'examen
let examNameIsSynced = true;

// Récupération de l'url pour la génération des identifiants d'examens
const examGenerateInput = document.querySelector('[data-examGenerate="idInput"]');
const examGenerateUrl = examGenerateInput.getAttribute('data-examGenerateUrl');

// Récupère un nouvel identifiant d'examen après le bouton "Changer" pressé
examIdButton.addEventListener('click', () => {
    fetch(examGenerateUrl)
    .then(response => response.text())
    .then(newId => {
        examIdInput.value = newId.trim();
        if (examNameIsSynced) {
            examNameInput.value = `Examen ${newId.trim()}`;
            examNameSecureInput.value = `${newId.trim()}`;
        }
    })
    .catch(error => {
        console.error('Erreur lors de la récupération du nouvel identifiant :', error);
    });
});

// Permets de réinitialiser le comportement du champ "Nom de l'examen" quand le bouton "Changer" est pressé après avoir pressé le bouton "Réinitialiser"
examNameButton.addEventListener('click', () => {
    const currentId = examIdInput.value.trim();
    examNameInput.value = `Examen ${currentId}`;
    examNameIsSynced = true;
});

// Permet de détecter une modification manuelle du nom de l'examen 
examNameInput.addEventListener('input', () => {
    const expectedPrefix = `Examen ${examIdInput.value.trim()}`;
    examNameIsSynced = (examNameInput.value.trim() === expectedPrefix);
});