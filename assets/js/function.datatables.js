// 📊 Initialise tous les tableaux DataTables marqués `data-datatable="true"` dans tous les containers de la page
// Chaque tableau doit avoir un `id` unique. Si non encore actif, il est initialisé avec les options standard.
// Si l’attribut `data-emptyrow` est présent, son contenu est utilisé comme message personnalisé
// via `language.emptyTable` dans DataTables.
function initAllTablesInContainers() {
    const containers = document.querySelectorAll('[data-container]');
    containers.forEach(container => {
        const tables = container.querySelectorAll('table[data-datatable="true"]');
        tables.forEach(table => {
            const tableId = table.id;
            if (!tableId) {
                console.warn("❌ Le tableau avec datatable=\"true\" doit avoir un id pour être initialisé.");
                return;
            }
            if (!$.fn.DataTable.isDataTable(`#${tableId}`)) {
                const emptyMessage = table.getAttribute('data-emptyrow') || "📭 Ce tableau est vide pour le moment.";

                $(`#${tableId}`).DataTable({
                    responsive: true,
                    paging: true,
                    searching: true,
                    ordering: true,
                    info: true,
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json',
                        emptyTable: emptyMessage
                    }
                });

                console.log(`✅ DataTables initialisé dans ${tableId}`);
            }
        });
    });
}

// Initialisation
document.addEventListener('DOMContentLoaded', initAllTablesInContainers);