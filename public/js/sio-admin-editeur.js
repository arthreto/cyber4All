/**
 * Éditeur Markdown du formulaire de leçon
 *
 * @author Raphael Bierlaire
 */

document.addEventListener('DOMContentLoaded', () => {
    const champ = document.getElementById('champ-contenu');

    if (!champ || !window.EasyMDE) {
        return;
    }

    // Champ obligatoire vérifié par le contrôleur
    champ.removeAttribute('required');

    new EasyMDE({
        element: champ,
        forceSync: true,
        spellChecker: false,
        status: false,
        minHeight: '300px',
        placeholder: 'Écrivez la leçon ici…',
        autoDownloadFontAwesome: false,
        sideBySideFullscreen: false,

        // Texte inséré par le bouton "Tableau"
        insertTexts: {
            table: ['', '\n\n| Colonne 1 | Colonne 2 |\n| --- | --- |\n| Texte | Texte |\n\n'],
        },

        // Boutons de la barre d'outils
        toolbar: [
            { name: 'bold', action: EasyMDE.toggleBold, className: 'fa-solid fa-bold', title: 'Gras' },
            { name: 'italic', action: EasyMDE.toggleItalic, className: 'fa-solid fa-italic', title: 'Italique' },
            { name: 'heading-2', action: EasyMDE.toggleHeading2, className: 'fa-solid fa-heading fa-header-x fa-header-2', title: 'Titre de section' },
            { name: 'heading-3', action: EasyMDE.toggleHeading3, className: 'fa-solid fa-heading fa-header-x fa-header-3', title: 'Sous-titre' },
            '|',
            { name: 'unordered-list', action: EasyMDE.toggleUnorderedList, className: 'fa-solid fa-list-ul', title: 'Liste à puces' },
            { name: 'ordered-list', action: EasyMDE.toggleOrderedList, className: 'fa-solid fa-list-ol', title: 'Liste numérotée' },
            '|',
            { name: 'link', action: EasyMDE.drawLink, className: 'fa-solid fa-link', title: 'Lien' },
            { name: 'code', action: EasyMDE.toggleCodeBlock, className: 'fa-solid fa-code', title: 'Bloc de code' },
            { name: 'table', action: EasyMDE.drawTable, className: 'fa-solid fa-table', title: 'Tableau' },
            '|',
            { name: 'preview', action: EasyMDE.togglePreview, className: 'fa-solid fa-eye', title: 'Aperçu', noDisable: true },
            { name: 'side-by-side', action: EasyMDE.toggleSideBySide, className: 'fa-solid fa-table-columns', title: 'Aperçu en direct', noDisable: true },
        ],
    });
});
