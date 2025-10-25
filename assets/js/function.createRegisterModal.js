document.addEventListener('DOMContentLoaded', function () {
    // Références communes
    const selector = document.getElementById('sourceSelector');
    const examBlock = document.getElementById('examBlock');
    const templateBlock = document.getElementById('templateBlock');
    const radios = document.querySelectorAll('input[type="radio"][name="selectedSource"]');
    const select = document.getElementById('canSeeCorrectionRegistrationForm');
    const textarea = document.getElementById('candidateMessageRegistrationForm');
    const submitBtn = document.getElementById('submitRequestForm');

    // Affiche dynamiquement le bloc examen ou template
    if (selector && examBlock && templateBlock) {
        selector.addEventListener('change', function () {
            const value = selector.value;
            examBlock.style.display = value === 'exam' ? 'block' : 'none';
            templateBlock.style.display = value === 'template' ? 'block' : 'none';
        });
    }

    // Vérifie la validité du formulaire
    function checkForm() {
        const radioChecked = Array.from(radios).some(r => r.checked);
        const selectValid = select && select.value !== '';
        const textareaFilled = textarea && textarea.value.trim() !== '';
        if (submitBtn) {
            submitBtn.disabled = !(radioChecked && selectValid && textareaFilled);
        }
    }

    // Écoute les changements
    radios.forEach(r => r.addEventListener('change', checkForm));
    if (select) select.addEventListener('change', checkForm);
    if (textarea) textarea.addEventListener('input', checkForm);

    checkForm(); // Vérifie au chargement
});