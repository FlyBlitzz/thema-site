console.log('[Publications] publications.js chargé', window.THEMA_PUBLICATIONS_API_URL);
// Ajout de la gestion des catégories de publications, des langues et de la traduction de l'interface
document.addEventListener(
    'DOMContentLoaded',
    function () {

        // Tableau de traductions pour les éléments de l'interface en fonction de la langue sélectionnée
        const interfaceTranslations = {
            fr: { noResults: 'Aucune publication trouvée.' },
            en: { noResults: 'No publications found.' }
        };

        // Fonction pour charger les publications en fonction de l'année sélectionnée et de la langue
        async function loadPublications(year) {
            if (!year) year = new Date().getFullYear();
            const root = document.querySelector('.publication-layout');
            const lang = (root && root.dataset.lang) ? root.dataset.lang : 'fr';
            const apiUrl = window.THEMA_PUBLICATIONS_API_URL;

            const url = `${apiUrl}?annee=${encodeURIComponent(year)}&lang=${encodeURIComponent(lang)}`;

            const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) {
                throw new Error(`API error ${response.status} on ${url}`);
            }

            const publications = await response.json();

            // Construction du HTML pour afficher les publications, en regroupant par catégorie et en affichant les détails de chaque publication
            let html = '';
            let currentCategory = '';

            // Si aucune publication n'est trouvée, afficher un message de résultat vide en fonction de la langue sélectionnée
            if (publications.length === 0) {
                html = `<div class="no-results">${interfaceTranslations[lang].noResults}</div>`;
            }

            // Parcours des publications pour construire le HTML, en affichant un titre de catégorie lorsque la catégorie change et les détails de chaque publication
            publications.forEach(publication => {

                // Si la catégorie de la publication actuelle est différente de la catégorie courante, mettre à jour la catégorie courante et ajouter un titre de catégorie au HTML
                if (publication.doc_type !== currentCategory) {
                    currentCategory = publication.doc_type;
                    html += `<h2 class="category-title">${lang === 'fr' ? publication.libelle_fr : publication.libelle_en}</h2>`;
                }

                // Formatage de la date de publication en fonction de la langue sélectionnée
                const date = new Date(publication.date_publication);
                const dateFormatee = date.toLocaleDateString(lang === 'fr' ? 'fr-FR' : 'en-US');

                // Ajout d'une carte pour chaque publication avec le titre cliquable, les auteurs et les détails de la publication, en utilisant les traductions appropriées pour la langue sélectionnée
                html += `<div class="pub-card">
                    <a class="pub-title" href="${publication.url}" target="_blank">${publication.title}</a>
                    <div class="pub-authors">${publication.auteurs}</div>
                    <div class="pub-details">${lang === 'fr' ? publication.langue_fr : publication.langue_en} · ${dateFormatee}</div>
                </div>`;
            });

            // Mise à jour du contenu de la liste des publications avec le HTML construit
            document.getElementById('publications-list').innerHTML = html;
        }

        // Ajout d'écouteurs d'événements pour les sélecteurs d'année, afin de rafraîchir les publications affichées lorsque le sélecteur change
        const yearSelect = document.getElementById('year-select');
        yearSelect.addEventListener('change', refreshPublications);

        // Fonction pour rafraîchir les publications affichées en fonction de l'année et de la langue sélectionnées
        async function refreshPublications() {
            try {
                await loadPublications(yearSelect.value);
            } catch (e) {
                console.error(e);
                document.getElementById('publications-list').innerHTML =
                    `<div class="no-results">Erreur chargement publications (voir console).</div>`;
            }
        }
        refreshPublications();
    }
);